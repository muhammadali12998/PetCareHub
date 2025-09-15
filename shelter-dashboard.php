<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shelter Dashboard | PetCareHub</title>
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
                        <a class="nav-link" href="owner-dashboard.php">Owner Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="vet-dashboard.php">Vet Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            <i class="fas fa-home"></i> Welcome, Shelter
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

    <!-- Shelter Dashboard -->
    <div class="page-container page-active">
        <div class="container py-5">
            <h2 class="mb-4">Animal Shelter Dashboard</h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-paw"></i>
                        </div>
                        <h4>Resident Pets</h4>
                        <p>Manage shelter animals</p>
                        <button class="btn btn-sm btn-primary mt-2">View All</button>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <h4>Adoptions</h4>
                        <p>Manage adoption requests</p>
                        <button class="btn btn-sm btn-primary mt-2">View Requests</button>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <h4>Activities</h4>
                        <p>Schedule care activities</p>
                        <button class="btn btn-sm btn-primary mt-2">View Schedule</button>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <h4>Notifications</h4>
                        <p>Adoption inquiries</p>
                        <button class="btn btn-sm btn-primary mt-2">View All</button>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-md-8">
                    <div class="form-section">
                        <h4 class="mb-4">Animals for Adoption</h4>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="card-img-top" alt="Dog">
                                    <div class="card-body">
                                        <h5 class="card-title">Buddy</h5>
                                        <p class="card-text">2 years old • Mixed Breed</p>
                                        <p class="card-text">Friendly and energetic. Good with kids.</p>
                                        <button class="btn btn-sm btn-primary">View Details</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <img src="https://images.unsplash.com/photo-1533738363-b7f9aef128ce?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="card-img-top" alt="Cat">
                                    <div class="card-body">
                                        <h5 class="card-title">Mittens</h5>
                                        <p class="card-text">1 year old • Domestic Shorthair</p>
                                        <p class="card-text">Playful and affectionate. Loves attention.</p>
                                        <button class="btn btn-sm btn-primary">View Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-section">
                        <h4 class="mb-4">Shelter Info</h4>
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <i class="fas fa-home fa-2x text-primary"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Happy Tails Shelter</h6>
                                <small class="text-muted">Since 2010</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <p class="mb-1"><strong>Address:</strong> 123 Pet Street, City</p>
                            <p class="mb-1"><strong>Phone:</strong> (555) 123-4567</p>
                            <p class="mb-0"><strong>Email:</strong> info@happytails.org</p>
                        </div>
                        <div class="mb-3">
                            <p class="mb-1"><strong>Current Residents:</strong> 24 animals</p>
                            <p class="mb-0"><strong>Adoptions this month:</strong> 7</p>
                        </div>
                        <button class="btn btn-sm btn-outline-primary">Edit Profile</button>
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
