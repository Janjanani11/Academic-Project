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

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Assuming you have sanitized your inputs to prevent SQL injection
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $cow_id = $_POST['cow_id'];
    $seller_id = $_POST['seller_id'];
    $payment_option = $_POST['payment_option'];

    $installment_years = isset($_POST['installment_years']) ? $_POST['installment_years'] : null;

    // Check if the combination of cow_id and seller_id already exists
    $checkSql = "SELECT COUNT(*) AS count FROM installment_data WHERE cow_id = '$cow_id' AND seller_id = '$seller_id'";
    $result = $conn->query($checkSql);
    $row = $result->fetch_assoc();
    $count = $row['count'];

    if ($count > 0) {
        $error_message = "Cow ID and Seller ID combination already exists. Please enter a unique combination.";
        header("Location: cowbuyform.php?error=" . urlencode($error_message));
        exit();
    } else {
        // Check if the cow_id and seller_id combination exists in the cows table
        $checkCowsSql = "SELECT COUNT(*) AS cows_count FROM cows WHERE ID = '$cow_id' AND SELLER_ID = '$seller_id'";
        $cowsResult = $conn->query($checkCowsSql);
        $cowsRow = $cowsResult->fetch_assoc();
        $cowsCount = $cowsRow['cows_count'];

        if ($cowsCount == 0) {
            $error_message = "There is no such cattle and their seller. Please enter the correct one.";
            header("Location: cowbuyform.php?error=" . urlencode($error_message));
            exit();
        } else {
            // Insert data into the installment_data table
            $insertSql = "INSERT INTO installment_data (name, address, phone, cow_id, seller_id, payment_option, installment_years, created_at)
                          VALUES ('$name', '$address', '$phone', '$cow_id', '$seller_id', '$payment_option', '$installment_years', CURRENT_TIMESTAMP)";

            if ($conn->query($insertSql) === TRUE) {
                header("Location: payment_process.php");
                exit();
            } else {
                $error_message = "Error inserting data: " . $conn->error;
                header("Location: cowbuyform.php?error=" . urlencode($error_message));
                exit();
            }
        }
    }
}

$conn->close();
?>
