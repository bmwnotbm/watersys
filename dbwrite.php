<?php
include 'connect.php';

$api_key_value = "tPmAT5Ab3j7F9";

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $api_key = $_POST["api_key"];
    if($api_key == $api_key_value){

        $sensor   = $_POST["sensor"];
        $device   = $_POST["device"];
        $location = $_POST["location"];
        $category = $_POST["category"];
        $distance = $_POST["distance"];
        $level    = $_POST["level"];

        $sql = "INSERT INTO SensorData (sensor, device, location, category, distance, level)
                VALUES ('$sensor', '$device', '$location', '$category', '$distance', '$level')";

        if ($conn->query($sql) === TRUE) {
            echo "✅ Data Inserted OK";
        } else {
            echo "❌ Error: " . $conn->error;
        }

    } else {
        echo "⛔ API Key Invalid";
    }
} else {
    echo "⚠️ Only POST Allowed";
}

$conn->close();
?>

