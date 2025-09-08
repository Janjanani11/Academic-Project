<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dealers in Specified Area</title>
    <style>
        /* Attractive Heading Style */
        h1 {
            color: blue;
            font-family: 'Roboto', sans-serif;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
            text-transform: uppercase;
            background: linear-gradient(to right, #28a745, #77d46a);
            -webkit-background-clip: text;
            padding: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Area list styling */
        .area-list {
            list-style-type: none;
            padding: 0;
            text-align: center;
        }

        .area-list-item {
            margin: 5px;
        }

        body {
            background: linear-gradient(to right, white, #4169E1);
        }
    </style>
</head>

<body>
  <?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Log the received data for debugging
file_put_contents('ajax_log.txt', print_r($_GET, true), FILE_APPEND);

$userLocation = isset($_GET['area']) ? $_GET['area'] : '';

// Fetch user coordinates from the 'madurai_areas' table based on the provided user location
$sqlGetUserCoordinates = "SELECT latitude, longitude FROM madurai_areas WHERE area_name LIKE '%$userLocation%'";
$resultUserCoordinates = $conn->query($sqlGetUserCoordinates);

if ($resultUserCoordinates && $resultUserCoordinates->num_rows > 0) {
    $rowUserCoordinates = $resultUserCoordinates->fetch_assoc();
    $userLatitude = $rowUserCoordinates['latitude'];
    $userLongitude = $rowUserCoordinates['longitude'];

    // Fetch areas within a 5 km radius from the 'madurai_areas' table
    $sqlGetNearbyAreas = "SELECT area_name, latitude, longitude FROM madurai_areas";
    $resultNearbyAreas = $conn->query($sqlGetNearbyAreas);

    $nearbyAreas = array();

    if ($resultNearbyAreas && $resultNearbyAreas->num_rows > 0) {
        while ($rowArea = $resultNearbyAreas->fetch_assoc()) {
            $areaLatitude = $rowArea['latitude'];
            $areaLongitude = $rowArea['longitude'];

            $distance = calculateDistance($userLatitude, $userLongitude, $areaLatitude, $areaLongitude);

            // Add area name to the array if within a 5 km radius
            if ($distance <= 2) {
                $nearbyAreas[] = $rowArea['area_name'];
            }
        }
    }

    if (!empty($nearbyAreas)) {
        echo "<h2>AREAS AROUND 5KM RADIUS OF $userLocation</h2>";
        echo "<ul>";
        foreach ($nearbyAreas as $areaName) {
            echo "<li>$areaName</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No areas found within a 5km radius of $userLocation</p>";
    }
} else {
    echo "<p>User location not found: $userLocation</p>";
}

$conn->close();

function calculateDistance($lat1, $lon1, $lat2, $lon2)
{
    $earthRadius = 6371; // Radius of the Earth in kilometers

    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    $a = sin($dLat / 2) * sin($dLat / 2) +
        cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
        sin($dLon / 2) * sin($dLon / 2);

    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    $distance = $earthRadius * $c; // Distance in kilometers

    return $distance;
}
?>


</body>

</html>
