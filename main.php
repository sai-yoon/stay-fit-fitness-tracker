<?php
// Include configuration file
include 'config.php';

// Check if user is not logged in
/**
 * Checks if the user is logged in and redirects to the login page if not.
 * This code is used to ensure that only authenticated users can access the main application.
 */

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    
    // Redirect to login page if not authenticated
    header('Location: login.php');

    // Stop script execution
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Log - Fitness Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
    body { 
        background-color: #e0f2f1; /* Light Teal Background */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
    }

    .btn-custom:hover { 
        background: linear-gradient(135deg, #004d40, #ff9800); /* Darker Teal to Darker Orange on hover */
        transform: translateY(-2px);
        box-shadow: 0 6px 8px rgba(0,0,0,0.15);
    }

    .list-group-item { 
        background-color: #ffffff; /* White Background */
        border-left: 4px solid #00796b; /* Teal Border */
        margin-bottom: 5px;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .dashboard-title {
    color: white; /* Change font color to white */
    text-align: center; /* Center the text */

}

    .table {
        background-color: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .table thead {
        background-color: #00796b; /* Teal Header */
        color: white;
    }

    .container {
        padding-bottom: 40px;
    }

    h1, h3 {
        color: #00796b; /* Teal for headings */
        font-weight: 600;
        margin-bottom: 20px;
    }

    .card {
    background-color: #4CAF50; /* Green background */
    color: white; /* White text for contrast */
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.2); /* Slightly darker shadow on hover */
}

.card h5 {
    color: white; /* Ensure card titles are white */
}

.card.orange {
    background: linear-gradient(135deg, #00796b, #d35400); /* Teal to Darker Orange Gradient */
    color: white; /* White text for contrast */
}

.card.orange:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.2); /* Slightly darker shadow on hover */
}

.card p {
    color: #e0f2f1; /* Light teal for card text for better readability */
}
    .btn {
        border-radius: 5px;
        padding: 8px 20px;
        font-weight: 500;
    }

    .nav-tabs .nav-link {
        border-radius: 8px 8px 0 0;
        padding: 10px 20px;
        font-weight: 500;
        color: #495057;
    }

    .nav-tabs .nav-link.active {
        background-color: #fff;
        color: #00796b; /* Teal for active tab */
        border-bottom: none;
        font-weight: 600;
    }

    .tab-content {
        background-color: #fff;
        border-radius: 0 0 10px 10px;
        padding: 30px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .activity-list {
        max-height: 300px;
        overflow-y: auto;
    }

    .badge-met {
        background: linear-gradient(135deg, #00796b, #ff5722); /* Teal to Orange Gradient */
        color: white;
        font-weight: 500;
        padding: 5px 10px;
        border-radius: 20px;
    }

    .footer {
        background: linear-gradient(135deg, #00796b, #ff5722); /* Teal to Orange Gradient */
        color: white;
        padding: 30px 0;
        margin-top: 50px;
        border-radius: 20px 20px 0 0;
    }

    .footer h5 {
        font-weight: 600;
        margin-bottom: 20px;
    }

    .footer a {
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .footer a:hover {
        text-decoration: underline;
        opacity: 0.9; /* Slightly transparent on hover */
    }

    .footer ul li {
        margin-bottom: 10px;
    }

    .footer hr {
        border-color: rgba(255,255,255,0.2); /* Light border for separation */
        margin: 20px 0;
    }

    .footer .bi {
        margin-right: 5px; /* Space between icon and text */
    }
</style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="main.php">
                <i class="bi bi-heart-pulse-fill me-2"></i>KTS Stay Fit
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="enter_data.php">
                            <i class="bi bi-pencil-square me-1"></i> Enter Data
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="record_activity.php">
                            <i class="bi bi-activity me-1"></i> Record Activity
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="view_log.php">
                            <i class="bi bi-journal-text me-1"></i> View Log
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-5">
        <div class="card p-4 mb-5">
            <h1 class="dashboard-title">
                <i></i>Stay Fit, Stay Healthy!  
            </h1>
            <p class="lead text-center mb-5">Track your fitness journey and achieve your health goals</p>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 text-center orange"> <!-- Added 'orange' class -->
                        <div class="card-body">
                            <i class="bi bi-pencil-square" style="font-size: 3rem;"></i>
                            <h5 class="card-title mt-3">Enter Data</h5>
                            <p class="card-text">Update your measurements</p>
                            <a href="enter_data.php" class="btn btn-outline-light mt-2">
                                <i class="bi bi-arrow-right-circle me-1"></i> Go
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 text-center orange"> <!-- Added 'orange' class -->
                        <div class="card-body">
                            <i class="bi bi-activity" style="font-size: 3rem;"></i>
                            <h5 class="card-title mt-3">Record Activity</h5>
                            <p class="card-text">Log your fitness activities and workouts</p>
                            <a href="record_activity.php" class="btn btn-outline-light mt-2">
                                <i class="bi bi-arrow-right-circle me-1"></i> Go
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 text-center orange"> <!-- Added 'orange' class -->
                        <div class="card-body">
                            <i class="bi bi-journal-text" style="font-size: 3rem;"></i>
                            <h5 class="card-title mt-3">View Log</h5>
                            <p class="card-text">Check your progress and activity history</p>
                            <a href="view_log.php" class="btn btn-outline-light mt-2">
                                <i class="bi bi-arrow-right-circle me-1"></i> Go
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
   