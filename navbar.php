<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.html">PetCareHub</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showPage('products')">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showPage('care-tips')">Care Tips</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showPage('about')">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showPage('contact')">Contact</a>
                </li>
                <?php if(isset($_SESSION['user_type'])): ?>
                    <?php if($_SESSION['user_type'] === 'vet'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="vet-dashboard-simple.php">Vet Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="ai-symptom-checker.php">AI Symptom Checker</a>
                        </li>
                    <?php elseif($_SESSION['user_type'] === 'shelter'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="shelter-dashboard.php">Shelter Dashboard</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="owner-dashboard.php">Owner Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="ai-symptom-checker.php">AI Symptom Checker</a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
               
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            <i class="fas fa-user-circle"></i> 
                            <?php 
                            // Display username if available, otherwise show role or generic greeting
                            if (isset($_SESSION['user_name'])) {
                                echo htmlspecialchars($_SESSION['user_name']);
                            } elseif (isset($_SESSION['user_type'])) {
                                echo ucfirst($_SESSION['user_type']);
                            } else {
                                echo 'Welcome';
                            }
                            ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-danger btn-sm" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-primary btn-sm me-2" href="login.php">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary btn-sm" href="register.php">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
            <button class="theme-toggle ms-3" id="themeToggle" onclick="toggleTheme()">
                <i class="fas fa-sun"></i>
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </div>
</nav>

<!-- Theme Toggle Script -->
<script>
    // Theme Toggle Function
    function toggleTheme() {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        const themeToggle = document.getElementById('themeToggle');
        
        // Update the theme
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        
        // Update the toggle icon
        const sunIcon = themeToggle.querySelector('.fa-sun');
        const moonIcon = themeToggle.querySelector('.fa-moon');
        
        if (newTheme === 'dark') {
            sunIcon.style.display = 'none';
            moonIcon.style.display = 'inline-block';
        } else {
            sunIcon.style.display = 'inline-block';
            moonIcon.style.display = 'none';
        }
    }
    
    // Check for saved theme preference or use system preference
    document.addEventListener('DOMContentLoaded', function() {
        const savedTheme = localStorage.getItem('theme') || 
                          (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        
        // Apply the saved theme
        document.documentElement.setAttribute('data-theme', savedTheme);
        
        // Update the toggle icon based on the current theme
        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            const sunIcon = themeToggle.querySelector('.fa-sun');
            const moonIcon = themeToggle.querySelector('.fa-moon');
            
            if (savedTheme === 'dark') {
                if (sunIcon) sunIcon.style.display = 'none';
                if (moonIcon) moonIcon.style.display = 'inline-block';
            } else {
                if (sunIcon) sunIcon.style.display = 'inline-block';
                if (moonIcon) moonIcon.style.display = 'none';
            }
        }
    });
</script>

<!-- Add some padding to the top of the page to account for fixed navbar -->
<style>
    body { 
        padding-top: 70px; 
    }
    @media (max-width: 991.98px) {
        body { 
            padding-top: 60px; 
        }
    }
</style>
