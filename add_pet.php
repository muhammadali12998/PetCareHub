<?php
// Set content type to JSON
header('Content-Type: application/json');

try {
    require_once 'config.php';

    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        throw new Exception("Invalid request method");
    }

    // Validate required fields
    $required = ['petName', 'petBreed', 'petAge', 'petType'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    // Start session and get owner_id
    session_start();
    
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        throw new Exception("User not logged in");
    }
    
    // Get form data
    $petName = trim($_POST['petName']);
    $petBreed = !empty($_POST['petBreed']) ? trim($_POST['petBreed']) : null;
    $petAge = !empty($_POST['petAge']) ? intval($_POST['petAge']) : null;
    $animalType = $_POST['petType'];
    $healthInfo = !empty($_POST['petHealth']) ? trim($_POST['petHealth']) : null;
    $ownerId = $_SESSION['user_id']; // Get user ID from session
    
    // Handle file upload
    $photoPath = '';
    if (isset($_FILES['petPhoto']) && $_FILES['petPhoto']['error'] == UPLOAD_ERR_OK) {
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) {
            if (!mkdir($targetDir, 0777, true)) {
                throw new Exception("Failed to create upload directory");
            }
        }
        
        $fileExtension = strtolower(pathinfo($_FILES["petPhoto"]["name"], PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (!in_array($fileExtension, $allowedTypes)) {
            throw new Exception("Invalid file type. Only JPG, JPEG, PNG & GIF files are allowed.");
        }
        
        $newFileName = uniqid() . '.' . $fileExtension;
        $targetFile = $targetDir . $newFileName;
        
        if (!move_uploaded_file($_FILES["petPhoto"]["tmp_name"], $targetFile)) {
            throw new Exception("Failed to upload file");
        }
        
        $photoPath = $targetFile;
    }
    
    // Validate pet type
    $allowedPetTypes = ['dog', 'cat', 'bird', 'other'];
    if (!in_array($animalType, $allowedPetTypes)) {
        throw new Exception("Invalid pet type");
    }
    
    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO pets (owner_id, pet_name, breed, age, animal_type, health_info, photo) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        throw new Exception("Database error: " . $conn->error);
    }
    
    $stmt->bind_param("ississs", $ownerId, $petName, $petBreed, $petAge, $animalType, $healthInfo, $photoPath);
    
    // Execute the statement
    if (!$stmt->execute()) {
        throw new Exception("Database error: " . $stmt->error);
    }
    
    // Success response
    echo json_encode([
        'status' => 'success', 
        'message' => 'Pet added successfully!',
        'petId' => $stmt->insert_id
    ]);
    
} catch (Exception $e) {
    // Error response
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
} finally {
    // Clean up
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
    exit();
}
?>
