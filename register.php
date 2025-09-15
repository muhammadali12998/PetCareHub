<?php
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
require_once 'config.php';

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_type = $_POST['user_type'];
    
    if ($user_type == 'owner') {
        $first_name = trim($_POST['first_name']);
        $last_name = trim($_POST['last_name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $phone = trim($_POST['phone']);
        
        // Validate input
        if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
            $error_message = "All fields are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Invalid email format.";
        } else {
            // Check if email already exists
            $check_email = $conn->prepare("SELECT id FROM pet_owners WHERE email = ?");
            $check_email->bind_param("s", $email);
            $check_email->execute();
            $result = $check_email->get_result();
            
            if ($result->num_rows > 0) {
                $error_message = "Email already exists. Please use a different email.";
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert into database
                $stmt = $conn->prepare("INSERT INTO pet_owners (first_name, last_name, email, password, phone) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $first_name, $last_name, $email, $hashed_password, $phone);
                
                if ($stmt->execute()) {
                    $_SESSION['user_id'] = $conn->insert_id;
                    $_SESSION['user_type'] = 'owner';
                    $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                    $_SESSION['registration_success'] = "Registration successful! Please login with your credentials.";
                    header("Location: login.php");
                    exit();
                } else {
                    $error_message = "Registration failed. Please try again.";
                }
            }
        }
    } elseif ($user_type == 'vet') {
        $first_name = trim($_POST['first_name']);
        $last_name = trim($_POST['last_name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $specialization = trim($_POST['specialization']);
        
        // Validate input
        if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
            $error_message = "All fields are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Invalid email format.";
        } else {
            // Check if email already exists
            $check_email = $conn->prepare("SELECT id FROM veterinarians WHERE email = ?");
            $check_email->bind_param("s", $email);
            $check_email->execute();
            $result = $check_email->get_result();
            
            if ($result->num_rows > 0) {
                $error_message = "Email already exists. Please use a different email.";
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert into database
                $stmt = $conn->prepare("INSERT INTO veterinarians (first_name, last_name, email, password, specialization) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $first_name, $last_name, $email, $hashed_password, $specialization);
                
                if ($stmt->execute()) {
                    $_SESSION['user_id'] = $conn->insert_id;
                    $_SESSION['user_type'] = 'vet';
                    $_SESSION['user_name'] = 'Dr. ' . $first_name . ' ' . $last_name;
                    $_SESSION['registration_success'] = "Registration successful! Please login with your credentials.";
                    header("Location: login.php");
                    exit();
                } else {
                    $error_message = "Registration failed. Please try again.";
                }
            }
        }
    } elseif ($user_type == 'shelter') {
        $shelter_name = trim($_POST['shelter_name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $address = trim($_POST['address']);
        
        // Validate input
        if (empty($shelter_name) || empty($email) || empty($password)) {
            $error_message = "All fields are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Invalid email format.";
        } else {
            // Check if email already exists
            $check_email = $conn->prepare("SELECT id FROM shelters WHERE email = ?");
            $check_email->bind_param("s", $email);
            $check_email->execute();
            $result = $check_email->get_result();
            
            if ($result->num_rows > 0) {
                $error_message = "Email already exists. Please use a different email.";
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert into database
                $stmt = $conn->prepare("INSERT INTO shelters (shelter_name, email, password, address) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $shelter_name, $email, $hashed_password, $address);
                
                if ($stmt->execute()) {
                    $_SESSION['user_id'] = $conn->insert_id;
                    $_SESSION['user_type'] = 'shelter';
                    $_SESSION['user_name'] = $shelter_name;
                    $_SESSION['registration_success'] = "Registration successful! Please login with your credentials.";
                    header("Location: login.php");
                    exit();
                } else {
                    $error_message = "Registration failed. Please try again.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | PetCareHub</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Navigation -->
    <!-- <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">PetCareHub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#products">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#care-tips">Care Tips</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="register.php">Register</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                </ul>
                <button class="theme-toggle" id="themeToggle" onclick="toggleTheme()">
                    <i class="fas fa-sun"></i>
                    <i class="fas fa-moon"></i>
                </button>
            </div>
        </div>
    </nav> -->
    <?php include 'navbar.php'; ?>

    <!-- Registration Page -->
    <div class="page-container page-active">
        <div class="container py-5 mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="form-section">
                        <h2 class="text-center mb-4">Create Your Account</h2>
                        
                        <?php if ($error_message): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo htmlspecialchars($error_message); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success_message): ?>
                            <div class="alert alert-success" role="alert">
                                <?php echo htmlspecialchars($success_message); ?>
                            </div>
                        <?php endif; ?>
                        
                        <ul class="nav nav-pills mb-4 justify-content-center" id="registerTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="owner-tab" data-bs-toggle="pill" data-bs-target="#owner" type="button" role="tab">Pet Owner</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="vet-tab" data-bs-toggle="pill" data-bs-target="#vet" type="button" role="tab">Veterinarian</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="shelter-tab" data-bs-toggle="pill" data-bs-target="#shelter" type="button" role="tab">Animal Shelter</button>
                            </li>
                        </ul>
                        
                        <div class="tab-content" id="registerTabsContent">
                            <!-- Pet Owner Registration -->
                            <div class="tab-pane fade show active" id="owner" role="tabpanel">
                                <form method="POST" action="register.php">
                                    <input type="hidden" name="user_type" value="owner">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="ownerFirstName" class="form-label">First Name *</label>
                                            <input type="text" class="form-control" id="ownerFirstName" name="first_name" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="ownerLastName" class="form-label">Last Name *</label>
                                            <input type="text" class="form-control" id="ownerLastName" name="last_name" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="ownerEmail" class="form-label">Email address *</label>
                                        <input type="email" class="form-control" id="ownerEmail" name="email" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="ownerPassword" class="form-label">Password *</label>
                                        <input type="password" class="form-control" id="ownerPassword" name="password" required minlength="6">
                                    </div>
                                    <div class="mb-3">
                                        <label for="ownerPhone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="ownerPhone" name="phone">
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">Register as Pet Owner</button>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Veterinarian Registration -->
                            <div class="tab-pane fade" id="vet" role="tabpanel">
                                <form method="POST" action="register.php">
                                    <input type="hidden" name="user_type" value="vet">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="vetFirstName" class="form-label">First Name *</label>
                                            <input type="text" class="form-control" id="vetFirstName" name="first_name" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="vetLastName" class="form-label">Last Name *</label>
                                            <input type="text" class="form-control" id="vetLastName" name="last_name" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="vetEmail" class="form-label">Email address *</label>
                                        <input type="email" class="form-control" id="vetEmail" name="email" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="vetPassword" class="form-label">Password *</label>
                                        <input type="password" class="form-control" id="vetPassword" name="password" required minlength="6">
                                    </div>
                                    <div class="mb-3">
                                        <label for="vetSpecialization" class="form-label">Specialization</label>
                                        <input type="text" class="form-control" id="vetSpecialization" name="specialization" placeholder="e.g., Small Animals, Surgery, etc.">
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">Register as Veterinarian</button>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Shelter Registration -->
                            <div class="tab-pane fade" id="shelter" role="tabpanel">
                                <form method="POST" action="register.php">
                                    <input type="hidden" name="user_type" value="shelter">
                                    <div class="mb-3">
                                        <label for="shelterName" class="form-label">Shelter Name *</label>
                                        <input type="text" class="form-control" id="shelterName" name="shelter_name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="shelterEmail" class="form-label">Email address *</label>
                                        <input type="email" class="form-control" id="shelterEmail" name="email" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="shelterPassword" class="form-label">Password *</label>
                                        <input type="password" class="form-control" id="shelterPassword" name="password" required minlength="6">
                                    </div>
                                    <div class="mb-3">
                                        <label for="shelterAddress" class="form-label">Address</label>
                                        <textarea class="form-control" id="shelterAddress" name="address" rows="2" placeholder="Enter shelter address"></textarea>
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">Register as Shelter</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <p>Already have an account? <a href="login.php">Login here</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="script.js"></script>
    <script>
        // Initialize theme for register page
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            
            const themeToggle = document.getElementById('themeToggle');
            if (themeToggle && savedTheme === 'dark') {
                themeToggle.classList.add('dark');
            }
        });
        
        // Smooth navigation functionality removed

        // Theme Toggle Function
        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            const themeToggle = document.getElementById('themeToggle');
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            
            if (newTheme === 'dark') {
                themeToggle.classList.add('dark');
            } else {
                themeToggle.classList.remove('dark');
            }
        }
    </script>
</body>
</html>
