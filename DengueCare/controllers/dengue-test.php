<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once __DIR__ . "/../models/Customer.php";

if(!isset($_SESSION["id"]))
{
    header("Location: index.php");
    exit();
}

$status = "";
$message = "";

$selectedSymptoms = array();

// Dengue-related symptoms
$positiveSymptoms = array(
    "Fever",
    "Headache",
    "Body Pain",
    "Joint Pain",
    "Skin Rash",
    "Vomiting",
    "Severe Stomach Pain",
    "Continuous Vomiting",
    "Bleeding",
    "Difficulty Breathing",
    "Extreme Weakness"
);

// Other common symptoms
$negativeSymptoms = array(
    "Runny Nose",
    "Sneezing",
    "Sore Throat",
    "Mild Cough",
    "Nasal Congestion",
    "Mild Fatigue",
    "Loss of Appetite",
    "Mild Chills",
    "Watery Eyes"
);

$allowedSymptoms = array_merge(
    $positiveSymptoms,
    $negativeSymptoms
);

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $symptoms = isset($_POST["symptoms"])
        ? $_POST["symptoms"]
        : array();

    if(!is_array($symptoms))
    {
        $symptoms = array();
    }

    // Validate symptoms
    $symptoms = array_filter($symptoms, 'is_string');

    $selectedSymptoms = array_values(
        array_intersect($symptoms, $allowedSymptoms)
    );

    if(count($selectedSymptoms) == 0)
    {
        $message = "Please select at least one symptom.";
    }
    else
    {
        $selectedPositive = array_intersect(
            $selectedSymptoms,
            $positiveSymptoms
        );

        /*
           DEMO PROJECT CLASSIFICATION ONLY.
           This is not a medical diagnosis.
        */

        if(count($selectedPositive) > 0)
        {
            $status = "Positive";

            $message = "Positive demo screening result. Please consult a healthcare professional.";
        }
        else
        {
            $status = "Negative";

            $message = "Negative demo screening result. This does not rule out Dengue.";
        }

        // Save status in customers table
        $patient_id = $_SESSION["id"];

        $customer = new Customer($conn);
        $error = $customer->updateStatus($patient_id, $status);

        if($error == "")
        {
            $message .= " Result saved successfully.";
        }
        else
        {
            $message = $error;
        }
    }
}

require __DIR__ . "/../views/dengue-test.php";

?>
