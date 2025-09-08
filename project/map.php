<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dealer Location Map</title>
  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <!-- Leaflet JavaScript -->
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <style>
    #map {
      height: 400px;
      width: 100%;
    }
  </style>
  <script>
    // Function to initialize the map
    function initMap() {
      // Replace these coordinates with the actual coordinates of your dealership
      var dealershipLocation = { lat: 13.0827, lon: 80.2707 };

      // Create a map centered at the dealership location
      var map = L.map('map').setView([dealershipLocation.lat, dealershipLocation.lon], 15);

      // Add OpenStreetMap as the base layer
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
      }).addTo(map);

      // Create a marker at the dealership location
      L.marker([dealershipLocation.lat, dealershipLocation.lon]).addTo(map)
        .bindPopup('Dealer Name: Your Dealer Name');
    }
  </script>
</head>
<body onload="initMap()">
  <!-- The map container -->
  <div id="map"></div>

  <?php
    // Database connection details
    $servername = "localhost";
    $username = "root";
    $password = ""; // Leave it empty as you don't have a password
    $dbname = "mydb";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }

    // Replace 'YourCity' with the actual city you are interested in
    $city = 'Madurai';

    // SQL query to retrieve shop details from the dealership_details table
    $sql = "SELECT shopName, locationOfShop, contactInformation FROM dealership_details WHERE locationOfShop = '$city'";
    $result = $conn->query($sql);

    // Display shop details
    if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        echo "<p>Shop Name: " . $row["shopName"] . "</p>";
        echo "<p>Location: " . $row["locationOfShop"] . "</p>";
        echo "<p>Contact Information: " . $row["contactInformation"] . "</p>";
      }
    } else {
      echo "<p>No results found for the location: $city</p>";
    }

    // Close connection
    $conn->close();
  ?>
</body>
</html>
