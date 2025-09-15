<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Include database configuration and connection
require_once 'config.php';

// Use the existing connection from config.php
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection failed");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Owner Dashboard | PetCareHub</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    <!-- GSAP Animation Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/TextPlugin.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/ScrollToPlugin.min.js"></script>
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
                        <a class="nav-link" href="vet-dashboard.php">Vet Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="shelter-dashboard.php">Shelter Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            <i class="fas fa-user-circle"></i> Welcome, Pet Owner
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-danger btn-sm" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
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

    <!-- Pet Owner Dashboard -->
    <div class="page-container page-active">
        <div class="container py-5">
            <h2 class="mb-4">Pet Owner Dashboard</h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-paw"></i>
                        </div>
                        <h4>My Pets</h4>
                        <p>Manage your pets' profiles</p>
                        <a href="pet-profiles.php" class="btn btn-sm btn-primary mt-2">View All</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <h4>Health Records</h4>
                        <p>View medical history</p>
                        <a href="health-records.php" class="btn btn-sm btn-primary mt-2">View Records</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h4>Appointments</h4>
                        <p>Schedule with vets</p>
                        <a href="appointments.php" class="btn btn-sm btn-primary mt-2">Manage</a>
                        <!-- <button class="btn btn-sm btn-primary mt-2" onclick="showPage('appointments')">Manage</button> -->
                    </div>
                </div>
                <!-- <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <h4>Reminders</h4>
                        <p>Upcoming tasks</p>
                        <a href="reminders.php" class="btn btn-sm btn-primary mt-2">View All</a>
                    </div>
                </div> -->
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h4>Pet Products</h4>
                        <p>Browse food, toys & more</p>
                        <button class="btn btn-sm btn-primary mt-2" onclick="window.location.href='index.html#products'">Shop Now</button>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-file-upload"></i>
                        </div>
                        <h4>Documents</h4>
                        <p>Upload certificates & reports</p>
                        <button class="btn btn-sm btn-primary mt-2" onclick="showPage('documents')">Manage Files</button>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-play-circle"></i>
                        </div>
                        <h4>Care Tips</h4>
                        <p>Videos & guides</p>
                        <button class="btn btn-sm btn-primary mt-2" onclick="window.location.href='index.html#care-tips'">Learn More</button>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h4>Find Vets</h4>
                        <p>Search nearby veterinarians</p>
                        <a href="find-vets.php" class="btn btn-sm btn-primary mt-2">Search</a>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-md-8">
                    <div class="form-section">
                        <h4 class="mb-4">Add New Pet</h4>
                        <form id="addPetForm" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="petName" class="form-label">Pet Name</label>
                                    <input type="text" class="form-control" id="petName" name="petName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="petBreed" class="form-label">Breed</label>
                                    <input type="text" class="form-control" id="petBreed" name="petBreed" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="petAge" class="form-label">Age</label>
                                    <input type="number" class="form-control" id="petAge" name="petAge" required min="0" max="50">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="petType" class="form-label">Animal Type</label>
                                    <select class="form-select" id="petType" name="petType" required>
                                        <option selected>Select type</option>
                                        <option value="dog">Dog</option>
                                        <option value="cat">Cat</option>
                                        <option value="bird">Bird</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="petHealth" class="form-label">Health Information</label>
                                <textarea class="form-control" id="petHealth" name="petHealth" rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="petPhoto" class="form-label">Upload Photo</label>
                                <input class="form-control" type="file" id="petPhoto" name="petPhoto" accept="image/*">
                            </div>
                            <div id="formMessage" class="mt-3"></div>
                            <button type="submit" class="btn btn-primary mt-3">Add Pet</button>
                        </form>
                    </div>
                </div>
                <?php
                // Include reminders functions
                require_once 'includes/reminders_functions.php';
                
                // Get upcoming reminders for the current user
                if (isset($conn) && $conn instanceof mysqli) {
                    $reminders = getUpcomingReminders($conn, $_SESSION['user_id'], 5);
                } else {
                    $reminders = [];
                    error_log("Database connection failed in owner-dashboard.php");
                }
                ?>
                <div class="col-md-4">
                    <div class="form-section">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0">Upcoming Reminders</h4>
                            <a href="appointments.php" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <?php if (empty($reminders)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No upcoming reminders</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($reminders as $reminder): ?>
                                <?php echo renderReminderItem($reminder); ?>
                            <?php endforeach; ?>
                            <div class="text-center mt-3">
                                <a href="appointments.php?new=1" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus me-1"></i> Schedule New
                                </a>
                            </div>
                        <?php endif; ?>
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
        // Handle form submission
        document.getElementById('addPetForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const formMessage = document.getElementById('formMessage');
            
            // Disable submit button and show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
            formMessage.innerHTML = '';
            formMessage.className = 'mt-3';
            
            // Submit form data via AJAX
            fetch('add_pet.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    formMessage.className = 'alert alert-success mt-3';
                    formMessage.textContent = data.message;
                    this.reset();
                } else {
                    throw new Error(data.message || 'Failed to add pet');
                }
            })
            .catch(error => {
                formMessage.className = 'alert alert-danger mt-3';
                formMessage.textContent = 'Error: ' + error.message;
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Add Pet';
                
                // Scroll to form message
                formMessage.scrollIntoView({ behavior: 'smooth' });
            });
        });
        
        // Initialize theme on page load for dashboard
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            
            const themeToggle = document.getElementById('themeToggle');
            if (themeToggle && savedTheme === 'dark') {
                themeToggle.classList.add('dark');
            }
        });
        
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
