<?php
// Include the common.php file to access the functions
include 'common.php';

// Test Kilos to Pounds Conversion
function testKilosToPounds() {
    // Test Case 1: Convert 70 kg to pounds
    $result = KilosToPoundsWebService(70);
    assert($result === 154.32, "Test failed for 70 kg to pounds");

    // Test Case 2: Convert 0 kg to pounds
    $result = KilosToPoundsWebService(0);
    assert($result === 0, "Test failed for 0 kg to pounds");

    // Test Case 3: Convert negative weight (-10 kg) to pounds
    $result = KilosToPoundsWebService(-10);
    assert($result === 0, "Test failed for -10 kg to pounds"); // Assuming it returns 0 for negative input
}

// Test Pounds to Kilos Conversion
function testPoundsToKilos() {
    // Test Case 4: Convert 187 pounds to kilograms
    $result = PoundsToKilosWebService(187);
    assert($result === 84.82, "Test failed for 187 pounds to kg");

    // Test Case 5: Convert 0 pounds to kilograms
    $result = PoundsToKilosWebService(0);
    assert($result === 0, "Test failed for 0 pounds to kg");

    // Test Case 6: Convert negative weight (-10 pounds) to kg
    $result = PoundsToKilosWebService(-10);
    assert($result === 0, "Test failed for -10 pounds to kg"); // Assuming it returns 0 for negative input
}

// Test BMI Calculation
function testBMICalculator() {
    // Test Case 7: Calculate BMI for 70 kg and 1.75 m
    $result = BMICalculatorWebService(70, 1.75);
    assert($result === 22.86, "Test failed for BMI calculation");

    // Test Case 8: Calculate BMI for 0 kg and 1.75 m
    $result = BMICalculatorWebService(0, 1.75);
    assert($result === 0, "Test failed for BMI with 0 kg");

    // Test Case 9: Calculate BMI for 70 kg and 0 m
    $result = BMICalculatorWebService(70, 0);
    assert($result === 0, "Test failed for BMI with 0 height");
}

// Test Calories Burned Calculation
function testCaloriesBurned() {
    // Test Case 10: Calculate calories burned for 70 kg, MET 8, 30 min
    $result = CaloriesBurnedInCustomTime(70, 8, 30);
    assert($result === 294, "Test failed for calories burned calculation");

    // Test Case 11: Calculate calories burned for 0 kg
    $result = CaloriesBurnedInCustomTime(0, 8, 30);
    assert($result === 0, "Test failed for calories burned with 0 kg");

    // Test Case 12: Calculate calories burned for negative weight
    $result = CaloriesBurnedInCustomTime(-10, 8, 30);
    assert($result === 0, "Test failed for calories burned with negative weight"); // Assuming it returns 0 for negative input
}

// Test Weight Lost Calculation
function testWeightLost() {
    // Test Case 13: Calculate weight lost for 7700 calories burned
    $result = WeightLostInCustomTime(7700);
    assert($result === 1, "Test failed for weight lost calculation");

    // Test Case 14: Calculate weight lost for 0 calories burned
    $result = WeightLostInCustomTime(0);
    assert($result === 0, "Test failed for weight lost with 0 calories burned");

    // Test Case 15: Calculate weight lost for negative calories
    $result = WeightLostInCustomTime(-100);
    assert($result === 0, "Test failed for weight lost with negative calories"); // Assuming it returns 0 for negative input
}

// Execute tests
testKilosToPounds();
testPoundsToKilos();
testBMICalculator();
testCaloriesBurned();
testWeightLost();

echo "All tests passed!";
?>