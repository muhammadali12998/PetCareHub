<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is a vet
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$vetId = $_SESSION['user_id'];
$message = '';

// Handle appointment status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $appointmentId = $_POST['appointment_id'];
    $newStatus = $_POST['status'];
    
    $updateStmt = $conn->prepare("UPDATE appointments SET status = ? WHERE appointment_id = ? AND vet_id = ?");
    $updateStmt->bind_param("sii", $newStatus, $appointmentId, $vetId);
    
    if ($updateStmt->execute()) {
        $message = '<div class="alert alert-success">Appointment status updated successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error updating appointment: ' . $conn->error . '</div>';
    }
}

// Fetch vet's appointments with pet and owner details
$appointments = [];
$appointmentsStmt = $conn->prepare("
    SELECT 
        a.*, 
        p.pet_name, 
        p.animal_type as species,
        p.breed,
        p.age,
        p.health_info,
        po.first_name as owner_first_name,
        po.last_name as owner_last_name,
        po.phone as owner_phone
    FROM appointments a
    JOIN pets p ON a.pet_id = p.pet_id
    JOIN pet_owners po ON p.owner_id = po.id
    WHERE a.vet_id = ?
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$appointmentsStmt->bind_param("i", $vetId);
$appointmentsStmt->execute();
$appointmentsResult = $appointmentsStmt->get_result();
while ($appointment = $appointmentsResult->fetch_assoc()) {
    $appointments[] = $appointment;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vet Appointments - PetCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .appointment-card {
            border-left: 4px solid #0d6efd;
            transition: transform 0.2s;
            margin-bottom: 1rem;
        }
        .appointment-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }
        .status-badge {
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            text-transform: capitalize;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-confirmed {
            background-color: #d4edda;
            color: #155724;
        }
        .status-completed {
            background-color: #e2e3e5;
            color: #383d41;
        }
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        .pet-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        .action-buttons .btn {
            margin: 0 2px;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="far fa-calendar-check text-primary me-2"></i> My Appointments</h2>
            <div>
                <a href="#" class="btn btn-outline-primary me-2" id="filterToday">Today</a>
                <a href="#" class="btn btn-outline-secondary me-2" id="filterUpcoming">Upcoming</a>
                <a href="#" class="btn btn-outline-secondary" id="filterAll">All</a>
            </div>
        </div>

        <?php echo $message; ?>

        <div class="row">
            <div class="col-lg-12">
                <?php if (empty($appointments)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> No appointments found.
                    </div>
                <?php else: ?>
                    <?php foreach ($appointments as $appt): 
                        $apptDateTime = new DateTime($appt['appointment_date'] . ' ' . $appt['appointment_time']);
                        $now = new DateTime();
                        $isPastAppointment = $apptDateTime < $now;
                        $statusClass = 'status-' . $appt['status'];
                        $statusLabel = ucfirst($appt['status']);
                    ?>
                        <div class="card mb-3 appointment-card" data-date="<?php echo $appt['appointment_date']; ?>">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-1 text-center">
                                        <i class="fas fa-paw fa-2x text-primary"></i>
                                    </div>
                                    <div class="col-md-3">
                                        <h5 class="mb-1"><?php echo htmlspecialchars($appt['pet_name']); ?></h5>
                                        <p class="text-muted mb-1">
                                            <i class="fas fa-paw me-1"></i> 
                                            <?php echo htmlspecialchars(ucfirst($appt['species'])); ?>
                                            <?php if (!empty($appt['breed'])): ?>
                                                (<?php echo htmlspecialchars($appt['breed']); ?>)
                                            <?php endif; ?>
                                        </p>
                                        <p class="text-muted mb-0">
                                            <i class="fas fa-user me-1"></i> 
                                            <?php echo htmlspecialchars($appt['owner_first_name'] . ' ' . $appt['owner_last_name']); ?>
                                        </p>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="mb-1">
                                            <i class="far fa-calendar me-1"></i> 
                                            <?php echo $apptDateTime->format('F j, Y'); ?>
                                        </p>
                                        <p class="mb-1">
                                            <i class="far fa-clock me-1"></i> 
                                            <?php echo $apptDateTime->format('g:i A'); ?>
                                            <?php if ($isPastAppointment): ?>
                                                <span class="badge bg-secondary ms-2">Past</span>
                                            <?php endif; ?>
                                        </p>
                                        <p class="mb-0">
                                            <i class="fas fa-phone me-1"></i> 
                                            <?php echo htmlspecialchars($appt['owner_phone']); ?>
                                        </p>
                                    </div>
                                    <div class="col-md-3">
                                        <?php if (!empty($appt['reason'])): ?>
                                            <p class="mb-1"><strong>Reason:</strong> <?php echo nl2br(htmlspecialchars($appt['reason'])); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($appt['medication'])): ?>
                                            <p class="mb-0"><strong>Medication:</strong> <?php echo nl2br(htmlspecialchars($appt['medication'])); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <span class="status-badge <?php echo $statusClass; ?> mb-2 d-inline-block">
                                            <?php echo $statusLabel; ?>
                                        </span>
                                        <div class="action-buttons">
                                            <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to update this appointment status?')">
                                                <input type="hidden" name="appointment_id" value="<?php echo $appt['appointment_id']; ?>">
                                                <select name="status" class="form-select form-select-sm mb-2" onchange="this.form.submit()">
                                                    <option value="pending" <?php echo $appt['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="confirmed" <?php echo $appt['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                    <option value="completed" <?php echo $appt['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                    <option value="cancelled" <?php echo $appt['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                                <input type="hidden" name="update_status" value="1">
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Filter appointments
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            
            // Today's appointments
            document.getElementById('filterToday').addEventListener('click', function(e) {
                e.preventDefault();
                filterAppointments('today');
            });
            
            // Upcoming appointments
            document.getElementById('filterUpcoming').addEventListener('click', function(e) {
                e.preventDefault();
                filterAppointments('upcoming');
            });
            
            // All appointments
            document.getElementById('filterAll').addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.appointment-card').forEach(card => {
                    card.style.display = '';
                });
            });
            
            function filterAppointments(filter) {
                const today = new Date().toISOString().split('T')[0];
                document.querySelectorAll('.appointment-card').forEach(card => {
                    const appointmentDate = card.getAttribute('data-date');
                    if (filter === 'today' && appointmentDate === today) {
                        card.style.display = '';
                    } else if (filter === 'upcoming' && appointmentDate >= today) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }
            
            // Show upcoming appointments by default
            filterAppointments('upcoming');
        });
    </script>
</body>
</html>
