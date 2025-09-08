<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Details</title>
<style>
       body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #2ecc71;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            text-align: center;
        }

        .container {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 80%;
            max-width: 400px;
        }

        h1 {
            color: #2ecc71;
            margin-bottom: 20px;
        }

        p {
            margin: 15px 0px;padding: 5px;
            color: white;font-size: 25px;
        }

        .success-icon {
            font-size: 60px;
            color: #2ecc71;
            margin-bottom: 20px;
        }

        .back-to-home {
            margin-top: 20px;
            text-decoration: none;
            color: #fff;
            background-color: #3498db;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .back-to-home:hover {
            background-color: #2980b9;
        }
    
    </style>
</head>

<body>
 <div class="container">
        <div class="success-icon">&#10004;</div>
        <h1>Payment Successful</h1>
        <p>Thank you for your payment. Your transaction was successful.</p>
        <!-- Add any additional information or instructions here -->
        <a href="wp2.php" class="back-to-home">Back to Home</a>
   </div>
 <?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$errors = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve data from the form
    $amount = $_POST['amount'];
    $payment_option = strtoupper($_POST['payment_option']);
    $seller_id = $_POST['seller_id'];
    $cow_id = $_POST['cow_id'];
    $installment_years = isset($_POST['installment_years']) ? $_POST['installment_years'] : null;

    // Additional data from the form
    $name = isset($_POST['name']) ? $_POST['name'] : "";
    $address = isset($_POST['address']) ? $_POST['address'] : "";
    $phone = isset($_POST['phone']) ? $_POST['phone'] : "";

    // Initialize $installment_amount
    $installment_amount = null;

    // Perform necessary payment processing logic here
    echo '<div class="payment-box">';
    echo "<h1>PAYMENT DETAILS</h1>";
    echo "<p><strong>Payment Option:</strong> " . $payment_option . "</p>";

    if ($payment_option === "FULL_PAYMENT") {
        // Display the amount for full payment
        echo "<p><strong>Amount Paid:</strong> $" . $amount . "</p>";

        // Additional logic for updating your database or other operations
    } elseif ($payment_option === "INSTALLMENT") {
        // Fetch installment_years from the installment_data table
        $fetchSql = "SELECT installment_years FROM installment_data WHERE cow_id = '$cow_id' AND seller_id = '$seller_id' LIMIT 1";
        $result = $conn->query($fetchSql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $installment_years_from_db = $row['installment_years'];

            // Use the fetched value to calculate the monthly installment amount
            $installment_amount = $amount / ($installment_years_from_db * 12);

            // Display the installment amount for the current month
            echo "<p><strong>Installment Amount for the Current Month:</strong> RS." . $installment_amount . "</p>";

            // Additional logic for updating your database or other operations

            // Retrieve data from the installment_data table
            $selectSql = "SELECT * FROM installment_data WHERE cow_id = '$cow_id' AND seller_id = '$seller_id'";
            $result = $conn->query($selectSql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    // Display the remaining balance for each installment ID
                    echo "<p><strong>NOTE YOUR ID FOR NEXT MONTH INSTALLMENT: </strong>{$row['id']}</P>";
                    echo "<p><strong>Remaining Balance </strong> RS." . ($amount - $installment_amount) . "</p>";
                }
            } else {
                // Remove or comment out this line
                // echo "No data found in the installment_data table.";
            }
        } else {
            echo "<p class='error-message'><strong>Error:</strong> Installment data not found</p>";
        }
    } else {
        // Invalid payment option
        echo "<p class='error-message'><strong>Error:</strong> Invalid Payment Option</p>";
    }

     echo '</div>'; // Close the payment-box

    // Include and use update_data.php
    include('update_data.php');
}

// Close the connection
$conn->close();
?>
<script>
    document.querySelector('.paymentButton').addEventListener('click', function () {
        var totalAmount = <?php echo json_encode($amount); ?>;
        var installmentAmount = <?php echo json_encode($installment_amount); ?>;
        var paymentOption = <?php echo json_encode($payment_option); ?>;
        var remainingBalance = totalAmount - installmentAmount;

        var paymentBox = document.querySelector('.payment-box');
        var messageBox = document.createElement('div');
        messageBox.classList.add('message-box');

        if (paymentOption === "FULL_PAYMENT") {
            // Show the Full Payment button
            document.querySelector('.fullPaymentButton').style.display = 'inline-block';

            // Handle the Full Payment button click
            document.querySelector('.fullPaymentButton').addEventListener('click', function () {
                messageBox.innerHTML = '<p class="success-message">Full Payment Successful!</p>' +
                    '<p>Amount: $' + totalAmount + '</p>' +
                    '<p>Payment Option: ' + paymentOption + '</p>' +
                    '<p>Remaining Balance: $0.00</p>';
                document.querySelector('.paymentButton').disabled = true;
            });
        } else if (paymentOption === "INSTALLMENT") {
            // Show the Installment Payment button
            document.querySelector('.installmentButton').style.display = 'inline-block';

            // Handle the Installment Payment button click
            document.querySelector('.installmentButton').addEventListener('click', function () {
                // Your existing code for handling installment payment goes here

                // Example: Display the monthly installment amount and remaining balance
                messageBox.innerHTML = '<p class="success-message">Payment Successful!</p>' +
                    '<p><strong>Total Amount:</strong> $' + totalAmount + '</p>' +
                    '<p><strong>Installment Amount for the Current Month:</strong> $' + installmentAmount + '</p>' +
                    '<p><strong>Payment Option:</strong> ' + paymentOption + '</p>' +
                    '<p><strong>Remaining Balance:</strong> $' + remainingBalance + '</p>';
            });
        } else {
            messageBox.innerHTML = '<p class="error-message">Invalid Payment Option</p>';
        }

        // Append the message box to the payment box
        paymentBox.appendChild(messageBox);
    });
</script>