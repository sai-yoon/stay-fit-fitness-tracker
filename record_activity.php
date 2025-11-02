<?php
include_once 'config.php';
include_once 'fileio.php';
include_once 'common.php';

// Redirect to login if not authenticated
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Handle form submission
$error = ''; // To store validation errors
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $activity = $_POST['activity'];
    $duration = $_POST['duration'] === 'custom' ? trim($_POST['custom_duration']) : trim($_POST['duration']);

    // Validate duration
    if (empty($duration) || !is_numeric($duration)) {
        $error = "Duration must be a valid number.";
    } elseif ($duration <= 0) {
        $error = "Duration must be greater than 0.";
    }

    if (empty($error)) {
        $duration = floatval($duration);
        
        // Find MET value for the activity
        $METvalue = 0;
        foreach ($_SESSION['listOfActivities'] as $act) {
            if ($act['Activity'] == $activity) {
                $METvalue = $act['METvalue'];
                break;
            }
        }
        if ($METvalue == 0) {
            $error = "Activity not found.";
        } else {
            // Load current weight
            $defaultData = LoadDefaultData();
            if (count($defaultData) < 2) {
                $error = "No user data found.";
            } else {
                $startWeight = floatval($defaultData[1]);
                $units = $_SESSION['units'];

                // Calculate calories burned and weight lost based on units
                $caloriesBurned = ($units == "KG") ? 
                    CaloriesBurnedInCustomTime($startWeight, $METvalue, $duration) : 
                    CaloriesBurnedInCustomTimeLb($startWeight, $METvalue, $duration);
                $weightLost = ($units == "KG") ? 
                    WeightLostInKilosInCustomTime($METvalue, $startWeight, $duration) : 
                    WeightLostInPoundsInCustomTime($METvalue, $startWeight, $duration);

                // Save the activity record
                if (AddNewActivityRecord($activity, $duration, $caloriesBurned, $weightLost, $units)) {
                    header('Location: main.php');
                    exit;
                } else {
                    $error = "Error recording activity.";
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
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }

    .btn {
    border-radius: 5px;
    padding: 8px 20px;
    font-weight: 500;
    color: #e0f2f1;
    background-color: #00796b;
    transition: all 0.3s ease;
}
.btn:hover {
    background-color: #004d40; /* Darker Teal on hover */
    color: #e0f2f1;
    transform: translateY(-2px);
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
        <div class="card p-4">
            <h1 class="text-center mb-4">
                <i class="bi bi-activity me-2"></i>Record Activity
            </h1>
            <?php if (!empty($error)) echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle-fill me-2'></i>$error</div>"; ?>
            <form method="post" class="mt-4">
                <div class="mb-4">
                    <label for="activity" class="form-label">
                        <i class="bi bi-list-check me-1"></i> Select Activity
                    </label>
                    <div class="input-group">
                        <select class="form-select" id="activity" name="activity" required>
                            <?php foreach ($_SESSION['listOfActivities'] as $act): ?>
                                <option value="<?php echo $act['Activity']; ?>"><?php echo $act['Activity']; ?> (MET: <?php echo $act['METvalue']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        <a href="add_activity.php" class="btn btn-outline-primary">
                            <i class="bi bi-plus-circle me-1"></i> Add New
                        </a>
                    </div>
                    <div class="form-text">
                        <i class="bi bi-info-circle me-1"></i> Don't see your activity? Click "Add New" to add more activities.
                    </div>
                </div>
                <div class="mb-4">
                    <label for="duration" class="form-label">
                        <i class="bi bi-clock me-1"></i> Duration (minutes)
                    </label>
                    <select class="form-select" id="duration" name="duration" onchange="toggleCustom(this)">
                        <option value="15">15</option>
                        <option value="30" selected>30</option>
                        <option value="60">60</option>
                        <option value="custom">Custom</option>
                    </select>
                    <input type="number" class="form-control mt-2" id="custom_duration" name="custom_duration" placeholder="Enter custom minutes" style="display:none;" min="1">
                </div>
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-custom text-white me-2">
                        <i class="bi bi-save me-1"></i> Record
                    </button>
                    <a href="main.php" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i> Cancel
                    </a>
                </div>
            </form>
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

    <script>
        function toggleCustom(select) {
            document.getElementById('custom_duration').style.display = select.value == 'custom' ? 'block' : 'none';
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>