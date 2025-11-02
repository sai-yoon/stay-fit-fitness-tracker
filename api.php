<?php
// Include the common.php file to access the functions
include 'common.php';

// Get the request method
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Handle the API requests based on the request method
switch ($requestMethod) {
    case 'GET':
        // Check the endpoint being requested
        if (isset($_GET['action'])) {
            switch ($_GET['action']) {
                case 'kilosToPounds':
                    // Convert kilograms to pounds
                    $weightInKilos = isset($_GET['weight']) ? floatval($_GET['weight']) : 0;
                    $result = KilosToPoundsWebService($weightInKilos);
                    echo json_encode(['result' => $result]);
                    break;

                case 'poundsToKilos':
                    // Convert pounds to kilograms
                    $weightInPounds = isset($_GET['weight']) ? floatval($_GET['weight']) : 0;
                    $result = PoundsToKilosWebService($weightInPounds);
                    echo json_encode(['result' => $result]);
                    break;

                case 'calculateBMI':
                    // Calculate BMI
                    $weightInKilos = isset($_GET['weight']) ? floatval($_GET['weight']) : 0;
                    $heightInMeters = isset($_GET['height']) ? floatval($_GET['height']) : 0;
                    $result = BMICalculatorWebService($weightInKilos, $heightInMeters);
                    echo json_encode(['result' => $result]);
                    break;

                case 'caloriesBurned':
                    // Calculate calories burned
                    $weight = isset($_GET['weight']) ? floatval($_GET['weight']) : 0;
                    $met = isset($_GET['met']) ? floatval($_GET['met']) : 0;
                    $time = isset($_GET['time']) ? floatval($_GET['time']) : 0;
                    $result = CaloriesBurnedInCustomTime($weight, $met, $time);
                    echo json_encode(['result' => $result]);
                    break;

                case 'weightLost':
                    // Calculate weight lost
                    $caloriesBurned = isset($_GET['calories']) ? floatval($_GET['calories']) : 0;
                    $result = WeightLostInCustomTime($caloriesBurned);
                    echo json_encode(['result' => $result]);
                    break;

                default:
                    echo json_encode(['error' => 'Invalid action']);
                    break;
            }
        } else {
            echo json_encode(['error' => 'No action specified']);
        }
        break;

    default:
        echo json_encode(['error' => 'Invalid request method']);
        break;
}
?>