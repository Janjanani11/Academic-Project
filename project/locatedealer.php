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

        /* Flex container for dealers */
        .dealers-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            margin: 20px;
        }

        /* Circular card styling for dealer details */
        .dealer-card {
            max-width: 320px;
            margin: 20px;
            padding: 20px;
            border-radius: 20%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: white;
            text-align: left;
            font-weight: bold;
            align-items: center;
        }

        .dealer-card h2 {
            color: black;
        }

        .dealer-card p {
            margin: 10px 0;
        }

        .photo-card {
            max-width: 150px;
            margin: 0 auto;
            border-radius: 20%;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0.8, 0, 0, 0.8);
        }

        .photo-card img {
            width: 100%;
            height: 180px;
            border-radius: 5%;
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

    $userArea = isset($_GET['area']) ? $_GET['area'] : '';
    $dealerDetailsArray = getDealersInSpecifiedArea($conn, $userArea);

    if ($dealerDetailsArray) {
        echo "<h1>DEALERS IN SPECIFIED AREA: $userArea</h1>";
        echo "<div class='dealers-container'>";

        // Loop through the array and display each dealer details
        foreach ($dealerDetailsArray as $dealerDetails) {
            displayDealerCard($dealerDetails);
        }
        echo "</div>";
    } else {
        // No dealers found in the specified user location
        $userLatitude = 0;
        $userLongitude = 0;

        // Check if the user area matches any area in madurai_areas table
        $areaCheckQuery = "SELECT * FROM madurai_areas WHERE area_name = '$userArea'";
        $areaCheckResult = $conn->query($areaCheckQuery);

        if ($areaCheckResult && $areaCheckResult->num_rows > 0) {
            $areaData = $areaCheckResult->fetch_assoc();
            $userLatitude = $areaData['latitude'];
            $userLongitude = $areaData['longitude'];
        }

        // Fetch nearby dealers within 5km radius
        $nearbyDealersArray = getDealersWithinRadius($conn, $userLatitude, $userLongitude);

        if ($nearbyDealersArray) {
            // Display dealers within a 5km radius
            echo "<h1>DEALERS WITHIN 5KM RADIUS</h1>";
            echo "<div class='dealers-container'>";
            foreach ($nearbyDealersArray as $dealerDetails) {
                displayDealerCard($dealerDetails);
            }
            echo "</div>";
        } else {
            // No dealers found within 5km radius, display all available dealers
            $allDealersArray = getAllDealers($conn);
            if ($allDealersArray) {
                echo "<h1> AVAILABLE DEALERS</h1>";
                echo "<div class='dealers-container'>";
                foreach ($allDealersArray as $dealerDetails) {
                    displayDealerCard($dealerDetails);
                }
                echo "</div>";
            } else {
                echo "No dealers found.";
            }
        }
    }

    function getDealersInSpecifiedArea($conn, $userArea)
    {
        $sqlGetDealers = "SELECT * FROM dealership_data WHERE added_status = 'added' AND locationOfShop LIKE '%$userArea%'";
        $result = $conn->query($sqlGetDealers);

        $dealerDetailsArray = array();

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $dealerDetailsArray[] = $row;
            }
        }

        return $dealerDetailsArray;
    }

    function getDealersWithinRadius($conn, $userLatitude, $userLongitude)
    {
        $sqlGetAllDealers = "SELECT * FROM dealership_data WHERE added_status = 'added'";
        $result = $conn->query($sqlGetAllDealers);

        $dealerDetailsArray = array();

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $dealerLatitude = $row['latitude'];
                $dealerLongitude = $row['longitude'];

                $distance = calculateDistance($userLatitude, $userLongitude, $dealerLatitude, $dealerLongitude);

                // Add dealer to the array if within a 5km radius
                if ($distance <= 5) {
                    $dealerDetailsArray[] = $row;
                }
            }
        }

        return $dealerDetailsArray;
    }

    function getAllDealers($conn)
    {
        $sqlGetAllDealers = "SELECT * FROM dealership_data WHERE added_status = 'added'";
        $result = $conn->query($sqlGetAllDealers);

        $dealerDetailsArray = array();

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $dealerDetailsArray[] = $row;
            }
        }

        return $dealerDetailsArray;
    }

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

    function displayDealerCard($dealerDetails)
    {
        echo "<div class='dealer-card'>";
        // Display photo in a circular card
        echo "<div class='photo-card'>";
        echo "<img src='{$dealerDetails['personalImage']}' alt='Dealer Photo' align='middle'>";
        echo "</div>";

        echo "<p>ID: {$dealerDetails['id']}</p>";
        echo "<p>Name: {$dealerDetails['firstName']}</p>";
        echo "<p>Email: {$dealerDetails['email']}</p>";
        echo "<p>Phone: {$dealerDetails['phone']}</p>";
        echo "<p>Locations: {$dealerDetails['locationOfShop']}</p>";

        echo "</div>";
    }
    ?>
    
</body>

</html>
