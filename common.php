<?php
// Guard to prevent multiple inclusions
if (!defined('COMMON_PHP_INCLUDED')) {
    define('COMMON_PHP_INCLUDED', true); // Define a constant to prevent re-inclusion of this file

    // Constants for conversions and calculations
    define('POUND_TO_KILO_RATIO', 2.2); // Conversion ratio from pounds to kilograms
    define('CALORIES_IN_A_KILO', 7700); // Number of calories in one kilogram of fat

    /** Existing Functions (Updated with Rounding) **/

    // Online API Integration for converting kilograms to pounds
    function KilosToPoundsWebService($weightInKilos) {
        $apiKey = "23965a5f25msh686f92187ab8e2ap11d5fajsna38f937e4793"; // Your RapidAPI key
        // Construct the API URL for conversion
        $url = "https://unit-converter.p.rapidapi.com/convert?from=kg&to=lb&value=" . urlencode($weightInKilos);

        $ch = curl_init(); // Initialize cURL session
        curl_setopt($ch, CURLOPT_URL, $url); // Set the URL for the cURL request
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // Return the response as a string
        curl_setopt($ch, CURLOPT_HTTPHEADER, [ // Set the required headers
            "X-RapidAPI-Key: $apiKey",
            "X-RapidAPI-Host: unit-converter.p.rapidapi.com"
        ]);

        $response = curl_exec($ch); // Execute the cURL request
        if (curl_errno($ch)) { // Check for cURL errors
            curl_close($ch); // Close the cURL session
            return KilosToPounds($weightInKilos); // Fallback to local conversion if API fails
        }

        curl_close($ch); // Close the cURL session
        $data = json_decode($response, true); // Decode the JSON response
        // Return the result if available, otherwise fallback to local conversion
        return isset($data['result']) ? round(floatval($data['result']), 2) : KilosToPounds($weightInKilos);
    }

    // Online API Integration for converting pounds to kilograms
    function PoundsToKilosWebService($weightInPounds) {
        $apiKey = "23965a5f25msh686f92187ab8e2ap11d5fajsna38f937e4793"; // Your RapidAPI key
        // Construct the API URL for conversion
        $url = "https://unit-converter.p.rapidapi.com/convert?from=lb&to=kg&value=" . urlencode($weightInPounds);

        $ch = curl_init(); // Initialize cURL session
        curl_setopt($ch, CURLOPT_URL, $url); // Set the URL for the cURL request
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // Return the response as a string
        curl_setopt($ch, CURLOPT_HTTPHEADER, [ // Set the required headers
            "X-RapidAPI-Key: $apiKey",
            "X-RapidAPI-Host: unit-converter.p.rapidapi.com"
        ]);

        $response = curl_exec($ch); // Execute the cURL request
        if (curl_errno($ch)) { // Check for cURL errors
            curl_close($ch); // Close the cURL session
            return PoundsToKilos($weightInPounds); // Fallback to local conversion if API fails
        }

        curl_close($ch); // Close the cURL session
        $data = json_decode($response, true); // Decode the JSON response
        // Return the result if available, otherwise fallback to local conversion
        return isset($data['result']) ? round(floatval($data['result']), 2) : PoundsToKilos($weightInPounds);
    }

    // Online API for BMI calculation (using Fitness Calculator by API Ninjas as an example)
    function BMICalculatorWebService($weightInKilos, $heightInMeters) {
        $apiKey = "23965a5f25msh686f92187ab8e2ap11d5fajsna38f937e4793"; // Your RapidAPI key
        // Construct the API URL for BMI calculation
        $url = "https://fitness-calculator.p.rapidapi.com/bmi?weight=" . urlencode($weightInKilos) . "&height=" . urlencode($heightInMeters * 100); // Height in cm

        $ch = curl_init(); // Initialize cURL session
        curl_setopt($ch, CURLOPT_URL, $url); // Set the URL for the cURL request
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // Return the response as a string
        curl_setopt($ch, CURLOPT_HTTPHEADER, [ // Set the required headers
            "X-RapidAPI-Key: $apiKey",
            "X-RapidAPI-Host: fitness-calculator.p.rapidapi.com"
        ]);

        $response = curl_exec($ch); // Execute the cURL request
        if (curl_errno($ch)) { // Check for cURL errors
            curl_close($ch); // Close the cURL session
            return BMICalculator($weightInKilos, $heightInMeters); // Fallback to local calculation if API fails
        }

        curl_close($ch); // Close the cURL session
        $data = json_decode($response, true); // Decode the JSON response
        // Assuming API returns 'bmi' field; adjust based on actual API response
        return isset($data['bmi']) ? round(floatval($data['bmi']), 1) : BMICalculator($weightInKilos, $heightInMeters);
    }

    // Local BMI calculation function for weight in KG and height in meters
    function BMICalculator($weight, $height) {
        if ($height <= 0) return 0; // Return 0 if height is invalid
        return round($weight / ($height * $height), 1); // Calculate and return BMI
    }

    // Local BMI calculation function for weight in pounds
    function BMICalculatorWeightInPounds($weightInPounds, $heightInMeters) {
        // Convert pounds to kilograms first (1 pound = 0.45359237 kilograms)
        $weightInKg = $weightInPounds * 0.45359237;
        return BMICalculator($weightInKg, $heightInMeters); // Calculate BMI using local function
    }

    // Calculate calories burned based on weight, MET value, and time
    function CaloriesBurnedInCustomTime($weight, $met, $timeInMinutes) {
        // For weight in KG
        return round(($timeInMinutes * ($met * 3.5 * $weight)) / 200, 2); // Calculate and return calories burned
    }

    // Calculate calories burned for weight in pounds
    function CaloriesBurnedInCustomTimeLb($weightInPounds, $met, $timeInMinutes) {
        // Convert pounds to kilograms first (1 pound = 0.45359237 kilograms)
        $weightInKg = $weightInPounds * 0.45359237;
        return CaloriesBurnedInCustomTime($weightInKg, $met, $timeInMinutes); // Calculate calories burned using local function
    }

    // Calculate weight lost based on calories burned
    function WeightLostInCustomTime($caloriesBurned) {
        // 1 kg of fat = 7700 calories
        return round($caloriesBurned / 7700, 4); // Calculate and return weight lost in kg
    }

    // Calculate weight lost in pounds based on MET, weight, and time
    function WeightLostInPoundsInCustomTime($met, $weight, $timeInMinutes) {
        $weightInKg = $weight * 0.45359237; // Convert weight to kg
        $weightLostKg = WeightLostInKilosInCustomTime($met, $weightInKg, $timeInMinutes); // Calculate weight lost in kg
        return round($weightLostKg * 2.20462262185, 4); // Convert kg to pounds and return
    }

    // Convert kilograms to pounds
    function KilosToPounds($kilos) {
        // 1 kg = 2.20462262185 pounds
        return round($kilos * 2.20462262185, 2); // Return the converted weight
    }

    // Calculate weight lost in kilos based on MET, weight, and time
    function WeightLostInKilosInCustomTime($met, $weight, $timeInMinutes) {
        $caloriesBurned = CaloriesBurnedInCustomTime($weight, $met, $timeInMinutes); // Calculate calories burned
        return round($caloriesBurned / CALORIES_IN_A_KILO, 4); // Calculate and return weight lost in kg
    }

    // Convert pounds to kilograms
    function PoundsToKilos($pounds) {
        // 1 pound = 0.45359237 kilograms
        return round($pounds * 0.45359237, 2); // Return the converted weight
    }

    // Convert height from feet and inches to meters
    function FeetInchesToMeters($feet, $inches) {
        $totalInches = ($feet * 12) + $inches; // Calculate total inches
        return round($totalInches * 0.0254, 2); // Convert inches to meters and return
    }
}
?>