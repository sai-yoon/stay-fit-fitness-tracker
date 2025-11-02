<?php
// Include configuration file
include 'config.php';

// Check if user is already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: main.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Fitness Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
    body {
        background: linear-gradient(135deg, #e0f2f1, #ff5722); /* Teal to Orange Gradient */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
    }
    .hero-section {
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1546483875-ad9014c88eba?q=80&w=1382&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 100px 0;
        margin-bottom: 50px;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .navbar { 
        background: linear-gradient(135deg, #00796b, #ff5722); /* Teal to Orange Gradient */
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .navbar-brand, .nav-link { 
        color: white !important; 
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .nav-link:hover {
        transform: translateY(-2px);
        color: #ffe0b2 !important; /* Light Amber on hover */
    }
    .btn-custom { 
        background: linear-gradient(135deg, #00796b, #ffc107); /* Teal to Amber Gradient */
        border: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        color: white;
        font-weight: 500;
        padding: 12px 30px;
        border-radius: 8px;
    }
    .btn-custom:hover { 
        background: linear-gradient(135deg, #004d40, #ff9800); /* Darker Teal to Darker Orange on hover */
        transform: translateY(-2px);
        box-shadow: 0 6px 8px rgba(0,0,0,0.15);
    }
    .card {
        border-radius: 15px;
        overflow: hidden;
        border: none;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
    }
    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    .card-img-top {
        height: 200px;
        object-fit: cover;
    }
    .card-body {
        padding: 25px;
    }
    .card-title {
        color: #00796b; /* Teal for card titles */
        font-weight: 600;
        margin-bottom: 15px;
    }
    .feature-icon {
        font-size: 2.5rem;
        margin-bottom: 15px;
        display: block;
        background: linear-gradient(135deg, #00796b, #ff5722); /* Teal to Orange Gradient */
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .footer {
        background: linear-gradient(135deg, #00796b, #ff5722); /* Teal to Orange Gradient */
        color: white;
        padding: 30px 0;
        margin-top: 50px;
        border-radius: 20px 20px 0 0;
    }
    .footer a {
        color: white;
        text-decoration: none;
    }
    .footer a:hover {
        text-decoration: underline;
    }
    .testimonial {
        background-color: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        margin-bottom: 30px;
    }
    .testimonial-img {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 15px;
    }
    .testimonial-text {
        font-style: italic;
        color: #6c757d; /* Dark gray for testimonial text */
    }
    .testimonial-name {
        font-weight: 600;
        color: #00796b; /* Teal for testimonial names */
    }
</style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-heart-pulse-fill me-2"></i>KTS Stay Fit
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">
                            <i class="bi bi-grid-3x3-gap-fill me-1"></i> Features
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimonials">
                            <i class="bi bi-chat-quote-fill me-1"></i> Testimonials
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Monitor your Stay Fit Journey</h1>
            <p class="lead mb-5">Keep track of your activities, measure your progress, and reach your fitness goals with our all-in-one fitness tracking solution!</p>
            <a href="login.php" class="btn btn-custom btn-lg">
                <i class="bi bi-box-arrow-in-right me-2"></i>Get Started
            </a>
        </div>
    </section>

    <section class="container mb-5" id="features">
        <h2 class="text-center mb-5">
            <i class="bi bi-stars me-2"></i>What We Offer
        </h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-pencil-square feature-icon"></i>
                        <h5 class="card-title">Smooth Data Entry</h5>
                        <p class="card-text">Log your height and weight in a snap with our super-smooth, user-friendly interface!</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-activity feature-icon"></i>
                        <h5 class="card-title">Track It Like a Pro</h5>
                        <p class="card-text">Record your workouts, and let us crunch the numbers—calories burned and weight lost, all done for you!</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="bi bi-graph-up feature-icon"></i>
                        <h5 class="card-title">Monitor Progress Like a Boss</h5>
                        <p class="card-text">Check out your activity logs, spot trends, and see just how far you've come with detailed stats!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container mb-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="mb-4">
                    <i class="bi bi-calculator me-2"></i>BMI Tracking
                </h2>
                <p class="lead">The system automatically calculates your BMI (Body Mass Index) based on your height and weight measurements.</p>
                <p>Monitor your BMI as you progress through your fitness journey. </p>
                <a href="login.php" class="btn btn-custom mt-3">
                    <i class="bi bi-arrow-right-circle me-2"></i>Try It Now
                </a>
            </div>
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1584735935682-2f2b69dff9d2?q=80&w=1471&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="BMI Tracking" class="img-fluid rounded-3 shadow">
            </div>
        </div>
    </section>

    <section class="container mb-5" id="testimonials">
        <h2 class="text-center mb-5">
            <i class="bi bi-chat-quote-fill me-2"></i>What Our Users Say
        </h2>
        <div class="row">
            <div class="col-md-4">
                <div class="testimonial">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User" class="testimonial-img">
                        <div>
                            <p class="testimonial-name mb-0">Jake R.</p>
                            <small>Lost 15kg in 6 months</small>
                        </div>
                    </div>
                    <p class="testimonial-text">"This fitness tracker has been my secret weapon for weight loss. Watching my progress keeps me fired up every single day!"</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="User" class="testimonial-img">
                        <div>
                            <p class="testimonial-name mb-0">Emily S.</p>
                            <small>Certified Personal Trainer</small>
                        </div>
                    </div>
                    <p class="testimonial-text">"Logging workouts and tracking calories has never been easier! The BMI tracker keeps me in check and helps my clients stay on top of their fitness goals."</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://randomuser.me/api/portraits/men/67.jpg" alt="User" class="testimonial-img">
                        <div>
                            <p class="testimonial-name mb-0">Daniel K.</p>
                            <small>Triathlon Athlete</small>
                        </div>
                    </div>
                    <p class="testimonial-text">"Every second counts in my training, and this app gives me the precise data I need to push my limits and stay in peak form!"</p>
                </div>
            </div>
        </div>
    </section>

    <section class="container text-center mb-5">
        <div class="card p-5">
            <h2 class="mb-4">Ready to kickstart Your Fitness Adventure?</h2>
            <p class="lead mb-4">Join a community of go-getters smashing their health goals—one workout at a time! Ready to track, train, and transform? Let’s do this</p>
            <div class="d-flex justify-content-center">
                <a href="login.php" class="btn btn-custom btn-lg">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Start Now!
                </a>
            </div>
        </div>
    </section>

    <footer class="footer" style="background-color: #00796b; color: white; padding: 40px 0;">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5><i class="bi bi-heart-pulse-fill me-2"></i>Stay Fit</h5>
                <p>Join us on your journey to a healthier lifestyle. Monitor your activities and reach your fitness goals with ease.</p>
            </div>
            <div class="col-md-4">
                <h5>Navigation</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" style="color: #ffeb3b;">Home</a></li>
                    <li><a href="main.php" style="color: #ffeb3b;">Dashboard</a></li>
                    <li><a href="view_log.php" style="color: #ffeb3b;">Activity Log</a></li>
                    <li><a href="record_activity.php" style="color: #ffeb3b;">Record Activity</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Get in Touch</h5>
                <ul class="list-unstyled">
                    <li><i class="bi bi-envelope me-1"></i><a href="mailto:support@fitnesstracker.com" style="color: #ffeb3b;">support@fitnesstracker.com</a></li>
                    <li><i class="bi bi-telephone me-1"></i>+1 (555) 123-4567</li>
                    <li><i class="bi bi-geo-alt me-1"></i>123 Fitness Lane, Health City</li>
                </ul>
            </div>
        </div>
        <div class="text-center mt-4">
            <hr style="border-color: rgba(255, 255, 255, 0.5);">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> Fitness Tracker. All rights reserved.</p>
        </div>
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>