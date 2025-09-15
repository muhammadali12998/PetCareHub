<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
    <?php include 'navbar.php'; ?>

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
</body>
</html>