<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Approved Dealers</title>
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


        

body{

            background: linear-gradient(to right, white, #4169E1);
}
    </style>
</head>

<body >
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "mydb";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $dealerDetailsArray = getAllApprovedDealers($conn);

    if ($dealerDetailsArray) {
        echo "<h1>MEET OUR APPROVED DEALERS</h1>";
        echo "<div class='dealers-container'>";

        // Loop through the array and display each approved dealer details
        foreach ($dealerDetailsArray as $dealerDetails) {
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
        echo "</div>";
    } else {
        echo "No approved dealers found.";
    }

    function getAllApprovedDealers($conn)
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
    ?>
    <script>
        function contactDealer(dealerId) {
            // Implement the logic to contact the dealer as needed
            alert('Contacting dealer with ID ' + dealerId);
        }
    </script>
</body>

</html>
