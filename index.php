<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetCareHub | All-in-One Pet Care Solution</title>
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
    <!-- Preloader -->
    <div id="preloader">
        <div class="loader-container">
            <div class="loader-paw"></div>
            <div class="loader-paw"></div>
            <div class="loader-paw"></div>
        </div>
        <div class="loader-text">Loading PetCareHub</div>
    </div>

    <!-- Navigation -->
    <!-- <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#" onclick="showPage('home')">PetCareHub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showPage('home')">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showPage('products')">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showPage('care-tips')">Care Tips</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showPage('about')">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showPage('contact')">Contact</a>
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

    <!-- Home Page -->
    <div id="home" class="page-container page-active">
        <section class="hero-section">
            <div class="hero-shape shape-1"></div>
            <div class="hero-shape shape-2"></div>
            
            <div class="container">
                <div class="row align-items-center py-4">
                    <div class="col-lg-6">
                        <h1 class="hero-title fade-in">All-in-One Pet Care Solution</h1>
                        <p class="hero-subtitle fade-in">Manage your pets' health, connect with veterinarians, find adoption services, and get reminders for all your pet care needs in one place.</p>
                        <div class="d-flex flex-wrap gap-3 fade-in">
                            <a href="register.php" class="btn btn-primary">Get Started</a>
                            <a href="login.php" class="btn btn-outline-primary">Login</a>
                        </div>
                    </div>
                    <div class="col-lg-6 fade-in d-flex align-items-center">
                        <img src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=90" alt="Happy pets" class="img-fluid rounded-3 shadow" style="max-height: 650px; width: 100%; object-fit: contain; object-position: center;">
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5 bg-light">
            <div class="container py-5">
                <h2 class="text-center mb-5">Why Choose PetCareHub?</h2>
                <div class="row g-4">
                    <div class="col-md-4 fade-in">
                        <div class="dashboard-card">
                            <div class="card-icon">
                                <i class="fas fa-paw"></i>
                            </div>
                            <h3>For Pet Owners</h3>
                            <p>Manage your pets' profiles, health records, appointments, and get reminders for all care needs.</p>
                        </div>
                    </div>
                    <div class="col-md-4 fade-in">
                        <div class="dashboard-card">
                            <div class="card-icon">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <h3>For Veterinarians</h3>
                            <p>Manage appointments, access patient history, and provide treatment recommendations.</p>
                        </div>
                    </div>
                    <div class="col-md-4 fade-in">
                        <div class="dashboard-card">
                            <div class="card-icon">
                                <i class="fas fa-home"></i>
                            </div>
                            <h3>For Animal Shelters</h3>
                            <p>List pets for adoption, manage care records, and connect with potential adopters.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-5">
            <div class="container py-5">
                <div class="row align-items-center mb-5">
                    <div class="col-lg-6 fade-in">
                        <h2 class="mb-4">Comprehensive Pet Care Management</h2>
                        <p class="lead mb-4">Everything you need to keep your furry friends healthy and happy in one convenient platform.</p>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3" style="width: 50px; height: 50px; font-size: 20px;">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">Smart Scheduling</h5>
                                        <small class="text-muted">Automated reminders</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3" style="width: 50px; height: 50px; font-size: 20px;">
                                        <i class="fas fa-file-medical"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">Health Records</h5>
                                        <small class="text-muted">Digital medical history</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3" style="width: 50px; height: 50px; font-size: 20px;">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">Pet Products</h5>
                                        <small class="text-muted">Quality supplies</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3" style="width: 50px; height: 50px; font-size: 20px;">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">Care Tips</h5>
                                        <small class="text-muted">Expert guidance</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 fade-in">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1601758228041-f3b2795255f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                                 alt="Pet Care" class="img-fluid rounded-3 shadow-lg">
                            <div class="position-absolute top-0 start-0 w-100 h-100  opacity-10 rounded-3"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="py-5 bg-primary text-white">
            <div class="container py-4">
                <div class="row text-center g-4">
                    <div class="col-md-3 fade-in">
                        <div class="mb-3">
                            <i class="fas fa-users fa-3x mb-3 opacity-75"></i>
                            <h3 class="display-4 fw-bold mb-0">10K+</h3>
                            <p class="mb-0">Happy Pet Owners</p>
                        </div>
                    </div>
                    <div class="col-md-3 fade-in">
                        <div class="mb-3">
                            <i class="fas fa-paw fa-3x mb-3 opacity-75"></i>
                            <h3 class="display-4 fw-bold mb-0">25K+</h3>
                            <p class="mb-0">Pets Registered</p>
                        </div>
                    </div>
                    <div class="col-md-3 fade-in">
                        <div class="mb-3">
                            <i class="fas fa-stethoscope fa-3x mb-3 opacity-75"></i>
                            <h3 class="display-4 fw-bold mb-0">500+</h3>
                            <p class="mb-0">Veterinarians</p>
                        </div>
                    </div>
                    <div class="col-md-3 fade-in">
                        <div class="mb-3">
                            <i class="fas fa-heart fa-3x mb-3 opacity-75"></i>
                            <h3 class="display-4 fw-bold mb-0">15K+</h3>
                            <p class="mb-0">Successful Adoptions</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section class="py-5">
            <div class="container py-5">
                <div class="text-center mb-5">
                    <h2 class="mb-3">Our Services</h2>
                    <p class="lead text-muted">Comprehensive solutions for all your pet care needs</p>
                </div>
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6 fade-in">
                        <div class="dashboard-card text-center h-100">
                            <div class="card-icon mx-auto">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <h4 class="mb-3">Health Monitoring</h4>
                            <p class="mb-4">Track vaccinations, medications, and health milestones with automated reminders and digital records.</p>
                            <ul class="list-unstyled text-start">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Vaccination tracking</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Medication reminders</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Health reports</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 fade-in">
                        <div class="dashboard-card text-center h-100">
                            <div class="card-icon mx-auto">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <h4 class="mb-3">Appointment Management</h4>
                            <p class="mb-4">Schedule and manage vet appointments with integrated calendar and notification system.</p>
                            <ul class="list-unstyled text-start">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Online booking</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Reminder notifications</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>History tracking</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 fade-in">
                        <div class="dashboard-card text-center h-100">
                            <div class="card-icon mx-auto">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h4 class="mb-3">Expert Care Tips</h4>
                            <p class="mb-4">Access professional advice on feeding, training, grooming, and emergency care for your pets.</p>
                            <ul class="list-unstyled text-start">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Feeding guides</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Training tips</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Emergency protocols</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 fade-in">
                        <div class="dashboard-card text-center h-100">
                            <div class="card-icon mx-auto">
                                <i class="fas fa-store"></i>
                            </div>
                            <h4 class="mb-3">Pet Products Store</h4>
                            <p class="mb-4">Browse and purchase quality pet supplies, food, toys, and accessories from trusted brands.</p>
                            <ul class="list-unstyled text-start">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Quality products</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Fast delivery</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Member discounts</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 fade-in">
                        <div class="dashboard-card text-center h-100">
                            <div class="card-icon mx-auto">
                                <i class="fas fa-search-location"></i>
                            </div>
                            <h4 class="mb-3">Find Veterinarians</h4>
                            <p class="mb-4">Locate qualified veterinarians in your area with reviews, specializations, and availability.</p>
                            <ul class="list-unstyled text-start">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Location-based search</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Reviews & ratings</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Specialization filters</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 fade-in">
                        <div class="dashboard-card text-center h-100">
                            <div class="card-icon mx-auto">
                                <i class="fas fa-heart"></i>
                            </div>
                            <h4 class="mb-3">Pet Adoption</h4>
                            <p class="mb-4">Connect with local shelters and find your perfect companion through our adoption network.</p>
                            <ul class="list-unstyled text-start">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Shelter partnerships</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Detailed profiles</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Adoption support</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="py-5 bg-light">
            <div class="container py-5">
                <div class="text-center mb-5">
                    <h2 class="mb-3">What Our Users Say</h2>
                    <p class="lead text-muted">Real experiences from pet owners and veterinarians</p>
                </div>
                <div class="row g-4">
                    <div class="col-lg-4 fade-in">
                        <div class="dashboard-card text-center h-100">
                            <div class="mb-4">
                                <img src="https://via.placeholder.com/80x80/36D1DC/FFFFFF?text=👤" 
                                     alt="User" class="rounded-circle" width="80" height="80">
                            </div>
                            <div class="mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p class="mb-4">"PetCareHub has revolutionized how I manage my dog's health. The reminder system is a lifesaver!"</p>
                            <h6 class="mb-1">Sarah Johnson</h6>
                            <small class="text-muted">Pet Owner</small>
                        </div>
                    </div>
                    <div class="col-lg-4 fade-in">
                        <div class="dashboard-card text-center h-100">
                            <div class="mb-4">
                                <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80" 
                                     alt="User" class="rounded-circle" width="80" height="80">
                            </div>
                            <div class="mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p class="mb-4">"As a veterinarian, this platform helps me provide better care by having all patient history in one place."</p>
                            <h6 class="mb-1">Dr. Michael Chen</h6>
                            <small class="text-muted">Veterinarian</small>
                        </div>
                    </div>
                    <div class="col-lg-4 fade-in">
                        <div class="dashboard-card text-center h-100">
                            <div class="mb-4">
                                <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80" 
                                     alt="User" class="rounded-circle" width="80" height="80">
                            </div>
                            <div class="mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p class="mb-4">"The adoption feature helped us find loving homes for over 200 pets this year. Amazing platform!"</p>
                            <h6 class="mb-1">Lisa Rodriguez</h6>
                            <small class="text-muted">Shelter Manager</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Login Page -->
    <div id="login" class="page-container">
        <div class="container py-5 mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="form-section">
                        <h2 class="text-center mb-4">Login to Your Account</h2>
                        <form>
                            <div class="mb-3">
                                <label for="loginEmail" class="form-label">Email address</label>
                                <input type="email" class="form-control" id="loginEmail" placeholder="name@example.com">
                            </div>
                            <div class="mb-3">
                                <label for="loginPassword" class="form-label">Password</label>
                                <input type="password" class="form-control" id="loginPassword" placeholder="Enter your password">
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="rememberLogin">
                                <label class="form-check-label" for="rememberLogin">Remember me</label>
                            </div>
                            <div class="d-grid">
                                <button type="button" class="btn btn-primary" onclick="window.location.href='owner-dashboard.html'">Login</button>
                            </div>
                        </form>
                        <div class="text-center mt-3">
                            <p>Don't have an account? <a href="register.php">Register here</a></p>
                        </div>
                        <div class="text-center mt-4">
                            <p>Login as:</p>
                            <button class="btn btn-outline-primary me-2" onclick="window.location.href='vet-dashboard.html'">Veterinarian</button>
                            <button class="btn btn-outline-primary" onclick="window.location.href='shelter-dashboard.html'">Shelter</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Additional Pages (simplified for example) -->
    <div id="pet-profiles" class="page-container">
        <div class="container py-5">
            <h2 class="mb-4">My Pets</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="pet-profile text-center">
                        <img src="https://images.unsplash.com/photo-1552053831-71594a27632d?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Dog" class="pet-avatar mb-3">
                        <h4>Max</h4>
                        <p>Golden Retriever • 3 years</p>
                        <p>Last vaccination: 3 months ago</p>
                        <button class="btn btn-sm btn-primary">View Details</button>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="pet-profile text-center">
                        <img src="https://images.unsplash.com/photo-1592194996308-7b43878e84a6?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Cat" class="pet-avatar mb-3">
                        <h4>Luna</h4>
                        <p>Siamese • 2 years</p>
                        <p>Last vaccination: 4 months ago</p>
                        <button class="btn btn-sm btn-primary">View Details</button>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="pet-profile text-center">
                        <img src="https://images.unsplash.com/photo-1517849845537-4d257902454a?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Dog" class="pet-avatar mb-3">
                        <h4>Charlie</h4>
                        <p>Labrador • 5 years</p>
                        <p>Last vaccination: 6 months ago</p>
                        <button class="btn btn-sm btn-primary">View Details</button>
                    </div>
                </div>
            </div>
            <button class="btn btn-primary" onclick="showPage('owner-dashboard')">Back to Dashboard</button>
        </div>
    </div>


    <!-- About Page -->
    <div id="about" class="page-container">
        <div class="container py-5">
            <h2 class="text-center mb-5">About PetCareHub</h2>
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <img src="https://images.unsplash.com/photo-1450778869180-41d0601e046e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="About us" class="img-fluid rounded-3">
                </div>
                <div class="col-lg-6">
                    <h3 class="mb-3">Our Mission</h3>
                    <p>PetCareHub is dedicated to providing a comprehensive platform that connects pet owners, veterinarians, and animal shelters. Our mission is to make pet care management seamless and accessible for everyone.</p>
                    <p>We believe that every pet deserves the best care possible, and we're committed to providing the tools and resources to make that happen.</p>
                    <h3 class="mb-3 mt-4">What We Offer</h3>
                    <ul>
                        <li>Complete pet health records management</li>
                        <li>Appointment scheduling with verified veterinarians</li>
                        <li>Adoption services for animal shelters</li>
                        <li>Smart reminders for vaccinations and care activities</li>
                        <li>Resource library with pet care tips and videos</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Health Records Page -->
    <div id="health-records" class="page-container">
        <div class="container py-5">
            <h2 class="mb-4">Health Records</h2>
            <div class="row">
                <div class="col-md-8">
                    <div class="form-section">
                        <h4 class="mb-4">Medical History</h4>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Pet</th>
                                        <th>Type</th>
                                        <th>Description</th>
                                        <th>Vet</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>2023-10-15</td>
                                        <td>Max</td>
                                        <td><span class="badge bg-success">Vaccination</span></td>
                                        <td>Annual rabies vaccination</td>
                                        <td>Dr. Smith</td>
                                        <td><button class="btn btn-sm btn-outline-primary">View</button></td>
                                    </tr>
                                    <tr>
                                        <td>2023-09-20</td>
                                        <td>Luna</td>
                                        <td><span class="badge bg-info">Checkup</span></td>
                                        <td>Routine health examination</td>
                                        <td>Dr. Johnson</td>
                                        <td><button class="btn btn-sm btn-outline-primary">View</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-section">
                        <h4 class="mb-4">Add New Record</h4>
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Pet</label>
                                <select class="form-select">
                                    <option>Select Pet</option>
                                    <option>Max</option>
                                    <option>Luna</option>
                                    <option>Charlie</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Record Type</label>
                                <select class="form-select">
                                    <option>Vaccination</option>
                                    <option>Checkup</option>
                                    <option>Treatment</option>
                                    <option>Surgery</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" rows="3"></textarea>
                            </div>
                            <button type="button" class="btn btn-primary">Add Record</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Page -->
    <div id="products" class="page-container">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="mb-3">Pet Products Store</h2>
                <p class="lead text-muted">Quality products for your beloved pets</p>
            </div>

            <!-- Search and Filter Section -->
            <div class="row mb-5">
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="input-group">
                        <input type="text" id="productSearch" class="form-control" placeholder="Search products..." onkeyup="filterProducts()">
                        <button class="btn btn-outline-primary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <select class="form-select" id="categoryFilter" onchange="filterProducts()">
                        <option value="all">All Categories</option>
                        <option value="food">Food & Nutrition</option>
                        <option value="toys">Toys & Entertainment</option>
                        <option value="grooming">Grooming & Care</option>
                        <option value="health">Health & Wellness</option>
                        <option value="accessories">Accessories</option>
                        <option value="training">Training & Behavior</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <select class="form-select" id="petTypeFilter" onchange="filterProducts()">
                        <option value="all">All Pets</option>
                        <option value="dog">Dogs</option>
                        <option value="cat">Cats</option>
                        <option value="bird">Birds</option>
                        <option value="fish">Fish</option>
                        <option value="small-pets">Small Pets</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-6 mb-3">
                    <select class="form-select" id="sortFilter" onchange="sortProducts()">
                        <option value="name">Sort by Name</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="rating">Highest Rated</option>
                    </select>
                </div>
            </div>

            <!-- Category Tabs -->
            <div class="mb-4">
                <ul class="nav nav-pills justify-content-center flex-wrap" id="categoryTabs">
                    <li class="nav-item">
                        <button class="nav-link active" data-category="all" onclick="filterByCategory('all')">
                            <i class="fas fa-th-large me-2"></i>All Products
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-category="food" onclick="filterByCategory('food')">
                            <i class="fas fa-bone me-2"></i>Food
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-category="toys" onclick="filterByCategory('toys')">
                            <i class="fas fa-baseball-ball me-2"></i>Toys
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-category="grooming" onclick="filterByCategory('grooming')">
                            <i class="fas fa-cut me-2"></i>Grooming
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-category="health" onclick="filterByCategory('health')">
                            <i class="fas fa-plus-circle me-2"></i>Health
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-category="accessories" onclick="filterByCategory('accessories')">
                            <i class="fas fa-collar me-2"></i>Accessories
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Products Grid -->
            <div class="row g-3" id="productsGrid">
                <!-- No Results Message -->
                <div id="noResults" class="col-12 text-center py-5" style="display: none;">
                    <i class="fas fa-search fa-3x mb-3 text-muted"></i>
                    <h4>No products found</h4>
                    <p class="text-muted">Try adjusting your search or filter criteria</p>
                    <button class="btn btn-primary mt-2" onclick="filterByCategory('all')">Show All Products</button>
                </div>
                <!-- Food Products -->
                <div class="col-6 col-md-4 col-lg-3 col-xxl-2 product-card" data-category="food" data-pet="dog" data-name="Premium Dog Food" data-price="29.99" data-rating="4.8">
                    <div class="dashboard-card h-100 product-item p-2">
                        <div class="position-relative overflow-hidden rounded-3 mb-2">
                            <img src="https://images.unsplash.com/photo-1589924691995-400dc9ecc119?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                                 class="img-fluid w-100" alt="Premium Dog Food" style="height: 160px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-1">
                                <span class="badge bg-success">Best Seller</span>
                            </div>
                        </div>
                        <div class="product-info">
                            <h5 class="mb-2">Premium Dog Food</h5>
                            <p class="text-muted small mb-2">High-quality nutrition for adult dogs with real chicken and vegetables</p>
                            <div class="d-flex align-items-center mb-2">
                                <div class="text-warning me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <small class="text-muted">(4.8) 324 reviews</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="price">
                                    <span class="h5 text-primary mb-0">$29.99</span>
                                    <small class="text-muted text-decoration-line-through ms-1">$39.99</small>
                                </div>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 product-card" data-category="food" data-pet="cat" data-name="Cat Wet Food" data-price="18.99" data-rating="4.6">
                    <div class="dashboard-card h-100 product-item">
                        <div class="position-relative overflow-hidden rounded-3 mb-3">
                            <img src="https://images.unsplash.com/photo-1548767797-d8c844163c4c?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                                 class="img-fluid w-100" alt="Cat Wet Food" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="product-info">
                            <h5 class="mb-2">Gourmet Cat Wet Food</h5>
                            <p class="text-muted small mb-2">Premium wet food with real salmon and tuna, grain-free formula</p>
                            <div class="d-flex align-items-center mb-2">
                                <div class="text-warning me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <small class="text-muted">(4.6) 189 reviews</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="price">
                                    <span class="h5 text-primary mb-0">$18.99</span>
                                </div>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Toys Products -->
                <div class="col-lg-3 col-md-4 col-sm-6 product-card" data-category="toys" data-pet="cat" data-name="Interactive Cat Toy" data-price="15.99" data-rating="4.7">
                    <div class="dashboard-card h-100 product-item">
                        <div class="position-relative overflow-hidden rounded-3 mb-3">
                            <img src="https://images.unsplash.com/photo-1601758228041-f3b2795255f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                                 class="img-fluid w-100" alt="Interactive Cat Toy" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge bg-info">New</span>
                            </div>
                        </div>
                        <div class="product-info">
                            <h5 class="mb-2">Interactive Cat Toy</h5>
                            <p class="text-muted small mb-2">Motion-activated toy that keeps cats entertained for hours</p>
                            <div class="d-flex align-items-center mb-2">
                                <div class="text-warning me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <small class="text-muted">(4.7) 156 reviews</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="price">
                                    <span class="h5 text-primary mb-0">$15.99</span>
                                </div>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 product-card" data-category="toys" data-pet="dog" data-name="Rope Toy Set" data-price="12.99" data-rating="4.5">
                    <div class="dashboard-card h-100 product-item">
                        <div class="position-relative overflow-hidden rounded-3 mb-3">
                            <img src="https://images.unsplash.com/photo-1587300003388-59208cc962cb?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                                 class="img-fluid w-100" alt="Dog Rope Toys" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="product-info">
                            <h5 class="mb-2">Dog Rope Toy Set</h5>
                            <p class="text-muted small mb-2">Durable cotton rope toys for chewing and playing, set of 3</p>
                            <div class="d-flex align-items-center mb-2">
                                <div class="text-warning me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <small class="text-muted">(4.5) 203 reviews</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="price">
                                    <span class="h5 text-primary mb-0">$12.99</span>
                                </div>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grooming Products -->
                <div class="col-lg-3 col-md-4 col-sm-6 product-card" data-category="grooming" data-pet="dog" data-name="Professional Grooming Kit" data-price="45.99" data-rating="4.9">
                    <div class="dashboard-card h-100 product-item">
                        <div class="position-relative overflow-hidden rounded-3 mb-3">
                            <img src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                                 class="img-fluid w-100" alt="Grooming Kit" style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge bg-warning">Premium</span>
                            </div>
                        </div>
                        <div class="product-info">
                            <h5 class="mb-2">Professional Grooming Kit</h5>
                            <p class="text-muted small mb-2">Complete grooming set with brushes, nail clippers, and shampoo</p>
                            <div class="d-flex align-items-center mb-2">
                                <div class="text-warning me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <small class="text-muted">(4.9) 412 reviews</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="price">
                                    <span class="h5 text-primary mb-0">$45.99</span>
                                    <small class="text-muted text-decoration-line-through ms-1">$59.99</small>
                                </div>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6 product-card fade-in" data-category="grooming" data-pet="cat" data-name="Cat Brush Set" data-price="22.99" data-rating="4.4">
                    <div class="dashboard-card h-100 product-item">
                        <div class="position-relative overflow-hidden rounded-3 mb-3">
                            <img src="https://images.unsplash.com/photo-1574144611937-0df059b5ef3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                                 class="img-fluid w-100" alt="Cat Brush" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="product-info">
                            <h5 class="mb-2">Cat Brush Set</h5>
                            <p class="text-muted small mb-2">Gentle brushes for long and short-haired cats, reduces shedding</p>
                            <div class="d-flex align-items-center mb-2">
                                <div class="text-warning me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <small class="text-muted">(4.4) 178 reviews</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="price">
                                    <span class="h5 text-primary mb-0">$22.99</span>
                                </div>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Health Products -->
                <div class="col-lg-3 col-md-4 col-sm-6 product-card fade-in" data-category="health" data-pet="dog" data-name="Multivitamin Supplements" data-price="34.99" data-rating="4.6">
                    <div class="dashboard-card h-100 product-item">
                        <div class="position-relative overflow-hidden rounded-3 mb-3">
                            <img src="https://images.unsplash.com/photo-1559181567-c3190ca9959b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
                                 class="img-fluid w-100" alt="Pet Vitamins" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="product-info">
                            <h5 class="mb-2">Multivitamin Supplements</h5>
                            <p class="text-muted small mb-2">Daily vitamins for optimal pet health and immune support</p>
                            <div class="d-flex align-items-center mb-2">
                                <div class="text-warning me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                                <small class="text-muted">(4.6) 267 reviews</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="price">
                                    <span class="h5 text-primary mb-0">$34.99</span>
                                </div>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Accessories -->
                <div class="col-lg-3 col-md-4 col-sm-6 product-card fade-in" data-category="accessories" data-pet="dog" data-name="Adjustable Dog Collar" data-price="19.99" data-rating="4.7">
                    <div class="dashboard-card h-100 product-item">
                        <div class="position-relative overflow-hidden rounded-3 mb-3">
                            <img src="https://via.placeholder.com/400x200/FF6B6B/FFFFFF?text=Dog+Collar" 
                                 class="img-fluid w-100" alt="Dog Collar" style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="product-info">
                            <h5 class="mb-2">Adjustable Dog Collar</h5>
                            <p class="text-muted small mb-2">Comfortable nylon collar with reflective stitching for safety</p>
                            <div class="d-flex align-items-center mb-2">
                                <div class="text-warning me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <small class="text-muted">(4.7) 345 reviews</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="price">
                                    <span class="h5 text-primary mb-0">$19.99</span>
                                </div>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Load More Button -->
            <div class="text-center mt-5 fade-in">
                <button class="btn btn-outline-primary btn-lg" onclick="loadMoreProducts()">
                    <i class="fas fa-plus me-2"></i>Load More Products
                </button>
            </div>
        </div>
    </div>

    

    <!-- Care Tips Page -->
    <div id="care-tips" class="page-container">
        <div class="container py-5">
            <div class="text-center mb-5 fade-in">
                <h2 class="mb-3">Pet Care Tips & Expert Guidance</h2>
                <p class="lead text-muted">Comprehensive care guides for your beloved pets</p>
            </div>

            <!-- No Care Tips Results Message -->
            <div id="noCareResults" class="col-12 text-center py-5" style="display: none;">
                <i class="fas fa-paw fa-3x mb-3 text-muted"></i>
                <h4>No care tips found</h4>
                <p class="text-muted">We couldn't find any tips matching your criteria</p>
                <button class="btn btn-primary mt-2" onclick="filterCareContent('all')">Show All Tips</button>
            </div>

            <!-- Care Tips Navigation -->
            <div class="mb-4">
                <ul class="nav nav-pills justify-content-center flex-wrap" id="careTabs">
                    <li class="nav-item">
                        <button class="nav-link active" data-category="all" onclick="filterCareContent('all')">
                            <i class="fas fa-th-large me-2"></i>All Tips
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-category="feeding" onclick="filterCareContent('feeding')">
                            <i class="fas fa-utensils me-2"></i>Feeding
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-category="hygiene" onclick="filterCareContent('hygiene')">
                            <i class="fas fa-bath me-2"></i>Hygiene
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-category="exercise" onclick="filterCareContent('exercise')">
                            <i class="fas fa-running me-2"></i>Exercise
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-category="health" onclick="filterCareContent('health')">
                            <i class="fas fa-heartbeat me-2"></i>Health
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-category="emergency" onclick="filterCareContent('emergency')">
                            <i class="fas fa-first-aid me-2"></i>Emergency
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Feeding Tips Section -->
            <div class="care-section" data-category="feeding">
                <div class="row mb-5">
                    <div class="col-12">
                        <div class="dashboard-card fade-in">
                            <div class="d-flex align-items-center mb-4">
                                <div class="card-icon me-3">
                                    <i class="fas fa-utensils"></i>
                                </div>
                                <div>
                                    <h3 class="mb-1">Feeding & Nutrition</h3>
                                    <p class="text-muted mb-0">Essential feeding guidelines for optimal pet health</p>
                                </div>
                            </div>
                            <div class="row g-4">
                                <div class="col-lg-6">
                                    <h5 class="mb-3"><i class="fas fa-clock text-primary me-2"></i>Feeding Schedule</h5>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Puppies (8-12 weeks):</strong> 4 meals per day</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Puppies (3-6 months):</strong> 3 meals per day</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Adult dogs:</strong> 2 meals per day</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Senior pets:</strong> 2 smaller meals per day</li>
                                    </ul>
                                </div>
                                <div class="col-lg-6">
                                    <h5 class="mb-3"><i class="fas fa-balance-scale text-primary me-2"></i>Portion Control</h5>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Pro Tip:</strong> Use measuring cups and follow feeding guidelines on pet food packages. Adjust portions based on your pet's activity level and body condition.
                                    </div>
                                    <p class="mb-2"><strong>Signs of proper weight:</strong></p>
                                    <ul class="small">
                                        <li>Ribs easily felt but not visible</li>
                                        <li>Visible waist when viewed from above</li>
                                        <li>Abdomen tucks up when viewed from side</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hygiene Tips Section -->
            <div class="care-section" data-category="hygiene">
                <div class="row mb-5">
                    <div class="col-12">
                        <div class="dashboard-card fade-in">
                            <div class="d-flex align-items-center mb-4">
                                <div class="card-icon me-3">
                                    <i class="fas fa-bath"></i>
                                </div>
                                <div>
                                    <h3 class="mb-1">Hygiene & Grooming</h3>
                                    <p class="text-muted mb-0">Keep your pets clean and healthy with proper grooming</p>
                                </div>
                            </div>
                            <div class="row g-4">
                                <div class="col-lg-4">
                                    <div class="text-center">
                                        <div class="card-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                                            <i class="fas fa-shower"></i>
                                        </div>
                                        <h5>Bathing</h5>
                                        <ul class="list-unstyled small text-start">
                                            <li class="mb-1">• Dogs: Every 4-6 weeks</li>
                                            <li class="mb-1">• Cats: Rarely needed</li>
                                            <li class="mb-1">• Use pet-specific shampoo</li>
                                            <li class="mb-1">• Lukewarm water only</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="text-center">
                                        <div class="card-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                                            <i class="fas fa-cut"></i>
                                        </div>
                                        <h5>Brushing</h5>
                                        <ul class="list-unstyled small text-start">
                                            <li class="mb-1">• Daily for long-haired pets</li>
                                            <li class="mb-1">• Weekly for short-haired</li>
                                            <li class="mb-1">• Reduces shedding</li>
                                            <li class="mb-1">• Prevents matting</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="text-center">
                                        <div class="card-icon mx-auto mb-3" style="width: 60px; height: 60px;">
                                            <i class="fas fa-tooth"></i>
                                        </div>
                                        <h5>Dental Care</h5>
                                        <ul class="list-unstyled small text-start">
                                            <li class="mb-1">• Brush teeth 2-3 times weekly</li>
                                            <li class="mb-1">• Use pet toothpaste only</li>
                                            <li class="mb-1">• Dental chews help</li>
                                            <li class="mb-1">• Regular dental checkups</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Exercise Tips Section -->
            <div class="care-section" data-category="exercise">
                <div class="row mb-5">
                    <div class="col-12">
                        <div class="dashboard-card fade-in">
                            <div class="d-flex align-items-center mb-4">
                                <div class="card-icon me-3">
                                    <i class="fas fa-running"></i>
                                </div>
                                <div>
                                    <h3 class="mb-1">Exercise & Training</h3>
                                    <p class="text-muted mb-0">Physical and mental stimulation for happy pets</p>
                                </div>
                            </div>
                            <div class="row g-4">
                                <div class="col-lg-6">
                                    <h5 class="mb-3"><i class="fas fa-dumbbell text-primary me-2"></i>Exercise Requirements</h5>
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <div class="p-3 bg-light rounded">
                                                <h6 class="mb-2">Small Dogs</h6>
                                                <p class="small mb-1">30 minutes daily</p>
                                                <p class="small text-muted mb-0">Short walks, indoor play</p>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="p-3 bg-light rounded">
                                                <h6 class="mb-2">Large Dogs</h6>
                                                <p class="small mb-1">60-90 minutes daily</p>
                                                <p class="small text-muted mb-0">Long walks, running, fetch</p>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="p-3 bg-light rounded">
                                                <h6 class="mb-2">Cats</h6>
                                                <p class="small mb-1">15-20 minutes daily</p>
                                                <p class="small text-muted mb-0">Interactive toys, climbing</p>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="p-3 bg-light rounded">
                                                <h6 class="mb-2">Senior Pets</h6>
                                                <p class="small mb-1">Gentle, shorter sessions</p>
                                                <p class="small text-muted mb-0">Swimming, slow walks</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <h5 class="mb-3"><i class="fas fa-brain text-primary me-2"></i>Mental Stimulation</h5>
                                    <div class="alert alert-warning">
                                        <i class="fas fa-lightbulb me-2"></i>
                                        <strong>Remember:</strong> Mental exercise is as important as physical exercise!
                                    </div>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fas fa-puzzle-piece text-success me-2"></i>Puzzle toys and treat dispensers</li>
                                        <li class="mb-2"><i class="fas fa-search text-success me-2"></i>Hide and seek games</li>
                                        <li class="mb-2"><i class="fas fa-graduation-cap text-success me-2"></i>Training sessions (5-10 minutes)</li>
                                        <li class="mb-2"><i class="fas fa-route text-success me-2"></i>New walking routes and environments</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Health Tips Section -->
            <div class="care-section" data-category="health">
                <div class="row mb-5">
                    <div class="col-12">
                        <div class="dashboard-card fade-in">
                            <div class="d-flex align-items-center mb-4">
                                <div class="card-icon me-3">
                                    <i class="fas fa-heartbeat"></i>
                                </div>
                                <div>
                                    <h3 class="mb-1">Health & Vaccination</h3>
                                    <p class="text-muted mb-0">Preventive care for long, healthy lives</p>
                                </div>
                            </div>
                            <div class="row g-4">
                                <div class="col-lg-6">
                                    <h5 class="mb-3"><i class="fas fa-syringe text-primary me-2"></i>Vaccination Schedule</h5>
                                    <div class="accordion" id="vaccinationAccordion">
                                        <div class="accordion-item">
                                            <h6 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#puppyVaccines">
                                                    Puppy Vaccinations
                                                </button>
                                            </h6>
                                            <div id="puppyVaccines" class="accordion-collapse collapse" data-bs-parent="#vaccinationAccordion">
                                                <div class="accordion-body small">
                                                    <ul class="mb-0">
                                                        <li>6-8 weeks: DHPP, Bordetella</li>
                                                        <li class="mb-1">10-12 weeks: DHPP, Bordetella, Lyme</li>
                                                        <li class="mb-1">14-16 weeks: DHPP, Rabies</li>
                                                        <li class="mb-1">Annual boosters thereafter</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h6 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#kittenVaccines">
                                                    Kitten Vaccinations
                                                </button>
                                            </h6>
                                            <div id="kittenVaccines" class="accordion-collapse collapse" data-bs-parent="#vaccinationAccordion">
                                                <div class="accordion-body small">
                                                    <ul class="mb-0">
                                                        <li>6-8 weeks: FVRCP</li>
                                                        <li class="mb-1">10-12 weeks: FVRCP, FeLV</li>
                                                        <li class="mb-1">14-16 weeks: FVRCP, Rabies</li>
                                                        <li class="mb-1">Annual boosters thereafter</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <h5 class="mb-3"><i class="fas fa-stethoscope text-primary me-2"></i>Health Monitoring</h5>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Watch for these warning signs:</strong>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <ul class="list-unstyled small">
                                                <li class="mb-1">• Loss of appetite</li>
                                                <li class="mb-1">• Lethargy</li>
                                                <li class="mb-1">• Vomiting/diarrhea</li>
                                                <li class="mb-1">• Difficulty breathing</li>
                                            </ul>
                                        </div>
                                        <div class="col-6">
                                            <ul class="list-unstyled small">
                                                <li class="mb-1">• Excessive thirst</li>
                                                <li class="mb-1">• Changes in urination</li>
                                                <li class="mb-1">• Limping or stiffness</li>
                                                <li class="mb-1">• Behavioral changes</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Emergency Care Section -->
            <div class="care-section" data-category="emergency">
                <div class="row mb-5">
                    <div class="col-12">
                        <div class="dashboard-card fade-in border-danger">
                            <div class="d-flex align-items-center mb-4">
                                <div class="card-icon me-3" style="background: rgba(220, 53, 69, 0.1);">
                                    <i class="fas fa-first-aid text-danger"></i>
                                </div>
                                <div>
                                    <h3 class="mb-1 text-danger">Emergency Care</h3>
                                    <p class="text-muted mb-0">Critical situations requiring immediate attention</p>
                                </div>
                            </div>
                            <div class="row g-4">
                                <div class="col-lg-6">
                                    <div class="alert alert-danger">
                                        <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Call Vet Immediately If:</h5>
                                        <ul class="mb-0">
                                            <li>Difficulty breathing or choking</li>
                                            <li>Unconsciousness or collapse</li>
                                            <li>Severe bleeding or trauma</li>
                                            <li>Suspected poisoning</li>
                                            <li>Seizures</li>
                                            <li>Bloated, hard abdomen</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <h5 class="mb-3"><i class="fas fa-medkit text-danger me-2"></i>First Aid Kit Essentials</h5>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <ul class="list-unstyled small">
                                                <li class="mb-1">• Gauze pads & tape</li>
                                                <li class="mb-1">• Antiseptic wipes</li>
                                                <li class="mb-1">• Digital thermometer</li>
                                                <li class="mb-1">• Saline solution</li>
                                            </ul>
                                        </div>
                                        <div class="col-6">
                                            <ul class="list-unstyled small">
                                                <li class="mb-1">• Emergency vet contact</li>
                                                <li class="mb-1">• Poison control number</li>
                                                <li class="mb-1">• Muzzle or towel</li>
                                                <li class="mb-1">• Hydrogen peroxide</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Reference Cards -->
            <div class="row g-4 fade-in">
                <div class="col-lg-4">
                    <div class="dashboard-card text-center h-100">
                        <div class="card-icon mx-auto mb-3">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <h5>Emergency Contacts</h5>
                        <p class="small text-muted mb-3">Keep these numbers handy</p>
                        <ul class="list-unstyled small">
                            <li class="mb-2"><strong>Your Vet:</strong> ___________</li>
                            <li class="mb-2"><strong>Emergency Clinic:</strong> ___________</li>
                            <li class="mb-2"><strong>Poison Control:</strong> (888) 426-4435</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="dashboard-card text-center h-100">
                        <div class="card-icon mx-auto mb-3">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h5>Care Reminders</h5>
                        <p class="small text-muted mb-3">Set up regular schedules</p>
                        <button class="btn btn-primary btn-sm mb-2 w-100">Set Feeding Reminders</button>
                        <button class="btn btn-outline-primary btn-sm mb-2 w-100">Schedule Vet Visit</button>
                        <button class="btn btn-outline-primary btn-sm w-100">Grooming Appointment</button>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="dashboard-card text-center h-100">
                        <div class="card-icon mx-auto mb-3">
                            <i class="fas fa-download"></i>
                        </div>
                        <h5>Care Guides</h5>
                        <p class="small text-muted mb-3">Download comprehensive guides</p>
                        <button class="btn btn-outline-primary btn-sm mb-2 w-100">Puppy Care Guide</button>
                        <button class="btn btn-outline-primary btn-sm mb-2 w-100">Senior Pet Care</button>
                        <button class="btn btn-outline-primary btn-sm w-100">Emergency Checklist</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointments Page -->
    <div id="appointments" class="page-container">
        <div class="container py-5">
            <h2 class="mb-4">Appointments</h2>
            <div class="row">
                <div class="col-md-8">
                    <div class="form-section">
                        <h4 class="mb-4">Upcoming Appointments</h4>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h5 class="card-title">Max - Annual Checkup</h5>
                                        <p class="card-text">
                                            <i class="fas fa-calendar me-2"></i>December 15, 2023 - 10:00 AM<br>
                                            <i class="fas fa-user-md me-2"></i>Dr. Emily Wilson<br>
                                            <i class="fas fa-map-marker-alt me-2"></i>Pet Care Clinic
                                        </p>
                                        <button class="btn btn-sm btn-outline-primary me-2">Reschedule</button>
                                        <button class="btn btn-sm btn-outline-danger">Cancel</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card border-info">
                                    <div class="card-body">
                                        <h5 class="card-title">Luna - Vaccination</h5>
                                        <p class="card-text">
                                            <i class="fas fa-calendar me-2"></i>December 20, 2023 - 2:30 PM<br>
                                            <i class="fas fa-user-md me-2"></i>Dr. Sarah Johnson<br>
                                            <i class="fas fa-map-marker-alt me-2"></i>Animal Hospital
                                        </p>
                                        <button class="btn btn-sm btn-outline-primary me-2">Reschedule</button>
                                        <button class="btn btn-sm btn-outline-danger">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-section">
                        <h4 class="mb-4">Book New Appointment</h4>
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Pet</label>
                                <select class="form-select">
                                    <option>Select Pet</option>
                                    <option>Max</option>
                                    <option>Luna</option>
                                    <option>Charlie</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Service Type</label>
                                <select class="form-select">
                                    <option>Checkup</option>
                                    <option>Vaccination</option>
                                    <option>Grooming</option>
                                    <option>Emergency</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Preferred Date</label>
                                <input type="date" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Preferred Time</label>
                                <input type="time" class="form-control">
                            </div>
                            <button type="button" class="btn btn-primary">Book Appointment</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reminders Page -->
    <div id="reminders" class="page-container">
        <div class="container py-5">
            <h2 class="mb-4">Reminders</h2>
            <div class="row">
                <div class="col-md-8">
                    <div class="form-section">
                        <h4 class="mb-4">Active Reminders</h4>
                        <div class="list-group">
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1"><i class="fas fa-syringe me-2 text-success"></i>Vaccination Due</h6>
                                    <p class="mb-1">Max needs his annual rabies vaccination</p>
                                    <small class="text-muted">Due: Tomorrow</small>
                                </div>
                                <span class="badge bg-warning">High Priority</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1"><i class="fas fa-cut me-2 text-info"></i>Grooming Appointment</h6>
                                    <p class="mb-1">Luna's grooming session scheduled</p>
                                    <small class="text-muted">Due: In 3 days</small>
                                </div>
                                <span class="badge bg-info">Medium Priority</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1"><i class="fas fa-pills me-2 text-primary"></i>Medication</h6>
                                    <p class="mb-1">Charlie's heartworm prevention</p>
                                    <small class="text-muted">Due: Next week</small>
                                </div>
                                <span class="badge bg-success">Low Priority</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-section">
                        <h4 class="mb-4">Add New Reminder</h4>
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Pet</label>
                                <select class="form-select">
                                    <option>Select Pet</option>
                                    <option>Max</option>
                                    <option>Luna</option>
                                    <option>Charlie</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Reminder Type</label>
                                <select class="form-select">
                                    <option>Vaccination</option>
                                    <option>Medication</option>
                                    <option>Grooming</option>
                                    <option>Feeding</option>
                                    <option>Exercise</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Due Date</label>
                                <input type="date" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Notes</label>
                                <textarea class="form-control" rows="2"></textarea>
                            </div>
                            <button type="button" class="btn btn-primary">Add Reminder</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents Page -->
    <div id="documents" class="page-container">
        <div class="container py-5">
            <h2 class="mb-4">Documents & Files</h2>
            <div class="row">
                <div class="col-md-8">
                    <div class="form-section">
                        <h4 class="mb-4">Uploaded Documents</h4>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>File Name</th>
                                        <th>Pet</th>
                                        <th>Type</th>
                                        <th>Upload Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><i class="fas fa-file-pdf text-danger me-2"></i>vaccination_certificate.pdf</td>
                                        <td>Max</td>
                                        <td><span class="badge bg-success">Certificate</span></td>
                                        <td>2023-10-15</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1">View</button>
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-file-image text-info me-2"></i>lab_report.jpg</td>
                                        <td>Luna</td>
                                        <td><span class="badge bg-info">Lab Report</span></td>
                                        <td>2023-09-20</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1">View</button>
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-section">
                        <h4 class="mb-4">Upload New Document</h4>
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Pet</label>
                                <select class="form-select">
                                    <option>Select Pet</option>
                                    <option>Max</option>
                                    <option>Luna</option>
                                    <option>Charlie</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Document Type</label>
                                <select class="form-select">
                                    <option>Vaccination Certificate</option>
                                    <option>Lab Report</option>
                                    <option>X-Ray</option>
                                    <option>Insurance Document</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Choose File</label>
                                <input type="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" rows="2"></textarea>
                            </div>
                            <button type="button" class="btn btn-primary">Upload Document</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Find Vets Page -->
    <div id="find-vets" class="page-container">
        <div class="container py-5">
            <h2 class="mb-4">Find Veterinarians</h2>
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search by location or vet name...">
                        <button class="btn btn-outline-primary"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select">
                        <option>All Specializations</option>
                        <option>Small Animals</option>
                        <option>Large Animals</option>
                        <option>Exotic Pets</option>
                        <option>Emergency Care</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select">
                        <option>Distance: Any</option>
                        <option>Within 5 miles</option>
                        <option>Within 10 miles</option>
                        <option>Within 25 miles</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Dr. Wilson" class="rounded-circle me-3" width="60" height="60">
                                <div>
                                    <h5 class="card-title mb-0">Dr. Emily Wilson</h5>
                                    <p class="text-muted mb-0">Small Animal Specialist</p>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                        <span class="text-muted">(4.8/5)</span>
                                    </div>
                                </div>
                            </div>
                            <p class="card-text">Experienced veterinarian with 8+ years in small animal care. Specializes in preventive medicine and surgery.</p>
                            <p class="small"><i class="fas fa-map-marker-alt me-2"></i>Pet Care Clinic - 2.3 miles away</p>
                            <button class="btn btn-primary btn-sm me-2">Book Appointment</button>
                            <button class="btn btn-outline-primary btn-sm">View Profile</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Dr. Johnson" class="rounded-circle me-3" width="60" height="60">
                                <div>
                                    <h5 class="card-title mb-0">Dr. Sarah Johnson</h5>
                                    <p class="text-muted mb-0">Emergency Care Specialist</p>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                                        <span class="text-muted">(4.6/5)</span>
                                    </div>
                                </div>
                            </div>
                            <p class="card-text">Emergency veterinarian available 24/7. Specializes in critical care and emergency surgery procedures.</p>
                            <p class="small"><i class="fas fa-map-marker-alt me-2"></i>Animal Emergency Hospital - 3.7 miles away</p>
                            <button class="btn btn-primary btn-sm me-2">Book Appointment</button>
                            <button class="btn btn-outline-primary btn-sm">View Profile</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Page -->
    <div id="contact" class="page-container">
        <div class="container py-5">
            <h2 class="text-center mb-5">Contact Us</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="form-section">
                        <h4 class="mb-4">Send us a Message</h4>
                        <form>
                            <div class="mb-3">
                                <label for="contactName" class="form-label">Your Name</label>
                                <input type="text" class="form-control" id="contactName">
                            </div>
                            <div class="mb-3">
                                <label for="contactEmail" class="form-label">Email address</label>
                                <input type="email" class="form-control" id="contactEmail">
                            </div>
                            <div class="mb-3">
                                <label for="contactSubject" class="form-label">Subject</label>
                                <input type="text" class="form-control" id="contactSubject">
                            </div>
                            <div class="mb-3">
                                <label for="contactMessage" class="form-label">Message</label>
                                <textarea class="form-control" id="contactMessage" rows="4"></textarea>
                            </div>
                            <button type="button" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-section">
                        <h4 class="mb-4">Get in Touch</h4>
                        <div class="mb-4">
                            <h5><i class="fas fa-map-marker-alt me-2 text-primary"></i> Address</h5>
                            <p>123 Pet Street, Pet City, PC 12345</p>
                        </div>
                        <div class="mb-4">
                            <h5><i class="fas fa-phone me-2 text-primary"></i> Phone</h5>
                            <p>(123) 456-7890</p>
                        </div>
                        <div class="mb-4">
                            <h5><i class="fas fa-envelope me-2 text-primary"></i> Email</h5>
                            <p>info@petcarehub.com</p>
                        </div>
                        <div class="mb-4">
                            <h5><i class="fas fa-clock me-2 text-primary"></i> Business Hours</h5>
                            <p>Monday-Friday: 9am-6pm<br>Saturday: 10am-4pm<br>Sunday: Closed</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <h3 class="footer-title">PetCareHub</h3>
                    <p class="mb-4">The all-in-one platform for pet care management, connecting pet owners, veterinarians, and animal shelters.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-5 mb-md-0">
                    <h4 class="footer-title">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="#" onclick="showPage('home')">Home</a></li>
                        <li><a href="#" onclick="showPage('login')">Login</a></li>
                        <li><a href="#" onclick="showPage('register')">Register</a></li>
                        <li><a href="#" onclick="showPage('about')">About</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-5 mb-md-0">
                    <h4 class="footer-title">Resources</h4>
                    <ul class="footer-links">
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Care Tips</a></li>
                        <li><a href="#">FAQs</a></li>
                        <li><a href="#">Support</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-4 col-md-4">
                    <h4 class="footer-title">Contact Us</h4>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt me-2"></i> 123 Pet Street, Pet City</li>
                        <li><i class="fas fa-phone me-2"></i> (123) 456-7890</li>
                        <li><i class="fas fa-envelope me-2"></i> info@petcarehub.com</li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-5 bg-light">
            
            <div class="text-center">
                <p class="mb-0">&copy; 2023 PetCareHub. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/lenis@1.3.11/dist/lenis.min.js"></script> 
    <!-- Custom JS -->
    <script src="script.js"></script>
</body>
</html>