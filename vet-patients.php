<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is a vet
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'vet') {
    header('Location: login.php');
    exit();
}

$vetId = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Patients | PetCareHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-xxl-10">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0"><i class="fas fa-paw me-2 text-primary"></i>My Patients</h5>
                    <a href="vet-dashboard-simple.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                    </a>
                </div>
                <div class="card-body p-0">
                    <?php
                    // Query to get all unique patients who have had appointments with this vet
                    $patientsQuery = "
                        SELECT DISTINCT 
                            p.pet_id,
                            p.pet_name,
                            p.animal_type,
                            p.breed,
                            p.age,
                            po.first_name as owner_first_name,
                            po.last_name as owner_last_name,
                            po.email as owner_email,
                            po.phone as owner_phone,
                            MAX(a.appointment_date) as last_visit
                        FROM pets p
                        JOIN pet_owners po ON p.owner_id = po.id
                        JOIN appointments a ON p.pet_id = a.pet_id
                        WHERE a.vet_id = ?
                        GROUP BY p.pet_id
                        ORDER BY p.pet_name ASC
                    ";

                    $stmt = $conn->prepare($patientsQuery) or die($conn->error);
                    $stmt->bind_param("i", $vetId);
                    
                    if ($stmt->execute()) {
                        $patients = $stmt->get_result();
                        
                        if ($patients->num_rows > 0) {
                            echo '<div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-4">Pet Name</th>
                                                <th>Type/Breed</th>
                                                <th>Age</th>
                                                <th>Owner</th>
                                                <th>Contact</th>
                                                <th>Last Visit</th>
                                                <th class="text-end pe-4">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="border-top-0">';
                            
                            while ($patient = $patients->fetch_assoc()) {
                                // Get pet's age
                                $age = !empty($patient['age']) ? $patient['age'] . ' years' : 'N/A';
                                
                                // Format last visit date
                                $lastVisit = !empty($patient['last_visit']) ? date('M j, Y', strtotime($patient['last_visit'])) : 'N/A';
                                
                                echo '<tr>
                                        <td>'.htmlspecialchars($patient['pet_name']).'</td>
                                        <td>'.ucfirst(htmlspecialchars($patient['animal_type'])).'<br><small class="text-muted">'.htmlspecialchars($patient['breed'] ?: 'Mixed').'</small></td>
                                        <td>'.($age ?: 'N/A').'</td>
                                        <td>'.htmlspecialchars($patient['owner_first_name'].' '.$patient['owner_last_name']).'</td>
                                        <td>
                                            <a href="mailto:'.htmlspecialchars($patient['owner_email']).'" class="d-block"><i class="fas fa-envelope me-1"></i> Email</a>
                                            <a href="tel:'.htmlspecialchars($patient['owner_phone']).'" class="d-block"><i class="fas fa-phone me-1"></i> '.htmlspecialchars($patient['owner_phone'] ?: 'N/A').'</a>
                                        </td>
                                        <td>'.$lastVisit.'</td>
                                        <td>
                                            <a href="pet-details.php?id='.$patient['pet_id'].'" class="btn btn-sm btn-outline-primary mb-1" title="View Details"><i class="fas fa-eye"></i></a>
                                            <a href="add-medical-record.php?pet_id='.$patient['pet_id'].'" class="btn btn-sm btn-outline-success mb-1" title="Add Record"><i class="fas fa-plus"></i></a>
                                            <a href="pet-medical-history.php?pet_id='.$patient['pet_id'].'" class="btn btn-sm btn-outline-info mb-1" title="View History"><i class="fas fa-history"></i></a>
                                        </td>
                                      </tr>';
                            }
                            
                            echo '          </tbody>
                                      </table>
                                    </div>';
                        } else {
                            echo '<div class="text-center py-4">
                                    <i class="fas fa-paw fa-3x text-muted mb-3"></i>
                                    <h5>No Patients Found</h5>
                                    <p class="text-muted">You don\'t have any patients yet.</p>
                                  </div>';
                        }
                    } else {
                        echo '<div class="alert alert-danger">Error loading patients: '.$conn->error.'</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
