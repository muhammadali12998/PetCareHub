<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is a vet
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'vet') {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: vet-patients.php');
    exit();
}

$petId = (int)$_GET['id'];
$vetId = $_SESSION['user_id'];
$message = '';

// Fetch pet details with owner information
$petQuery = "
    SELECT p.*, 
           po.first_name as owner_first_name, 
           po.last_name as owner_last_name,
           po.email as owner_email,
           po.phone as owner_phone,
           (SELECT COUNT(*) FROM medical_records WHERE pet_id = p.pet_id) as total_records,
           (SELECT COUNT(*) FROM appointments WHERE pet_id = p.pet_id) as total_appointments
    FROM pets p
    JOIN pet_owners po ON p.owner_id = po.id
    WHERE p.pet_id = ?
";

$stmt = $conn->prepare($petQuery);
$stmt->bind_param("i", $petId);
$stmt->execute();
$pet = $stmt->get_result()->fetch_assoc();

if (!$pet) {
    header('Location: vet-patients.php?error=pet_not_found');
    exit();
}

// Fetch recent medical records
$recordsQuery = "
    SELECT * FROM medical_records 
    WHERE pet_id = ? 
    ORDER BY record_date DESC 
    LIMIT 5
";
$stmt = $conn->prepare($recordsQuery);
$stmt->bind_param("i", $petId);
$stmt->execute();
$recentRecords = $stmt->get_result();

// Fetch upcoming appointments
$appointmentsQuery = "
    SELECT a.*, 
           CONCAT(po.first_name, ' ', po.last_name) as owner_name
    FROM appointments a
    JOIN pets p ON a.pet_id = p.pet_id
    JOIN pet_owners po ON p.owner_id = po.id
    WHERE a.pet_id = ? 
    AND a.appointment_date >= CURDATE()
    ORDER BY a.appointment_date ASC, a.appointment_time ASC
    LIMIT 3
