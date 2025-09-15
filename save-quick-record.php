<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is a vet
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'vet') {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Set content type to JSON
header('Content-Type: application/json');

// Validate required fields
$required = ['pet_id', 'record_date', 'diagnosis'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => "Missing required field: $field"]);
        exit();
    }
}

try {
    // Start transaction
    $conn->begin_transaction();
    
    // Get vet_id from veterinarians table using user_id
    $vetStmt = $conn->prepare("SELECT vet_id FROM veterinarians WHERE user_id = ?");
    $vetStmt->bind_param("i", $_SESSION['user_id']);
    $vetStmt->execute();
    $vetResult = $vetStmt->get_result();
    
    if ($vetResult->num_rows === 0) {
        throw new Exception("Veterinarian profile not found");
    }
    
    $vetId = $vetResult->fetch_assoc()['vet_id'];
    
    // 1. Save the medical record to health_records table (matching the existing schema)
    $stmt = $conn->prepare("INSERT INTO health_records (
        pet_id, 
        record_date, 
        description, 
        medication, 
        next_visit,
        created_at
    ) VALUES (?, ?, ?, ?, ?, NOW())");
    
    $description = "Diagnosis: " . $_POST['diagnosis'];
    if (!empty($_POST['treatment'])) {
        $description .= "\n\nTreatment: " . $_POST['treatment'];
    }
    if (!empty($_POST['notes'])) {
        $description .= "\n\nNotes: " . $_POST['notes'];
    }
    
    $medication = $_POST['medication'] ?? '';
    $nextVisit = !empty($_POST['next_visit']) ? $_POST['next_visit'] : null;
    
    $stmt->bind_param(
        "issss",
        $_POST['pet_id'],
        $_POST['record_date'],
        $description,
        $medication,
        $nextVisit
    );
    
    if (!$stmt->execute()) {
        throw new Exception("Error saving health record: " . $stmt->error);
    }
    
    $recordId = $conn->insert_id;
    
    // 2. If next visit date is set, create a reminder
    if ($nextVisit) {
        // Get pet owner ID and pet name
        $petStmt = $conn->prepare("SELECT p.owner_id, p.pet_name, po.first_name, po.last_name 
                                 FROM pets p 
                                 JOIN pet_owners po ON p.owner_id = po.id 
                                 WHERE p.pet_id = ?");
        $petStmt->bind_param("i", $_POST['pet_id']);
        $petStmt->execute();
        $petResult = $petStmt->get_result()->fetch_assoc();
        
        if ($petResult) {
            // Use the includes/reminders_functions.php if it exists
            if (file_exists('includes/reminders_functions.php')) {
                require_once 'includes/reminders_functions.php';
                
                $reminderData = [
                    'user_id' => $petResult['owner_id'],
                    'pet_id' => $_POST['pet_id'],
                    'title' => 'Follow-up for ' . htmlspecialchars($petResult['pet_name']),
                    'description' => 'Follow-up appointment for ' . htmlspecialchars($petResult['pet_name']) . 
                                    ' is scheduled for ' . date('F j, Y', strtotime($nextVisit)),
                    'due_date' => $nextVisit,
                    'type' => 'follow_up'
                ];
                
                if (!createReminder($reminderData)) {
                    throw new Exception("Failed to create follow-up reminder");
                }
            } else {
                // Fallback to direct SQL if reminders_functions.php doesn't exist
                $reminderStmt = $conn->prepare("INSERT INTO reminders (
                    user_id,
                    pet_id,
                    title,
                    description,
                    due_date,
                    type,
                    status,
                    created_at
                ) VALUES (?, ?, ?, ?, ?, 'follow_up', 'pending', NOW())");
                
                $petName = htmlspecialchars($petResult['pet_name']);
                $ownerName = htmlspecialchars($petResult['first_name'] . ' ' . $petResult['last_name']);
                $reminderTitle = "Follow-up for $petName";
                $reminderDesc = "Follow-up appointment for $petName (Owner: $ownerName) is scheduled for " . 
                              date('F j, Y', strtotime($nextVisit));
                
                $reminderStmt->bind_param(
                    "iisss",
                    $petResult['owner_id'],
                    $_POST['pet_id'],
                    $reminderTitle,
                    $reminderDesc,
                    $nextVisit
                );
                
                if (!$reminderStmt->execute()) {
                    throw new Exception("Error creating reminder: " . $reminderStmt->error);
                }
            }
        }
    }
    
    // Commit transaction
    $conn->commit();
    
    // Return success response
    echo json_encode([
        'success' => true, 
        'message' => 'Health record saved successfully',
        'record_id' => $recordId
    ]);
    
} catch (Exception $e) {
    // Rollback transaction on error
    if (isset($conn) && $conn->in_transaction) {
        $conn->rollback();
    }
    
    // Log the error
    error_log($e->getMessage());
    
    // Return error response
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'An error occurred while saving the health record',
        'error' => $e->getMessage()
    ]);
}
?>
