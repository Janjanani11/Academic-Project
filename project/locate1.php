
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

// Fetch all rows from madurai_areas table
$queryFetchAreas = "SELECT area_name, latitude, longitude FROM madurai_areas";
$resultAreas = $conn->query($queryFetchAreas);

if ($resultAreas->num_rows > 0) {
    while ($rowArea = $resultAreas->fetch_assoc()) {
        $areaName = $rowArea['area_name'];
        $areaLatitude = $rowArea['latitude'];
        $areaLongitude = $rowArea['longitude'];

        // Update dealership_data table based on matches with madurai_areas
        $updateQuery = "UPDATE dealership_data SET latitude = ?, longitude = ? WHERE locationOfShop LIKE ?";
        $stmt = $conn->prepare($updateQuery);

        // Append '%' before and after area name to match locations containing the area name
        $likePattern = '%' . $areaName . '%';

        // Bind parameters
        $stmt->bind_param("dds", $areaLatitude, $areaLongitude, $likePattern);

        // Execute the update query
        $stmt->execute();

        // Close the prepared statement
        $stmt->close();

        echo "Updated location for shops in $areaName: Latitude=$areaLatitude, Longitude=$areaLongitude<br>";
    }
} else {
    echo "No areas found in madurai_areas table.";
}

// Close connection
$conn->close();
?>
