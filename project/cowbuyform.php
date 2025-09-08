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
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $cow_id = $_POST['cow_id'];
    $seller_id = $_POST['seller_id'];
    $payment_option = $_POST['payment_option'];
    $installment_years = isset($_POST['installment_years']) ? $_POST['installment_years'] : null;

    // Validate institution contact number
    $institutioncontact = $_POST['phone'];
    if (strlen($institutioncontact) != 10 || !ctype_digit($institutioncontact)) {
        $errors[] = "Invalid institution contact number. It must be exactly 10 digits.";
    }

    // Check if the combination of cow_id and seller_id already exists
    $checkSql = "SELECT COUNT(*) AS count FROM installment_data WHERE cow_id = '$cow_id' AND seller_id = '$seller_id'";
    $result = $conn->query($checkSql);
    $row = $result->fetch_assoc();
    $count = $row['count'];

    if ($count > 0) {
        $errors[] = "Cow ID and Seller ID combination already exists. Please enter a unique combination.";
    } else {
        // Check if the cow_id and seller_id combination exists in the cows table
        $checkCowsSql = "SELECT COUNT(*) AS cows_count FROM cows WHERE ID = '$cow_id' AND SELLER_ID = '$seller_id'";
        $cowsResult = $conn->query($checkCowsSql);
        $cowsRow = $cowsResult->fetch_assoc();
        $cowsCount = $cowsRow['cows_count'];

        if ($cowsCount == 0) {
            $errors[] = "There is no such cattle and their seller. Please enter the correct one.";
        } else {
            // Insert data into the installment_data table
            $insertSql = "INSERT INTO installment_data (name, address, phone, cow_id, seller_id, payment_option, installment_years, created_at)
                          VALUES ('$name', '$address', '$phone', '$cow_id', '$seller_id', '$payment_option', '$installment_years', CURRENT_TIMESTAMP)";

            if ($conn->query($insertSql) === TRUE) {
                header("Location: payment_process.php");
                exit();
            } else {
                $errors[] = "Error inserting data: " . $conn->error;
            }
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installment Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        select {
            height: 40px; /* Adjust the height for select dropdown */
        }

        input[type="submit"] {
            background-color: #3498db;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #2980b9;
        }

        .error-message {
            color: red;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<form id="installmentForm" method="post" action="cpf.php">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" required>

    <label for="address">Address:</label>
    <textarea id="address" name="address" required></textarea>

    <label for="phone">Phone Number:</label>
    <input type="tel" id="phone" name="phone" required>
    
    <?php if (!empty($errors)) : ?>
        <?php foreach ($errors as $error) : ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endforeach; ?>
    <?php endif; ?>

    <label for="seller_id">Seller ID:</label>
    <input type="number" id="seller_id" name="seller_id" required>

    <label for="cow_id">Cow ID:</label>
    <input type="number" id="cow_id" name="cow_id" required>

    <label for="payment_option">Payment Option:</label>
    <select id="payment_option" name="payment_option" required onchange="toggleInstallmentYearField()">
    <option value="" disabled selected>Select Payment Option</option>
    <option value="full_payment">Full Payment</option>
    <option value="installment">Installment</option>
</select>

    <div id="installmentYearField" style="display: none;">
        <label for="installment_years">Installment Years:</label>
        <select id="installment_years" name="installment_years" required>
  <option value="0"></option>
            <option value="1">1 Year</option>
            <option value="2">2 Years</option>
            <option value="3">3 Years</option>
        </select>
    </div>

    <input type="submit" value="Submit">
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        toggleInstallmentYearField(); // Call the function on page load
    });

    function toggleInstallmentYearField() {
        var paymentOption = document.getElementById('payment_option');
        var installmentYearField = document.getElementById('installmentYearField');

        if (paymentOption.value === 'installment') {
            installmentYearField.style.display = 'block';
        } else {
            installmentYearField.style.display = 'none';
        }
    }
</script>

</body>
</html>
