<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user's pets from database
$userId = $_SESSION['user_id'];
$query = "SELECT * FROM pets WHERE owner_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$pets = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Pets - PetCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .pet-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 20px;
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .pet-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        }
        .pet-img-container {
            height: 200px;
            overflow: hidden;
            background-color: #f8f9fa;
        }
        .pet-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .pet-type-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #6c757d;
        }
        .no-pets {
            text-align: center;
            padding: 50px 20px;
            background-color: #f8f9fa;
            border-radius: 10px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-paw me-2"></i>My Pets</h2>
            <button class="btn btn-primary" onclick="location.href='owner-dashboard.html#add-pet-section'">
                <i class="fas fa-plus me-2"></i>Add New Pet
            </button>
        </div>

        <?php if (count($pets) > 0): ?>
            <div class="row">
                <?php foreach ($pets as $pet): ?>
                    <div class="col-md-4">
                        <div class="card pet-card">
                            <div class="pet-img-container">
                                <?php if (!empty($pet['photo'])): ?>
                                    <img src="<?php echo htmlspecialchars($pet['photo']); ?>" class="pet-img" alt="<?php echo htmlspecialchars($pet['pet_name']); ?>">
                                <?php else: ?>
                                    <div class="d-flex justify-content-center align-items-center h-100">
                                        <i class="fas fa-paw fa-5x text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h4 class="card-title mb-1"><?php echo htmlspecialchars($pet['pet_name']); ?></h4>
                                        <p class="text-muted mb-2">
                                            <?php 
                                            $typeIcon = match($pet['animal_type']) {
                                                'dog' => 'dog',
                                                'cat' => 'cat',
                                                'bird' => 'dove',
                                                default => 'paw'
                                            };
                                            ?>
                                            <i class="fas fa-<?php echo $typeIcon; ?> me-2"></i>
                                            <?php echo ucfirst(htmlspecialchars($pet['animal_type'])); ?>
                                            <?php if (!empty($pet['breed'])): ?>
                                                • <?php echo htmlspecialchars($pet['breed']); ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <span class="badge bg-info">
                                        <?php echo !empty($pet['age']) ? $pet['age'] . ' yrs' : 'Age not specified'; ?>
                                    </span>
                                </div>
                                
                                <?php if (!empty($pet['health_info'])): ?>
                                    <div class="mt-3">
                                        <h6 class="text-muted mb-1">Health Notes:</h6>
                                        <p class="card-text"><?php echo nl2br(htmlspecialchars($pet['health_info'])); ?></p>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="mt-3 d-flex justify-content-between">
                                    <button class="btn btn-sm btn-outline-primary" onclick="editPet(<?php echo $pet['pet_id']; ?>)">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deletePet(<?php echo $pet['pet_id']; ?>, '<?php echo htmlspecialchars($pet['pet_name']); ?>')">
                                        <i class="fas fa-trash-alt me-1"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-pets">
                <i class="fas fa-paw fa-4x text-muted mb-3"></i>
                <h4>No Pets Added Yet</h4>
                <p class="text-muted">You haven't added any pets to your profile yet.</p>
                <button class="btn btn-primary mt-2" onclick="location.href='owner-dashboard.html#add-pet-section'">
                    <i class="fas fa-plus me-2"></i>Add Your First Pet
                </button>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editPet(petId) {
            // Redirect to edit page or show edit modal
            alert('Edit pet with ID: ' + petId);
            // window.location.href = 'edit-pet.php?id=' + petId;
        }

        function deletePet(petId, petName) {
            if (confirm('Are you sure you want to delete ' + petName + '? This action cannot be undone.')) {
                // AJAX call to delete the pet
                fetch('delete-pet.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'pet_id=' + petId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert(petName + ' has been deleted.');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the pet.');
                });
            }
        }
    </script>
</body>
</html>