";
$stmt = $conn->prepare($appointmentsQuery);
$stmt->bind_param("i", $petId);
$stmt->execute();
$upcomingAppointments = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pet['pet_name']); ?> - Pet Details | PetCareHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        .pet-photo {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            border: 3px solid #fff;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            border: none;
        }
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #eee;
            font-weight: 600;
        }
        .badge {
            font-weight: 500;
        }
        .info-label {
            color: #6c757d;
            font-weight: 500;
        }
        .info-value {
            font-weight: 500;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container py-4">
        <!-- Back Button -->
        <div class="mb-4">
            <a href="vet-patients.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Patients
            </a>
        </div>

        <!-- Pet Header -->
        <div class="row mb-4">
            <div class="col-md-3 text-center">
                <?php
                $imagePath = '';
                if (!empty($pet['photo'])) {
                    $imagePath = 'uploads/' . htmlspecialchars($pet['photo']);
                    if (!file_exists($imagePath)) {
                        $imagePath = 'https://via.placeholder.com/200?text=' . urlencode($pet['pet_name']);
                    }
                } else {
                    $imagePath = 'https://via.placeholder.com/200?text=' . urlencode($pet['pet_name']);
                }
                ?>
                <img src="<?php echo $imagePath; ?>" 
                     alt="<?php echo htmlspecialchars($pet['pet_name']); ?>" 
                     class="pet-photo mb-3"
                     onerror="this.onerror=null; this.src='https://via.placeholder.com/200?text=<?php echo urlencode($pet['pet_name']); ?>'">
                <h4 class="mb-0"><?php echo htmlspecialchars($pet['pet_name']); ?></h4>
                <p class="text-muted mb-2"><?php echo ucfirst(htmlspecialchars($pet['animal_type'])); ?></p>
                
                <div class="d-flex justify-content-center gap-2 mb-3">
                    <span class="badge bg-primary">
                        <i class="fas fa-notes-medical me-1"></i> 
                        <?php echo $pet['total_records']; ?> Records
                    </span>
                    <span class="badge bg-info text-dark">
                        <i class="fas fa-calendar-check me-1"></i> 
                        <?php echo $pet['total_appointments']; ?> Appts
                    </span>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="add-medical-record.php?pet_id=<?php echo $petId; ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Add Record
                    </a>
                    <a href="#" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editPetModal">
                        <i class="fas fa-edit me-1"></i> Edit Pet
                    </a>
                </div>
            </div>
            
            <div class="col-md-9">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">Pet Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="info-label">Breed</div>
                                    <div class="info-value"><?php echo !empty($pet['breed']) ? htmlspecialchars($pet['breed']) : 'Not specified'; ?></div>
                                </div>
                                <div class="mb-3">
                                    <div class="info-label">Age</div>
                                    <div class="info-value">
                                        <?php 
                                        if (!empty($pet['age'])) {
                                            echo $pet['age'] . ' years';
                                        } else {
                                            echo 'Not specified';
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="info-label">Animal Type</div>
                                    <div class="info-value"><?php echo ucfirst(htmlspecialchars($pet['animal_type'])); ?></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="info-label">Owner</div>
                                    <div class="info-value">
                                        <?php echo htmlspecialchars($pet['owner_first_name'] . ' ' . $pet['owner_last_name']); ?>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="info-label">Contact</div>
                                    <div class="info-value">
                                        <a href="tel:<?php echo htmlspecialchars($pet['owner_phone']); ?>" class="text-decoration-none">
                                            <i class="fas fa-phone me-1"></i> <?php echo htmlspecialchars($pet['owner_phone']); ?>
                                        </a>
                                    </div>
                                    <div class="info-value">
                                        <a href="mailto:<?php echo htmlspecialchars($pet['owner_email']); ?>" class="text-decoration-none">
                                            <i class="fas fa-envelope me-1"></i> <?php echo htmlspecialchars($pet['owner_email']); ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php if (!empty($pet['health_info'])): ?>
                        <div class="mt-4">
                            <h6 class="mb-3">Health Information</h6>
                            <div class="p-3 bg-light rounded">
                                <?php echo nl2br(htmlspecialchars($pet['health_info'])); ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Recent Medical Records -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Recent Medical Records</h5>
                        <a href="vet-medical-history.php?pet_id=<?php echo $petId; ?>" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if ($recentRecords->num_rows > 0): ?>
                            <div class="list-group list-group-flush">
                                <?php while ($record = $recentRecords->fetch_assoc()): ?>
                                    <div class="list-group-item border-0 px-0 py-2">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="mb-1"><?php echo htmlspecialchars($record['record_type']); ?></h6>
                                                <small class="text-muted">
                                                    <?php echo date('M j, Y', strtotime($record['record_date'])); ?>
                                                    <?php if (!empty($record['veterinarian'])): ?>
                                                        • Dr. <?php echo htmlspecialchars($record['veterinarian']); ?>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                            <a href="view-record.php?id=<?php echo $record['record_id']; ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-notes-medical fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No medical records found</p>
                                <a href="add-medical-record.php?pet_id=<?php echo $petId; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i> Add First Record
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Upcoming Appointments -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Upcoming Appointments</h5>
                        <a href="vet-appointments.php?pet_id=<?php echo $petId; ?>" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if ($upcomingAppointments->num_rows > 0): ?>
                            <div class="list-group list-group-flush">
                                <?php while ($appt = $upcomingAppointments->fetch_assoc()): 
                                    $apptTime = strtotime($appt['appointment_time']);
                                    $apptDate = strtotime($appt['appointment_date']);
                                ?>
                                    <div class="list-group-item border-0 px-0 py-2">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="mb-1"><?php echo isset($appt['appointment_type']) ? htmlspecialchars($appt['appointment_type']) : 'Appointment'; ?></h6>
                                                <small class="text-muted">
                                                    <i class="far fa-calendar me-1"></i> 
                                                    <?php echo date('M j, Y', $apptDate); ?>
                                                    • 
                                                    <i class="far fa-clock me-1"></i>
                                                    <?php echo date('h:i A', $apptTime); ?>
                                                </small>
                                                <?php if (!empty($appt['notes'])): ?>
                                                    <div class="mt-1 small text-muted text-truncate" style="max-width: 250px;">
                                                        <?php echo htmlspecialchars($appt['notes']); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <span class="badge bg-<?php 
                                                echo $appt['status'] === 'completed' ? 'success' : 
                                                    ($appt['status'] === 'cancelled' ? 'danger' : 'info'); 
                                            ?>">
                                                <?php echo ucfirst(htmlspecialchars($appt['status'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="far fa-calendar-alt fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No upcoming appointments</p>
                                <a href="create-appointment.php?pet_id=<?php echo $petId; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i> Schedule Appointment
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Pet Modal -->
    <div class="modal fade" id="editPetModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Pet Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="update-pet.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="pet_id" value="<?php echo $petId; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Pet Name</label>
                            <input type="text" class="form-control" name="pet_name" value="<?php echo htmlspecialchars($pet['pet_name']); ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Animal Type</label>
                                    <select class="form-select" name="animal_type" required>
                                        <option value="dog" <?php echo $pet['animal_type'] === 'dog' ? 'selected' : ''; ?>>Dog</option>
                                        <option value="cat" <?php echo $pet['animal_type'] === 'cat' ? 'selected' : ''; ?>>Cat</option>
                                        <option value="bird" <?php echo $pet['animal_type'] === 'bird' ? 'selected' : ''; ?>>Bird</option>
                                        <option value="other" <?php echo $pet['animal_type'] === 'other' ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Breed</label>
                                    <input type="text" class="form-control" name="breed" value="<?php echo htmlspecialchars($pet['breed'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Age (years)</label>
                                    <input type="number" class="form-control" name="age" min="0" max="50" value="<?php echo htmlspecialchars($pet['age'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Profile Photo</label>
                                    <input class="form-control" type="file" name="photo" accept="image/*">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Health Information</label>
                            <textarea class="form-control" name="health_info" rows="4"><?php echo htmlspecialchars($pet['health_info'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Enable Bootstrap tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>
