<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is a vet
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'vet') {
    header('Location: login.php');
    exit();
}

$vetId = $_SESSION['user_id'];
$petId = isset($_GET['pet_id']) ? (int)$_FETCH_GET['pet_id'] : 0;

// Fetch pet details
$pet = [];
$appointments = [];
$medicalRecords = [];

if ($petId > 0) {
    // Get pet details
    $petStmt = $conn->prepare("
        SELECT p.*, po.first_name as owner_first_name, po.last_name as owner_last_name, po.email as owner_email, po.phone as owner_phone
        FROM pets p
        JOIN pet_owners po ON p.owner_id = po.id
        WHERE p.pet_id = ?
    ");
    $petStmt->bind_param("i", $petId);
    $petStmt->execute();
    $pet = $petStmt->get_result()->fetch_assoc();
    
    if ($pet) {
        // Get pet's medical records
        $recordsStmt = $conn->prepare("
            SELECT mr.*, v.first_name as vet_first_name, v.last_name as vet_last_name
            FROM medical_records mr
            JOIN veterinarians v ON mr.vet_id = v.id
            WHERE mr.pet_id = ?
            ORDER BY mr.record_date DESC, mr.record_time DESC
        ");
        $recordsStmt->bind_param("i", $petId);
        $recordsStmt->execute();
        $medicalRecords = $recordsStmt->get_result()->fetch_all(MYSQLI_ASSOC);
        
        // Get pet's appointments with this vet
        $apptStmt = $conn->prepare("
            SELECT * FROM appointments 
            WHERE pet_id = ? AND vet_id = ?
            ORDER BY appointment_date DESC, appointment_time DESC
        ");
        $apptStmt->bind_param("ii", $petId, $vetId);
        $apptStmt->execute();
        $appointments = $apptStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Medical History | PetCareHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
            margin: 0 0 30px;
        }
        .timeline:before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e0e0e0;
        }
        .timeline-item {
            position: relative;
            padding: 20px 0;
            padding-left: 30px;
        }
        .timeline-item:before {
            content: '';
            position: absolute;
            left: -9px;
            top: 30px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #0d6efd;
            border: 3px solid #fff;
        }
        .record-card {
            transition: all 0.3s ease;
        }
        .record-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container py-5">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="vet-dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="vet-appointments.php">Appointments</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pet Medical History</li>
            </ol>
        </nav>

        <?php if (empty($pet)): ?>
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i> No pet found with the provided ID or you don't have permission to view this pet's records.
            </div>
        <?php else: ?>
            <!-- Pet Info Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h4 mb-0">
                            <i class="fas fa-paw text-primary me-2"></i>
                            <?php echo htmlspecialchars($pet['pet_name']); ?>
                            <small class="text-muted"><?php echo htmlspecialchars(ucfirst($pet['animal_type'])); ?></small>
                        </h2>
                        <div>
                            <span class="badge bg-<?php echo $pet['status'] === 'active' ? 'success' : 'secondary'; ?> me-2">
                                <?php echo ucfirst($pet['status']); ?>
                            </span>
                            <a href="#" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addRecordModal">
                                <i class="fas fa-plus me-1"></i> Add Record
                            </a>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Breed:</strong> <?php echo htmlspecialchars($pet['breed']); ?></p>
                            <p class="mb-1"><strong>Age:</strong> <?php echo $pet['age'] ?? 'N/A'; ?> years</p>
                            <p class="mb-1"><strong>Weight:</strong> <?php echo $pet['weight'] ? $pet['weight'] . ' kg' : 'N/A'; ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Owner:</strong> <?php echo htmlspecialchars($pet['owner_first_name'] . ' ' . $pet['owner_last_name']); ?></p>
                            <p class="mb-1"><strong>Contact:</strong> <?php echo htmlspecialchars($pet['owner_phone']); ?></p>
                            <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($pet['owner_email']); ?></p>
                        </div>
                    </div>
                    
                    <?php if (!empty($pet['health_info'])): ?>
                        <div class="mt-3">
                            <h6 class="mb-2">Health Notes</h6>
                            <div class="p-3 bg-light rounded">
                                <?php echo nl2br(htmlspecialchars($pet['health_info'])); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Medical Records Timeline -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-notes-medical me-2 text-primary"></i>Medical Records</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($medicalRecords)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No medical records found for this pet.</p>
                        </div>
                    <?php else: ?>
                        <div class="timeline">
                            <?php foreach ($medicalRecords as $record): 
                                $recordDate = new DateTime($record['record_date'] . ' ' . $record['record_time']);
                            ?>
                                <div class="timeline-item">
                                    <div class="card record-card mb-3">
                                        <div class="card-header bg-light">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0">
                                                    <?php echo htmlspecialchars($record['title']); ?>
                                                    <?php if ($record['follow_up_required']): ?>
                                                        <span class="badge bg-warning text-dark ms-2">Follow-up Required</span>
                                                    <?php endif; ?>
                                                </h6>
                                                <small class="text-muted">
                                                    <?php echo $recordDate->format('M j, Y \a\t h:i A'); ?>
                                                    by <?php echo htmlspecialchars($record['vet_first_name'] . ' ' . $record['vet_last_name']); ?>
                                                </small>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <h6>Diagnosis</h6>
                                            <p><?php echo nl2br(htmlspecialchars($record['diagnosis'])); ?></p>
                                            
                                            <?php if (!empty($record['treatment'])): ?>
                                                <h6 class="mt-3">Treatment</h6>
                                                <p><?php echo nl2br(htmlspecialchars($record['treatment'])); ?></p>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($record['prescription'])): ?>
                                                <h6 class="mt-3">Prescription</h6>
                                                <div class="p-2 bg-light rounded">
                                                    <?php echo nl2br(htmlspecialchars($record['prescription'])); ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($record['notes'])): ?>
                                                <h6 class="mt-3">Notes</h6>
                                                <p class="text-muted"><?php echo nl2br(htmlspecialchars($record['notes'])); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Appointments History -->
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="far fa-calendar-alt me-2 text-primary"></i>Appointment History</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($appointments)): ?>
                        <div class="text-center py-4">
                            <i class="far fa-calendar-times fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No previous appointments found.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date & Time</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($appointments as $appt): 
                                        $apptDateTime = new DateTime($appt['appointment_date'] . ' ' . $appt['appointment_time']);
                                    ?>
                                        <tr>
                                            <td><?php echo $apptDateTime->format('M j, Y \a\t h:i A'); ?></td>
                                            <td><?php echo ucfirst($appt['appointment_type']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $appt['status'] === 'completed' ? 'success' : 
                                                        ($appt['status'] === 'scheduled' ? 'primary' : 
                                                        ($appt['status'] === 'cancelled' ? 'danger' : 'secondary')); 
                                                ?>">
                                                    <?php echo ucfirst($appt['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo !empty($appt['notes']) ? substr($appt['notes'], 0, 50) . '...' : 'No notes'; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Add Record Modal -->
    <div class="modal fade" id="addRecordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Medical Record</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="save-medical-record.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="pet_id" value="<?php echo $petId; ?>">
                        <input type="hidden" name="vet_id" value="<?php echo $vetId; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control" name="record_date" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Time</label>
                                <input type="time" class="form-control" name="record_time" value="<?php echo date('H:i'); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Diagnosis</label>
                            <textarea class="form-control" name="diagnosis" rows="3" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Treatment</label>
                            <textarea class="form-control" name="treatment" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Prescription</label>
                            <textarea class="form-control" name="prescription" rows="2" placeholder="Medications, dosage, frequency, etc."></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" rows="2" placeholder="Additional notes or observations"></textarea>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="follow_up_required" id="followUpCheck">
                            <label class="form-check-label" for="followUpCheck">
                                Follow-up required
                            </label>
                        </div>
                        
                        <div class="mb-3" id="followUpDateContainer" style="display: none;">
                            <label class="form-label">Follow-up Date</label>
                            <input type="date" class="form-control" name="follow_up_date">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Record</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle follow-up date field
        document.getElementById('followUpCheck').addEventListener('change', function() {
            document.getElementById('followUpDateContainer').style.display = this.checked ? 'block' : 'none';
        });
    </script>
</body>
</html>
