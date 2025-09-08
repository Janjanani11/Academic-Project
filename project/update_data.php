<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

// Create a new mysqli object for update_data.php
$connUpdate = new mysqli($servername, $username, $password, $dbname);

if ($connUpdate->connect_error) {
    die("Connection failed: " . $connUpdate->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cow_id = $_POST['cow_id'];
    $seller_id = $_POST['seller_id'];
    $amount = $_POST['amount'];
    $payment_option = strtoupper($_POST['payment_option']);

    if ($payment_option === "INSTALLMENT") {
        // Fetch installment_years from the installment_data table
        $fetchSql = "SELECT installment_years FROM installment_data WHERE cow_id = '$cow_id' AND seller_id = '$seller_id' LIMIT 1";
        $result = $connUpdate->query($fetchSql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $installment_years_from_db = $row['installment_years'];

            if ($installment_years_from_db > 0) {
                // Use the fetched value to calculate the monthly installment amount
                $installment_amount = $amount / ($installment_years_from_db * 12);
            } else {
                $response = array('success' => false, 'message' => 'Error: Installment years is not set properly.');
                echo json_encode($response);
                exit; // Stop further execution
            }
        } else {
            $response = array('success' => false, 'message' => 'Error: Installment data not found');
            echo json_encode($response);
            exit; // Stop further execution
        }
    } else {
        // If payment option is FULL_PAYMENT, do not display an error for installment_years being 0
        $installment_amount = 0;
    }

    $remaining_balance = $amount - $installment_amount;

    // Update the amount column in the installment_data table
    $updateSql = "UPDATE installment_data SET amt = ?, remaining_balance = ? WHERE cow_id = ? AND seller_id = ?";

    // Use prepared statement to prevent SQL injection
    $stmtUpdate = $connUpdate->prepare($updateSql);
    $stmtUpdate->bind_param("dddd", $installment_amount, $remaining_balance, $cow_id, $seller_id);

    if ($stmtUpdate->execute()) {
        // Do not display success message here
    } else {
        $response = array('success' => false, 'message' => 'Error updating record: ' . $stmtUpdate->error);
        echo json_encode($response);
    }

    // Close the prepared statement
    $stmtUpdate->close();
}

// Close the connection used in update_data.php
$connUpdate->close();
?>
