<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is a vet
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'vet') {
    header('Location: login.php');
    exit();
}

$vetId = $_SESSION['user_id'];
$message = '';

// Fetch vet's current profile data
$vetStmt = $conn->prepare("SELECT * FROM veterinarians WHERE id = ?");
$vetStmt->bind_param("i", $vetId);
$vetStmt->execute();
$vet = $vetStmt->get_result()->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $specialization = trim($_POST['specialization']);
    $experience = (int)$_POST['experience'];
    $bio = trim($_POST['bio']);
    $clinic_name = trim($_POST['clinic_name']);
    $clinic_address = trim($_POST['clinic_address']);
    $phone = trim($_POST['phone']);
    
    // Handle file upload
    $profile_image = $vet['profile_image'] ?? ''; // Keep existing image if not updated
    
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        $file_extension = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
        
        if (in_array($file_extension, $allowed_extensions)) {
            // Delete old image if exists
            if (!empty($profile_image) && file_exists($upload_dir . $profile_image)) {
                unlink($upload_dir . $profile_image);
            }
            
            // Generate unique filename
            $profile_image = 'vet_' . $vetId . '_' . time() . '.' . $file_extension;
            $target_file = $upload_dir . $profile_image;
            
            // Move uploaded file
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file)) {
                // File uploaded successfully
            } else {
                $message = '<div class="alert alert-danger">Error uploading image.</div>';
                $profile_image = $vet['profile_image'] ?? ''; // Revert to old image
            }
        } else {
            $message = '<div class="alert alert-danger">Invalid file type. Only JPG, JPEG, PNG & GIF are allowed.</div>';
            $profile_image = $vet['profile_image'] ?? ''; // Revert to old image
        }
    }
    
    // Update vet profile
    $updateStmt = $conn->prepare("UPDATE veterinarians SET 
        specialization = ?, 
        experience = ?, 
        bio = ?, 
        clinic_name = ?, 
        clinic_address = ?, 
        phone = ?,
        profile_image = ?
        WHERE id = ?");
    
    $updateStmt->bind_param("sisssssi", 
        $specialization, 
        $experience, 
        $bio, 
        $clinic_name, 
        $clinic_address, 
        $phone, 
        $profile_image,
        $vetId
    );
    
    if ($updateStmt->execute()) {
        // Refresh vet data to show updated image
        $vetStmt->execute();
        $vet = $vetStmt->get_result()->fetch_assoc();
        $message = '<div class="alert alert-success">Profile updated successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error updating profile: ' . $conn->error . '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Veterinarian | PetCareHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <img src="<?php echo !empty($vet['profile_image']) ? 'uploads/' . $vet['profile_image'] : 'https://via.placeholder.com/150'; ?>" 
                             alt="Profile Image" class="rounded-circle img-fluid" style="width: 150px;">
                        <h5 class="my-3"><?php echo htmlspecialchars($vet['first_name'] . ' ' . $vet['last_name']); ?></h5>
                        <p class="text-muted mb-1"><?php echo htmlspecialchars($vet['specialization'] ?? 'Veterinarian'); ?></p>
                        <p class="text-muted mb-4"><?php echo $vet['experience'] ?? '0'; ?> years of experience</p>
                        <div class="d-flex justify-content-center mb-2">
                            <a href="vet-dashboard.php" class="btn btn-outline-primary me-2">Back to Dashboard</a>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Clinic Information</h5>
                        <hr>
                        <div class="mb-3">
                            <h6 class="mb-1">Clinic Name</h6>
                            <p class="text-muted"><?php echo htmlspecialchars($vet['clinic_name'] ?? 'Not specified'); ?></p>
                        </div>
                        <div class="mb-3">
                            <h6 class="mb-1">Address</h6>
                            <p class="text-muted"><?php echo nl2br(htmlspecialchars($vet['clinic_address'] ?? 'Not specified')); ?></p>
                        </div>
                        <div class="mb-3">
                            <h6 class="mb-1">Phone</h6>
                            <p class="text-muted"><?php echo htmlspecialchars($vet['phone'] ?? 'Not specified'); ?></p>
                        </div>
                        <div class="mb-3">
                            <h6 class="mb-1">Email</h6>
                            <p class="text-muted"><?php echo htmlspecialchars($vet['email']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Edit Profile</h5>
                        <hr>
                        <?php echo $message; ?>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Specialization</label>
                                    <input type="text" class="form-control" name="specialization" 
                                           value="<?php echo htmlspecialchars($vet['specialization'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Years of Experience</label>
                                    <input type="number" class="form-control" name="experience" min="0" 
                                           value="<?php echo htmlspecialchars($vet['experience'] ?? '0'); ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Bio</label>
                                <textarea class="form-control" name="bio" rows="3"><?php echo htmlspecialchars($vet['bio'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Clinic Name</label>
                                <input type="text" class="form-control" name="clinic_name" 
                                       value="<?php echo htmlspecialchars($vet['clinic_name'] ?? ''); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Clinic Address</label>
                                <textarea class="form-control" name="clinic_address" rows="2"><?php echo htmlspecialchars($vet['clinic_address'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="tel" class="form-control" name="phone" 
                                       value="<?php echo htmlspecialchars($vet['phone'] ?? ''); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Profile Image</label>
                                <input type="file" class="form-control" name="profile_image" accept="image/*">
                                <?php if (!empty($vet['profile_image'])): ?>
                                    <div class="mt-2">
                                        <small>Current image: <?php echo htmlspecialchars($vet['profile_image']); ?></small>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Availability</h5>
                        <hr>
                        <p>Coming soon: Manage your weekly availability and time off.</p>
                        <button class="btn btn-outline-primary" disabled>Set Availability</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
