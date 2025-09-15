<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Not authenticated']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit();
}

if (!isset($_POST['pet_id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Pet ID is required']);
    exit();
}

require_once 'config.php';

$petId = (int)$_POST['pet_id'];
$userId = $_SESSION['user_id'];

try {
    // First, verify the pet belongs to the user
    $stmt = $conn->prepare("SELECT photo FROM kjardo WHERE pet_id = ? AND owner_id = ?");
    $stmt->bind_param("ii", $petId, $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Pet not found or access denied']);
        exit();
    }
    
    $pet = $result->fetch_assoc();
    
    // Start transaction
    $conn->begin_transaction();
    
    // Delete the pet
    $deleteStmt = $conn->prepare("DELETE FROM kjardo WHERE pet_id = ? AND owner_id = ?");
    $deleteStmt->bind_param("ii", $petId, $userId);
    $deleteStmt->execute();
    
    // If there was a photo, delete it from the server
    if (!empty($pet['photo']) && file_exists($pet['photo'])) {
        @unlink($pet['photo']);
    }
    
    $conn->commit();
    
    echo json_encode(['status' => 'success', 'message' => 'Pet deleted successfully']);
    
} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>
