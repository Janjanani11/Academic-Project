<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// User input
$userArea = $_GET['area'];

// Query specific area in Madurai
$queryArea = "SELECT firstname, latitude, longitude
              FROM dealership_data
              WHERE locationOfShop LIKE '%$userArea%'";
$resultArea = $conn->query($queryArea);

echo "<h2>Dealers in the specified area:</h2>";
if ($resultArea->num_rows > 0) {
    while ($rowArea = $resultArea->fetch_assoc()) {
        echo "Dealer Name: " . $rowArea['firstname'] . " - Latitude: " . $rowArea['latitude'] . " - Longitude: " . $rowArea['longitude'] . "<br>";
    }
} else {
    echo "No dealers found in the specified area.";
}

// Query nearby dealers within a 5 km radius (you can adjust the radius as needed)
$queryNearby = "SELECT firstname, latitude, longitude
                FROM dealership_data";
$resultNearby = $conn->query($queryNearby);

echo "<h2>All Dealers:</h2>";
if ($resultNearby->num_rows > 0) {
    while ($rowNearby = $resultNearby->fetch_assoc()) {
        echo "Dealer Name: " . $rowNearby['firstname'] . " - Latitude: " . $rowNearby['latitude'] . " - Longitude: " . $rowNearby['longitude'] . "<br>";
    }
} else {
    echo "No dealers found.";
}

// Close connection
$conn->close();
?>
