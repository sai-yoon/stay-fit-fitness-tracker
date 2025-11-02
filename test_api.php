<?php
// Use an absolute path to include common.php
include __DIR__ . '/common.php'; // Adjust the path as necessary

// Test Kilos to Pounds Conversion
$weightInKilos = 70; // Example weight
$pounds = KilosToPoundsWebService($weightInKilos);
echo "Weight in Pounds: $pounds\n";

// Test Pounds to Kilos Conversion
$weightInPounds = 154; // Example weight
$kilos = PoundsToKilosWebService($weightInPounds);
echo "Weight in Kilos: $kilos\n";

// Test BMI Calculation
$heightInMeters = 1.75; // Example height
$bmi = BMICalculatorWebService($weightInKilos, $heightInMeters);
echo "BMI: $bmi\n";

// Check for errors
if ($bmi === 0) {
    echo "Error calculating BMI. Please check the API.\n";
}

// You can add more tests for other functions as needed
?>