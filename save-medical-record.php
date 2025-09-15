<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is a vet
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'vet') {
    header('HTTP/1.1 403 Forbidden');
    echo 'Unauthorized access';
    exit();
}

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 400 Bad Request');
    echo 'Invalid request method';
    exit();
}

// Validate required fields
$required = ['pet_id', 'vet_id', 'title', 'record_date', 'record_time', 'diagnosis'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        header('HTTP/1.1 400 Bad Request');
        echo "Missing required field: $field";
        exit();
    }
}

try {
    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO medical_records (
        pet_id, 
        vet_id, 
        title, 
        record_date, 
        record_time, 
        diagnosis, 
        treatment, 
        prescription, 
        notes, 
        follow_up_required, 
        follow_up_date,
        created_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    
    // Bind parameters
    $followUpRequired = isset($_POST['follow_up_required']) ? 1 : 0;
    $followUpDate = !empty($_POST['follow_up_date']) ? $_POST['follow_up_date'] : null;
    
    $stmt->bind_param(
        "iisssssssis",
        $_POST['pet_id'],
        $_POST['vet_id'],
        $_POST['title'],
        $_POST['record_date'],
        $_POST['record_time'],
        $_POST['diagnosis'],
        $_POST['treatment'] ?? '',
        $_POST['prescription'] ?? '',
        $_POST['notes'] ?? '',
        $followUpRequired,
        $followUpDate
    );
    
    // Execute the statement
    if ($stmt->execute()) {
        $recordId = $stmt->insert_id;
        
        // If follow-up is required, create a reminder
        if ($followUpRequired && $followUpDate) {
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
            
            $petOwnerStmt = $conn->prepare("SELECT owner_id FROM pets WHERE pet_id = ?");
            $petOwnerStmt->bind_param("i", $_POST['pet_id']);
            $petOwnerStmt->execute();
            $ownerResult = $petOwnerStmt->get_result();
            $ownerId = $ownerResult->fetch_assoc()['owner_id'];
            
            $reminderTitle = "Follow-up required for " . htmlspecialchars($_POST['title']);
            $reminderDesc = "Follow-up appointment for " . htmlspecialchars($_POST['title']) . " is scheduled for " . $followUpDate;
            
            $reminderStmt->bind_param(
                "iisss",
                $ownerId,
                $_POST['pet_id'],
                $reminderTitle,
                $reminderDesc,
                $followUpDate
            );
            $reminderStmt->execute();
        }
        
        // Redirect back to the medical history page
        header("Location: vet-medical-history.php?pet_id=" . $_POST['pet_id'] . "&success=1");
        exit();
    } else {
        throw new Exception("Error saving medical record: " . $stmt->error);
    }
} catch (Exception $e) {
    // Log the error
    error_log($e->getMessage());
    
    // Redirect back with error
    header("Location: vet-medical-history.php?pet_id=" . $_POST['pet_id'] . "&error=1");
    exit();
}
?>
