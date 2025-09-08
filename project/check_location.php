<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$userArea = isset($_GET['area']) ? $_GET['area'] : '';

// Check if the user area matches any area in madurai_areas table
$areaCheckQuery = "SELECT * FROM madurai_areas WHERE area_name LIKE '%$userArea%'";
$areaCheckResult = $conn->query($areaCheckQuery);

if ($areaCheckResult && $areaCheckResult->num_rows > 0) {
    // User's area found in madurai_areas table
    echo 'found';
} else {
    // User's area not found in madurai_areas table
    echo 'not_found';
}

$conn->close();
?>
