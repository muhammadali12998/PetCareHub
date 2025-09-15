<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$message = '';

// Handle form submission for new appointment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_appointment'])) {
    $petId = $_POST['pet_id'];
    $vetId = $_POST['vet_id'];
    $appointmentDate = $_POST['appointment_date'];
    $appointmentTime = $_POST['appointment_time'];
    $reason = trim($_POST['reason']);
    
    // Validate input
    if (empty($petId) || empty($vetId) || empty($appointmentDate) || empty($appointmentTime) || empty($reason)) {
        $message = '<div class="alert alert-danger">Please fill in all required fields.</div>';
    } else {
        // Check if the pet belongs to the logged-in user
        $checkPet = $conn->prepare("SELECT pet_id FROM pets WHERE pet_id = ? AND owner_id = ?");
        $checkPet->bind_param("ii", $petId, $userId);
        $checkPet->execute();
        $checkPet->store_result();
        
        if ($checkPet->num_rows > 0) {
            // Insert new appointment
            $stmt = $conn->prepare("INSERT INTO appointments (pet_id, vet_id, appointment_date, appointment_time, reason) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iisss", $petId, $vetId, $appointmentDate, $appointmentTime, $reason);
            
            if ($stmt->execute()) {
                $message = '<div class="alert alert-success">Appointment booked successfully! Our team will contact you soon to confirm.</div>';
            } else {
                $message = '<div class="alert alert-danger">Error booking appointment: ' . $conn->error . '</div>';
            }
        } else {
            $message = '<div class="alert alert-danger">Invalid pet selected.</div>';
        }
    }
}

// Fetch user's pets for the dropdown
$pets = [];
$petsStmt = $conn->prepare("SELECT pet_id, pet_name FROM pets WHERE owner_id = ?");
$petsStmt->bind_param("i", $userId);
$petsStmt->execute();
$petsResult = $petsStmt->get_result();
while ($pet = $petsResult->fetch_assoc()) {
    $pets[] = $pet;
}

// Fetch all veterinarians
$vets = [];
$vetsStmt = $conn->prepare("SELECT id, CONCAT(first_name, ' ', last_name) as vet_name FROM veterinarians");
$vetsStmt->execute();
$vetsResult = $vetsStmt->get_result();
while ($vet = $vetsResult->fetch_assoc()) {
    $vets[] = $vet;
}

// If no vets found, show message
if (empty($vets)) {
    $message = '<div class="alert alert-warning">No veterinarians found. Please contact the administrator to add veterinarians to the system.</div>';
}

// Fetch user's appointments
$appointments = [];
$appointmentsStmt = $conn->prepare("
    SELECT a.*, p.pet_name, v.first_name as vet_first_name, v.last_name as vet_last_name 
    FROM appointments a
    JOIN pets p ON a.pet_id = p.pet_id
    JOIN pet_owners v ON a.vet_id = v.id
    WHERE p.owner_id = ?
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$appointmentsStmt->bind_param("i", $userId);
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
    <title>PetCare - My Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .appointment-card {
            border-left: 4px solid #0d6efd;
            transition: transform 0.2s;
        }
        .appointment-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        .status-badge {
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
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
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="far fa-calendar-check text-primary me-2"></i> My Appointments</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookAppointmentModal">
                <i class="fas fa-plus me-1"></i> Book New Appointment
            </button>
        </div>

        <?php echo $message; ?>

        <div class="row">
            <div class="col-lg-12">
                <?php if (empty($appointments)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> No appointments found. Book your first appointment using the button above.
                    </div>
                <?php else: ?>
                    <?php foreach ($appointments as $appointment): 
                        $statusClass = 'status-' . $appointment['status'];
                        $appointmentDateTime = new DateTime($appointment['appointment_date'] . ' ' . $appointment['appointment_time']);
                        $now = new DateTime();
                        $isPastAppointment = $appointmentDateTime < $now;
                    ?>
                        <div class="card mb-3 appointment-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 class="card-title mb-1">
                                            <?php echo htmlspecialchars($appointment['pet_name']); ?> 
                                            <small class="text-muted">with Dr. <?php echo htmlspecialchars($appointment['vet_first_name'] . ' ' . $appointment['vet_last_name']); ?></small>
                                        </h5>
                                        <p class="mb-2">
                                            <i class="far fa-calendar me-1"></i> 
                                            <?php echo $appointmentDateTime->format('F j, Y'); ?> at 
                                            <?php echo $appointmentDateTime->format('g:i A'); ?>
                                            <?php if ($isPastAppointment): ?>
                                                <span class="badge bg-secondary ms-2">Past</span>
                                            <?php endif; ?>
                                        </p>
                                        <?php if (!empty($appointment['reason'])): ?>
                                            <p class="mb-2"><i class="fas fa-sticky-note me-1"></i> <?php echo nl2br(htmlspecialchars($appointment['reason'])); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-end">
                                        <span class="status-badge <?php echo $statusClass; ?>">
                                            <?php echo ucfirst($appointment['status']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Book Appointment Modal -->
    <div class="modal fade" id="bookAppointmentModal" tabindex="-1" aria-labelledby="bookAppointmentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bookAppointmentModalLabel">Book New Appointment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="appointments.php">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="pet_id" class="form-label">Select Pet</label>
                            <select class="form-select" id="pet_id" name="pet_id" required>
                                <option value="" selected disabled>Choose your pet...</option>
                                <?php foreach ($pets as $pet): ?>
                                    <option value="<?php echo $pet['pet_id']; ?>"><?php echo htmlspecialchars($pet['pet_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="vet_id" class="form-label">Select Veterinarian</label>
                            <select class="form-select" id="vet_id" name="vet_id" required>
                                <option value="" selected disabled>Select a vet...</option>
                                <?php foreach ($vets as $vet): ?>
                                    <option value="<?php echo $vet['id']; ?>">Dr. <?php echo htmlspecialchars($vet['vet_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="appointment_date" class="form-label">Date</label>
                                <input type="date" class="form-control" id="appointment_date" name="appointment_date" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="appointment_time" class="form-label">Time</label>
                                <input type="time" class="form-control" id="appointment_time" name="appointment_time" min="09:00" max="17:00" required>
                                <small class="text-muted">Clinic hours: 9:00 AM - 5:00 PM</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="reason" class="form-label">Reason for Visit</label>
                            <textarea class="form-control" id="reason" name="reason" rows="3" required placeholder="Please describe the reason for the appointment"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="book_appointment" class="btn btn-primary">Book Appointment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set minimum time to current time if today's date is selected
        document.getElementById('appointment_date').addEventListener('change', function() {
            const now = new Date();
            const today = now.toISOString().split('T')[0];
            const timeInput = document.getElementById('appointment_time');
            
            if (this.value === today) {
                // Set minimum time to current time + 1 hour
                const currentHour = now.getHours();
                const currentMinute = now.getMinutes();
                const minTime = `${String(currentHour).padStart(2, '0')}:${String(currentMinute).padStart(2, '0')}`;
                timeInput.min = minTime;
                
                // If current time is after 5 PM, disable time input
                if (currentHour >= 17) {
                    timeInput.disabled = true;
                    timeInput.placeholder = "Clinic is closed for today";
                } else {
                    timeInput.disabled = false;
                    timeInput.placeholder = "";
                }
            } else {
                timeInput.min = '09:00';
                timeInput.disabled = false;
                timeInput.placeholder = "";
            }
            
            // Reset time value if it's before the new min time
            if (timeInput.value && timeInput.value < timeInput.min) {
                timeInput.value = timeInput.min;
            }
        });
    </script>
</body>
</html>
