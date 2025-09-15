<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$message = '';

// Handle form submission for new health record
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $petId = $_POST['pet_id'] ?? '';
    $recordDate = $_POST['record_date'] ?? '';
    $description = $_POST['description'] ?? '';
    $medication = $_POST['medication'] ?? '';
    $nextVisit = $_POST['next_visit'] ?? null;
    
    // Validate input
    if (empty($petId) || empty($recordDate) || empty($description)) {
        $message = '<div class="alert alert-danger">Please fill in all required fields.</div>';
    } else {
        // Insert new health record
        $stmt = $conn->prepare("INSERT INTO health_records (pet_id, record_date, description, medication, next_visit) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $petId, $recordDate, $description, $medication, $nextVisit);
        
        if ($stmt->execute()) {
            $message = '<div class="alert alert-success">Health record added successfully!</div>';
        } else {
            $message = '<div class="alert alert-danger">Error adding health record: ' . $conn->error . '</div>';
        }
    }
}

// Fetch user's pets for the dropdown
$pets = [];
$petsStmt = $conn->prepare("SELECT pet_id, pet_name, photo FROM pets WHERE owner_id = ?");
$petsStmt->bind_param("i", $userId);
$petsStmt->execute();
$petsResult = $petsStmt->get_result();
while ($pet = $petsResult->fetch_assoc()) {
    $pets[] = $pet;
}

// Fetch existing health records
$records = [];
$recordsStmt = $conn->prepare("
    SELECT hr.*, p.pet_name 
    FROM health_records hr
    JOIN pets p ON hr.pet_id = p.pet_id
    WHERE p.owner_id = ?
    ORDER BY hr.record_date DESC
");
$recordsStmt->bind_param("i", $userId);
$recordsStmt->execute();
$recordsResult = $recordsStmt->get_result();
while ($record = $recordsResult->fetch_assoc()) {
    $records[] = $record;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Health Records - PetCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .health-record-card {
            border-left: 4px solid #0d6efd;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .pet-tag {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #e9ecef;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
        }
        .pet-image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: absolute;
            top: -25px;
            right: 20px;
        }
        .record-date {
            color: #6c757d;
            font-size: 0.9rem;
        }
        .next-visit {
            background-color: #e7f5ff;
            border-left: 3px solid #0d6efd;
            padding: 0.5rem 1rem;
            border-radius: 0.25rem;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-heartbeat text-primary me-2"></i> Pet Health Records</h2>
        </div>

        <?php echo $message; ?>

        <div class="row">
            <!-- Add New Record Form -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Add New Health Record</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="pet_id" class="form-label">Select Pet <span class="text-danger">*</span></label>
                                <select class="form-select" id="pet_id" name="pet_id" required>
                                    <option value="">Choose a pet...</option>
                                    <?php foreach ($pets as $pet): ?>
                                        <option value="<?php echo $pet['pet_id']; ?>">
                                            <?php echo htmlspecialchars($pet['pet_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="record_date" class="form-label">Record Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="record_date" name="record_date" 
                                       value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="medication" class="form-label">Medication / Treatment</label>
                                <input type="text" class="form-control" id="medication" name="medication">
                            </div>
                            
                            <div class="mb-3">
                                <label for="next_visit" class="form-label">Next Visit (if any)</label>
                                <input type="date" class="form-control" id="next_visit" name="next_visit">
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-plus-circle me-2"></i> Add Record
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Health Records List -->
            <div class="col-lg-8">
                <?php if (empty($records)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> No health records found. Add your first record using the form.
                    </div>
                <?php else: ?>
                    <?php 
                    // First, get all pet images in one query
                    $petImages = [];
                    $petsStmt = $conn->prepare("
                        SELECT p.pet_id, p.pet_name, p.photo 
                        FROM pets p 
                        INNER JOIN health_records hr ON p.pet_id = hr.pet_id 
                        WHERE p.owner_id = ?
                        GROUP BY p.pet_id
                    ");
                    $petsStmt->bind_param("i", $userId);
                    $petsStmt->execute();
                    $petsResult = $petsStmt->get_result();
                    while ($pet = $petsResult->fetch_assoc()) {
                        $petImages[$pet['pet_id']] = $pet['photo'] ?? '';
                    }
                    ?>
                    
                    <?php foreach ($records as $record): 
                        $petImage = $petImages[$record['pet_id']] ?? '';
                    ?>
                        <div class="card health-record-card mb-4">
                            <div class="card-body position-relative pt-4">
                                <?php if (!empty($petImage) && file_exists($petImage)): ?>
                                    <img src="<?php echo htmlspecialchars($petImage); ?>" alt="<?php echo htmlspecialchars($record['pet_name']); ?>" class="pet-image">
                                <?php else: ?>
                                    <div class="pet-image bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; border-radius: 50%; border: 3px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                        <i class="fas fa-paw text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <span class="pet-tag">
                                    <i class="fas fa-paw me-1"></i> <?php echo htmlspecialchars($record['pet_name']); ?>
                                </span>
                                
                                <div class="record-date mb-2">
                                    <i class="far fa-calendar-alt me-1"></i> 
                                    <?php echo date('F j, Y', strtotime($record['record_date'])); ?>
                                </div>
                                
                                <h5 class="card-title"><?php echo htmlspecialchars($record['description']); ?></h5>
                                
                                <?php if (!empty($record['medication'])): ?>
                                    <div class="mb-2">
                                        <strong>Medication/Treatment:</strong>
                                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($record['medication'])); ?></p>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($record['next_visit'])): ?>
                                    <div class="next-visit">
                                        <i class="far fa-calendar-check me-1"></i>
                                        <strong>Next Visit:</strong> 
                                        <?php echo date('F j, Y', strtotime($record['next_visit'])); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
