<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Process Details</title>
    <style>
              body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 100px;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            text-align: center;
        }

        container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 80%;
            margin-top: 20px;
        }

        h1, h2 {
            color: #3498db;
            margin-bottom: 20px;
        }

        p {
            margin: 8px 0;
        }

        img {
            max-width: 300px;
            max-height: 300px;
            margin-top: 10px;
        }

        .error-message {
            color: red;
            margin-top: 8px;
        }
        /* Add more styles as needed */
    </style>
</head>
<body>
<?php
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

// Fetch the last entered row from the installment_data table
$sql = "SELECT * FROM installment_data ORDER BY created_at DESC LIMIT 1";
$result = $conn->query($sql);

if (!$result) {
    // Output the SQL query and the error message
    echo "SQL Query: " . $sql . "<br>";
    echo "Error: " . $conn->error;
    die(); // Stop execution to examine the error
}

if ($result->num_rows > 0) {
    // Display the fetched data from installment_data
    echo "<h1>Payment Process Details</h1>";
    $row = $result->fetch_assoc();
    echo "<p>Name: " . $row['name'] . "</p>";
    echo "<p>Address: " . $row['address'] . "</p>";
    echo "<p>Phone: " . $row['phone'] . "</p>";
    echo "<p>Cow ID: " . $row['cow_id'] . "</p>";
    echo "<p>Seller ID: " . $row['seller_id'] . "</p>";
    echo "<p>Payment Option: " . $row['payment_option'] . "</p>";
    echo "<p>Installment Years: " . $row['installment_years'] . "</p>";

    // Fetch corresponding cow details from the cows table
    $cow_id = $row['cow_id'];
    $seller_id = $row['seller_id'];
    $cowSql = "SELECT * FROM cows WHERE ID = '$cow_id' AND seller_id = '$seller_id'";
    $cowResult = $conn->query($cowSql);

    if ($cowResult->num_rows > 0) {
        echo "<h2>Cow Details</h2>";
        $cowRow = $cowResult->fetch_assoc();
       // Display the cow image
        echo "<img src='" . $cowRow['cowImage'] . "' alt='Cow Image' style='max-width: 300px; max-height: 300px;'>";
   echo "<p>Cow Age: " . $cowRow['cowAge'] . "</p>";
        echo "<p>Cow Color: " . $cowRow['cowColor'] . "</p>";
        echo "<p>Milk Quantity: " . $cowRow['milkQuantity'] . "</p>";
        echo "<p>Cow Weight: " . $cowRow['cowWeight'] . "</p>";
        echo "<p>Cow Health Status: " . $cowRow['cowHealthStatus'] . "</p>";
        echo "<p>Amount: " . $cowRow['amount'] . "</p>";
// Display the "Proceed to Pay" button within a form
        echo "<form action='payment_process2.php' method='post'>";
        echo "<input type='hidden' name='amount' value='" . $cowRow['amount'] . "'>";
        echo "<input type='hidden' name='payment_option' value='" . $row['payment_option'] . "'>";
        echo "<input type='hidden' name='seller_id' value='" . $seller_id . "'>";
        echo "<input type='hidden' name='cow_id' value='" . $cow_id . "'>"; 
        echo "<button type='submit'>Proceed to Pay</button>";
        echo "</form>";

    } else {
        echo "<p>No cow details found.</p>";
    }
} else {
    echo "No data found.";
}

$conn->close();
?></body>