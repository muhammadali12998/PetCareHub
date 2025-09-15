<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is a vet
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'vet') {
    header('Location: login.php');
    exit();
}

$vetId = $_SESSION['user_id'];

// Get today's date for filtering
$today = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veterinarian Dashboard | PetCareHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container py-5">
        <div class="row mb-4">
            <div class="col-12">
                <h2>Welcome, Dr. <?php echo htmlspecialchars($_SESSION['first_name'] ?? 'Veterinarian'); ?></h2>
                <p class="text-muted">Here's what's happening with your practice today.</p>
            </div>
        </div>

        <!-- AI Assistant -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <div class="col-md-8 p-4">
                                <h4><i class="fas fa-robot text-primary me-2"></i> AI Assistant</h4>
                                <p class="text-muted">Get AI-powered insights and assistance for your veterinary practice.</p>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="ai-symptom-checker.php" class="btn btn-primary">
                                        <i class="fas fa-stethoscope me-2"></i> Symptom Checker
                                    </a>
                                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#aiAssistantModal">
                                        <i class="fas fa-comments me-2"></i> Chat with AI
                                    </button>
                                    <a href="#" class="btn btn-outline-secondary">
                                        <i class="fas fa-chart-line me-2"></i> Health Trends
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-4 d-none d-md-block bg-light rounded-end">
                                <div class="h-100 d-flex align-items-center justify-content-center p-3">
                                    <img src="https://cdn-icons-png.flaticon.com/512/2491/2491991.png" alt="AI Assistant" class="img-fluid" style="max-height: 120px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="d-flex align-items-center">
                        <div class="card-icon bg-primary text-white me-3">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <div>
                            <h3 class="mb-0">
                                <?php
                                $stmt = $conn->prepare("SELECT COUNT(*) as count FROM appointments WHERE vet_id = ? AND appointment_date = ? AND status = 'scheduled'");
                                $stmt->bind_param("is", $vetId, $today);
                                $stmt->execute();
                                $result = $stmt->get_result()->fetch_assoc();
                                echo $result['count'];
                                ?>
                            </h3>
                            <p class="text-muted mb-0">Today's Appointments</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="d-flex align-items-center">
                        <div class="card-icon bg-warning text-white me-3">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div>
                            <h3 class="mb-0">
                                <?php
                                $pendingCount = 0;
                                $stmt = $conn->prepare("SELECT COUNT(DISTINCT a.pet_id) as count 
                                    FROM appointments a 
                                    WHERE a.vet_id = ? 
                                    AND a.status = 'completed' 
                                    AND NOT EXISTS (
                                        SELECT 1 FROM health_records hr 
                                        WHERE hr.pet_id = a.pet_id 
                                        AND DATE(hr.record_date) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                                    )");
                                if ($stmt) {
                                    $stmt->bind_param("i", $vetId);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    if ($result) {
                                        $row = $result->fetch_assoc();
                                        $pendingCount = $row ? $row['count'] : 0;
                                    }
                                    $stmt->close();
                                }
                                echo $pendingCount;
                                ?>
                            </h3>
                            <p class="text-muted mb-0">Pending Records</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="d-flex align-items-center">
                        <div class="card-icon bg-success text-white me-3">
                            <i class="fas fa-paw"></i>
                        </div>
                        <div>
                            <h3 class="mb-0">
                                <?php
                                $stmt = $conn->prepare("SELECT COUNT(DISTINCT pet_id) as count FROM appointments WHERE vet_id = ?");
                                $stmt->bind_param("i", $vetId);
                                $stmt->execute();
                                $result = $stmt->get_result()->fetch_assoc();
                                echo $result['count'];
                                ?>
                            </h3>
                            <p class="text-muted mb-0">Total Patients</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <a href="vet-appointments.php" class="text-decoration-none">
                    <div class="dashboard-card h-100">
                        <div class="card-icon bg-primary text-white">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h5>Appointments</h5>
                        <p class="text-muted small">Manage and schedule appointments</p>
                    </div>
                </a>
            </div>
            
            <div class="col-md-3">
                <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#quickRecordModal">
                    <div class="dashboard-card h-100">
                        <div class="card-icon bg-info text-white">
                            <i class="fas fa-notes-medical"></i>
                        </div>
                        <h5>Add Record</h5>
                        <p class="text-muted small">Create a new medical record</p>
                    </div>
                </a>
            </div>
            
            <div class="col-md-3">
                <a href="vet-patients.php" class="text-decoration-none">
                    <div class="dashboard-card h-100">
                        <div class="card-icon bg-success text-white">
                            <i class="fas fa-paw"></i>
                        </div>
                        <h5>My Patients</h5>
                        <p class="text-muted small">View patient records</p>
                    </div>
                </a>
            </div>
            
            <div class="col-md-3">
                <a href="vet-profile.php" class="text-decoration-none">
                    <div class="dashboard-card h-100">
                        <div class="card-icon bg-purple text-white">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <h5>My Profile</h5>
                        <p class="text-muted small">Update your profile</p>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Today's Appointments -->
        <div class="card mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="far fa-calendar-alt me-2 text-primary"></i>Today's Appointments</h5>
                <a href="vet-appointments.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <?php
                // Debug: Check the date being used
                $debug_today = date('Y-m-d');
                error_log("Debug - Today's date: " . $debug_today);
                error_log("Debug - Vet ID: " . $vetId);
                
                // Debug: Check if there are any appointments at all for this vet
                $debug_query = "SELECT COUNT(*) as total FROM appointments WHERE vet_id = " . $vetId;
                $debug_result = $conn->query($debug_query);
                $debug_row = $debug_result->fetch_assoc();
                error_log("Debug - Total appointments for vet: " . $debug_row['total']);
                
                // Modified query to use direct date comparison
                $query = "
                    SELECT a.*, p.pet_name, p.animal_type, 
                           po.first_name as owner_first_name, po.last_name as owner_last_name
                    FROM appointments a
                    JOIN pets p ON a.pet_id = p.pet_id
                    JOIN pet_owners po ON p.owner_id = po.id
                    WHERE a.vet_id = ? AND DATE(a.appointment_date) = CURDATE()
                    ORDER BY a.appointment_time ASC
                    LIMIT 5
                ";
                
                error_log("Debug - Query: " . $query);
                
                $stmt = $conn->prepare($query) or die($conn->error);
                $stmt->bind_param("i", $vetId);
                
                if (!$stmt->execute()) {
                    error_log("Error in appointments query: " . $stmt->error);
                }
                
                $appointments = $stmt->get_result();
                error_log("Debug - Found " . $appointments->num_rows . " appointments");
                
                // Debug: Log the first appointment if found
                if ($appointments->num_rows > 0) {
                    $first = $appointments->fetch_assoc();
                    error_log("Debug - First appointment data: " . print_r($first, true));
                    // Check if all required fields exist
                    $required_fields = ['appointment_time', 'pet_name', 'owner_first_name', 'owner_last_name', 'animal_type', 'status', 'appointment_id'];
                    $missing_fields = [];
                    foreach ($required_fields as $field) {
                        if (!array_key_exists($field, $first)) {
                            $missing_fields[] = $field;
                        }
                    }
                    if (!empty($missing_fields)) {
                        error_log("Debug - Missing fields in appointment data: " . implode(', ', $missing_fields));
                    }
                    // Reset the pointer
                    $appointments->data_seek(0);
                }
                
                if ($appointments->num_rows > 0) {
                    echo '<div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>Pet</th>
                                        <th>Owner</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>';
                    
                    while ($appt = $appointments->fetch_assoc()) {
                        // Debug: Log each appointment data
                        error_log("Processing appointment: " . print_r($appt, true));
                        
                        // Format the time
                        $time = !empty($appt['appointment_time']) ? date('h:i A', strtotime($appt['appointment_time'])) : 'N/A';
                        
                        // Format the status badge
                        $status = strtolower($appt['status']);
                        $badge_class = 'primary'; // default
                        if ($status === 'completed') {
                            $badge_class = 'success';
                        } elseif (in_array($status, ['cancelled', 'rejected', 'declined'])) {
                            $badge_class = 'danger';
                        } elseif (in_array($status, ['confirmed', 'scheduled', 'pending'])) {
                            $badge_class = 'info';
                        }
                        
                        echo '<tr>
                                <td>'.$time.'</td>
                                <td>'.htmlspecialchars($appt['pet_name'] ?? 'N/A').'</td>
                                <td>'.htmlspecialchars(($appt['owner_first_name'] ?? '').' '.($appt['owner_last_name'] ?? '')).'</td>
                                <td>'.ucfirst(htmlspecialchars($appt['animal_type'] ?? 'N/A')).'</td>
                                <td><span class="badge bg-'.$badge_class.'">'.ucfirst(htmlspecialchars($appt['status'] ?? 'N/A')).'</span></td>
                                <td class="d-flex gap-1">
                                    <a href="view-appointment.php?id='.($appt['appointment_id'] ?? '').'" class="btn btn-sm btn-outline-primary">View</a>
                                    <a href="vet-medical-history.php?pet_id='.($appt['pet_id'] ?? '').'" class="btn btn-sm btn-outline-info" title="View Medical History">
                                        <i class="fas fa-notes-medical"></i>
                                    </a>
                                </td>
                              </tr>';
                    }
                    
                    echo '      </tbody>
                          </table>
                        </div>';
                } else {
                    echo '<div class="text-center py-4">
                            <i class="far fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5>No appointments scheduled for today</h5>
                            <p class="text-muted">Your schedule is clear for today.</p>
                          </div>';
                }
                ?>
            </div>
        </div>

        <!-- My Patients Card -->
        <!-- <div class="col-md-6 col-xl-3 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                My Patients</div>
                            <?php
                            // Get total patients count
                            $stmt = $conn->prepare("
                                SELECT COUNT(DISTINCT p.pet_id) as total_patients
                                FROM pets p
                                JOIN appointments a ON p.pet_id = a.pet_id
                                WHERE a.vet_id = ?
                            ") or die($conn->error);
                            $stmt->bind_param("i", $vetId);
                            $stmt->execute();
                            $result = $stmt->get_result()->fetch_assoc();
                            $totalPatients = $result['total_patients'] ?? 0;
                            ?>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalPatients; ?></div>
                        </div>
                        <div class="col-auto">
                            <a href="vet-patients.php" class="btn btn-primary btn-circle">
                                <i class="fas fa-paw"></i>
                            </a>
                        </div>
                    </div>
                    <div class="mt-2">
                        <a href="vet-patients.php" class="text-xs text-gray-600">View All Patients <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div> -->
    </div>

    <!-- AI Assistant Modal -->
    <div class="modal fade" id="aiAssistantModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-robot text-primary me-2"></i> AI Assistant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="min-height: 400px;">
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-info-circle me-2"></i>
                        Ask me anything about pet care, diagnosis, or treatment options.
                    </div>
                    
                    <div id="aiChatContainer" class="mb-3 border rounded p-3" style="height: 250px; overflow-y: auto; background-color: #f8f9fa;">
                        <div class="ai-message mb-2">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-2">
                                    <i class="fas fa-robot text-primary"></i>
                                </div>
                                <div>
                                    <div class="bg-white p-2 rounded">
                                        <small class="text-muted">AI Assistant</small>
                                        <p class="mb-0">Hello, Dr. <?php echo htmlspecialchars($_SESSION['first_name'] ?? ''); ?>! How can I assist you today?</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <input type="text" id="aiQuestionInput" class="form-control" placeholder="Type your question...">
                        <button class="btn btn-primary" type="button" id="askAIButton">
                            <i class="fas fa-paper-plane me-1"></i> Send
                        </button>
                    </div>
                    <div class="form-text mt-2">
                        <i class="fas fa-exclamation-triangle text-warning me-1"></i>
                        For medical emergencies, please contact emergency services immediately.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Record Modal -->
    <div class="modal fade" id="quickRecordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Medical Record</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="quickRecordForm" onsubmit="return submitQuickRecord(event)">
                        <div class="mb-3">
                            <label for="petSelect" class="form-label">Select Pet</label>
                            <select class="form-select" id="petSelect" name="pet_id" required>
                                <option value="" selected disabled>Choose a pet...</option>
                                <?php
                                $petsStmt = $conn->prepare("
                                    SELECT DISTINCT p.pet_id, p.pet_name, po.first_name, po.last_name 
                                    FROM appointments a 
                                    JOIN pets p ON a.pet_id = p.pet_id 
                                    JOIN pet_owners po ON p.owner_id = po.id 
                                    WHERE a.vet_id = ? 
                                    ORDER BY p.pet_name
                                ");
                                $petsStmt->bind_param("i", $vetId);
                                $petsStmt->execute();
                                $pets = $petsStmt->get_result();
                                
                                while ($pet = $pets->fetch_assoc()) {
                                    echo '<option value="'.$pet['pet_id'].'">'.htmlspecialchars($pet['pet_name'].' ('.$pet['first_name'].' '.$pet['last_name'].')').'</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="recordDate" class="form-label">Date</label>
                            <input type="date" class="form-control" id="recordDate" name="record_date" value="<?php echo $today; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="diagnosis" class="form-label">Diagnosis</label>
                            <textarea class="form-control" id="diagnosis" name="diagnosis" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="treatment" class="form-label">Treatment</label>
                            <textarea class="form-control" id="treatment" name="treatment" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="medication" class="form-label">Medication</label>
                            <input type="text" class="form-control" id="medication" name="medication">
                        </div>
                        <div class="mb-3">
                            <label for="nextVisit" class="form-label">Next Visit (if needed)</label>
                            <input type="date" class="form-control" id="nextVisit" name="next_visit">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" form="quickRecordForm" class="btn btn-primary">Save Record</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // AI Assistant Chat
        document.getElementById('askAIButton').addEventListener('click', function() {
            const question = document.getElementById('aiQuestionInput').value.trim();
            if (!question) return;
            
            const chatContainer = document.getElementById('aiChatContainer');
            
            // Add user's question to chat
            chatContainer.innerHTML += `
                <div class="ai-message mb-2">
                    <div class="d-flex justify-content-end">
                        <div class="text-end" style="max-width: 80%;">
                            <div class="bg-primary text-white p-2 rounded">
                                <small class="opacity-75">You</small>
                                <p class="mb-0">${question}</p>
                            </div>
                        </div>
                        <div class="flex-shrink-0 ms-2">
                            <i class="fas fa-user text-muted"></i>
                        </div>
                    </div>
                </div>
            `;
            
            // Show typing indicator
            chatContainer.innerHTML += `
                <div class="ai-message mb-2" id="typingIndicator">
                    <div class="d-flex">
                        <div class="flex-shrink-0 me-2">
                            <i class="fas fa-robot text-primary"></i>
                        </div>
                        <div class="typing-indicator">
                            <span></span><span></span><span></span>
                        </div>
                    </div>
                </div>
            `;
            
            // Scroll to bottom
            chatContainer.scrollTop = chatContainer.scrollHeight;
            
            // Clear input
            document.getElementById('aiQuestionInput').value = '';
            
            // Simulate AI response (in a real app, this would be an API call)
            setTimeout(function() {
                const responses = [
                    `I understand you're asking about "${question}". While I can provide general information, please remember that I'm not a substitute for professional veterinary advice. Would you like me to look up some general information about this topic?`,
                    `That's an interesting question about "${question}". For specific medical advice, I recommend consulting with a veterinarian. I can provide general information if you'd like.`,
                    `I can help with general information about "${question}". For a proper diagnosis and treatment plan, please schedule an appointment with a veterinarian.`
                ];
                
                const randomResponse = responses[Math.floor(Math.random() * responses.length)];
                
                // Remove typing indicator
                const typingIndicator = document.getElementById('typingIndicator');
                if (typingIndicator) typingIndicator.remove();
                
                // Add AI response
                chatContainer.innerHTML += `
                    <div class="ai-message mb-2">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-2">
                                <i class="fas fa-robot text-primary"></i>
                            </div>
                            <div>
                                <div class="bg-white p-2 rounded">
                                    <small class="text-muted">AI Assistant</small>
                                    <p class="mb-0">${randomResponse}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                // Scroll to bottom again
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }, 1500);
        });
        
        // Allow pressing Enter to send message
        document.getElementById('aiQuestionInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('askAIButton').click();
            }
        });
        
        // Auto-refresh the page every 5 minutes to keep data fresh
        setTimeout(function() {
            window.location.reload();
        }, 300000); // 300000 ms = 5 minutes
        
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Handle quick record form submission
        function submitQuickRecord(event) {
            event.preventDefault();
            
            const form = event.target;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...';
            
            // Clear previous messages
            const messageDiv = document.getElementById('formMessage');
            if (messageDiv) {
                messageDiv.remove();
            }
            
            // Get form data
            const formData = new FormData(form);
            
            // Add vet_id from session
            formData.append('vet_id', '<?php echo $_SESSION['user_id']; ?>');
            
            // Submit via AJAX
            fetch('save-quick-record.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    const successMsg = document.createElement('div');
                    successMsg.id = 'formMessage';
                    successMsg.className = 'alert alert-success mt-3';
                    successMsg.innerHTML = '<i class="fas fa-check-circle me-2"></i> ' + data.message;
                    
                    // Insert after form
                    form.parentNode.insertBefore(successMsg, form.nextSibling);
                    
                    // Reset form
                    form.reset();
                    
                    // Close modal after 1.5 seconds
                    setTimeout(() => {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('quickRecordModal'));
                        modal.hide();
                        
                        // Reload the page to show updated data
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.message || 'Failed to save record');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                
                // Show error message
                const errorMsg = document.createElement('div');
                errorMsg.id = 'formMessage';
                errorMsg.className = 'alert alert-danger mt-3';
                errorMsg.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i> ' + (error.message || 'An error occurred while saving the record.');
                
                // Insert after form
                form.parentNode.insertBefore(errorMsg, form.nextSibling);
            })
            .finally(() => {
                // Reset button state
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
                
                // Scroll to message
                const messageDiv = document.getElementById('formMessage');
                if (messageDiv) {
                    messageDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
            
            return false;
        }
        
        // Reset form when modal is closed
        document.getElementById('quickRecordModal').addEventListener('hidden.bs.modal', function () {
            const form = document.getElementById('quickRecordForm');
            form.reset();
            
            // Remove any existing messages
            const messageDiv = document.getElementById('formMessage');
            if (messageDiv) {
                messageDiv.remove();
            }
        });
    </script>
</body>
</html>
