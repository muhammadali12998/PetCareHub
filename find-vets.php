<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'config.php';

// Fetch all vets from the database
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$query = "SELECT * FROM veterinarians WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (first_name LIKE ? OR last_name LIKE ? OR specialization LIKE ?)";
    $searchTerm = "%$search%";
    $params = array_fill(0, 3, $searchTerm);
}

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$vets = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Veterinarians - PetCareHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            padding-top: 80px;
            background-color: #f8f9fa;
        }
        .search-container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .vet-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        .vet-card:hover {
            transform: translateY(-5px);
        }
        .vet-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #0d6efd;
        }
        .specialization-badge {
            background-color: #e9f0ff;
            color: #0d6efd;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-right: 5px;
            margin-bottom: 5px;
            display: inline-block;
        }
        .action-buttons .btn {
            margin-right: 5px;
            margin-bottom: 5px;
        }
        .no-vets {
            text-align: center;
            padding: 50px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container">
        <h2 class="mb-4">Find Veterinarians</h2>
        
        <!-- Search Bar -->
        <div class="search-container mb-4">
            <form action="" method="GET" class="row g-3">
                <div class="col-md-10">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" name="search" placeholder="Search by name, specialization, or clinic..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </form>
        </div>

        <?php if (empty($vets)): ?>
            <div class="no-vets">
                <i class="fas fa-search fa-3x mb-3 text-muted"></i>
                <h4>No veterinarians found</h4>
                <p class="text-muted">Try adjusting your search or check back later.</p>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($vets as $vet): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="vet-card p-4">
                            <div class="row">
                                <div class="col-4 text-center">
                                    <img src="<?php echo !empty($vet['profile_image']) ? 'uploads/' . htmlspecialchars($vet['profile_image']) : 'https://via.placeholder.com/80'; ?>" 
                                         alt="Veterinarian" class="vet-avatar mb-3">
                                </div>
                                <div class="col-8">
                                    <h5 class="mb-1">Dr. <?php echo htmlspecialchars($vet['first_name'] . ' ' . $vet['last_name']); ?></h5>
                                    <p class="text-muted mb-2">Veterinarian</p>
                                    <?php if (!empty($vet['specialization'])): ?>
                                        <div class="mb-2">
                                            <?php 
                                            $specializations = explode(',', $vet['specialization']);
                                            foreach ($specializations as $spec): 
                                                $spec = trim($spec);
                                                if (!empty($spec)):
                                            ?>
                                                <span class="specialization-badge"><?php echo htmlspecialchars($spec); ?></span>
                                            <?php 
                                                endif;
                                            endforeach; 
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="action-buttons mt-3">
                                        <a href="#" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#vetModal<?php echo $vet['id']; ?>">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="appointments.php?vet_id=<?php echo $vet['id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-calendar-plus"></i> Book
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Vet Details Modal -->
                        <div class="modal fade" id="vetModal<?php echo $vet['id']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Veterinarian Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="text-center mb-4">
                                            <img src="<?php echo !empty($vet['profile_image']) ? 'uploads/' . htmlspecialchars($vet['profile_image']) : 'https://via.placeholder.com/120'; ?>" 
                                                 alt="Veterinarian" class="img-fluid rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                                            <h4>Dr. <?php echo htmlspecialchars($vet['first_name'] . ' ' . $vet['last_name']); ?></h4>
                                            <p class="text-muted">Veterinarian</p>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <h6><i class="fas fa-graduation-cap me-2"></i>Specializations</h6>
                                            <div class="d-flex flex-wrap">
                                                <?php if (!empty($vet['specialization'])): ?>
                                                    <?php 
                                                    $specializations = explode(',', $vet['specialization']);
                                                    foreach ($specializations as $spec): 
                                                        $spec = trim($spec);
                                                        if (!empty($spec)):
                                                    ?>
                                                        <span class="specialization-badge"><?php echo htmlspecialchars($spec); ?></span>
                                                    <?php 
                                                        endif;
                                                    endforeach; 
                                                    ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Not specified</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <?php if (!empty($vet['bio'])): ?>
                                            <div class="mb-3">
                                                <h6><i class="fas fa-info-circle me-2"></i>About</h6>
                                                <p><?php echo nl2br(htmlspecialchars($vet['bio'])); ?></p>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($vet['education'])): ?>
                                            <div class="mb-3">
                                                <h6><i class="fas fa-university me-2"></i>Education</h6>
                                                <p><?php echo nl2br(htmlspecialchars($vet['education'])); ?></p>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($vet['experience'])): ?>
                                            <div class="mb-3">
                                                <h6><i class="fas fa-briefcase me-2"></i>Experience</h6>
                                                <p><?php echo nl2br(htmlspecialchars($vet['experience'])); ?></p>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($vet['contact_number']) || !empty($vet['email'])): ?>
                                            <div class="mb-3">
                                                <h6><i class="fas fa-address-book me-2"></i>Contact</h6>
                                                <?php if (!empty($vet['phone'])): ?>
                                                    <p class="mb-1"><i class="fas fa-phone me-2"></i> <?php echo htmlspecialchars($vet['phone']); ?></p>
                                                <?php endif; ?>
                                                <?php if (!empty($vet['email'])): ?>
                                                    <p class="mb-1"><i class="fas fa-envelope me-2"></i> <?php echo htmlspecialchars($vet['email']); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <a href="appointments.php?vet_id=<?php echo $vet['id']; ?>" class="btn btn-primary">
                                            <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Add any custom JavaScript here if needed
    </script>
</body>
</html>
