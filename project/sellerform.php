<?php
$registrationSuccessful = false;
$contactNumberError = "";
$fileUploadError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $full_name = $_POST["full_name"];
    $seller_photo = isset($_FILES["seller_photo"]) ? $_FILES["seller_photo"] : null;
    $address = $_POST["address"];
    $contact_number = $_POST["contact_number"];
    $email = $_POST["email"];
    $business_name = $_POST["business_name"];
    $seller_role = $_POST["seller_role"];
    $payment_method = $_POST["payment_method"];
    $business_license = $_POST["business_license"];

    // Use current date instead of the Date of Sale
    $current_date = date("Y-m-d");

    $certifications = isset($_FILES["certifications"]) ? $_FILES["certifications"] : null;

    // Validate phone number length
    if (strlen($contact_number) !== 10) {
        $contactNumberError = "Phone number must be 10 digits.";
    } else {
        // Validate image formats
        $allowed_image_formats = array("jpg", "jpeg", "png", "gif");
        $seller_photo_extension = $seller_photo ? strtolower(pathinfo($seller_photo["name"], PATHINFO_EXTENSION)) : null;
        $certifications_extension = $certifications ? strtolower(pathinfo($certifications["name"], PATHINFO_EXTENSION)) : null;

        if ($seller_photo && !in_array($seller_photo_extension, $allowed_image_formats)) {
            echo '<script>alert("Seller photo must be in image format (jpg, jpeg, png, gif).");</script>';
            exit();
        }

        if ($certifications && !in_array($certifications_extension, $allowed_image_formats)) {
            echo '<script>alert("Certifications must be in image format (jpg, jpeg, png, gif).");</script>';
            exit();
        }

        // Check if file is submitted without actual file upload
        if ($seller_photo && $seller_photo["error"] == UPLOAD_ERR_NO_FILE) {
            $fileUploadError = "Please upload a valid seller photo.";
        }
 // Validate if the email already exists
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "mydb";
            $conn = new mysqli($servername, $username, $password, $dbname);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $checkEmailQuery = "SELECT email FROM cowsellers WHERE email = '$email'";
            $result = $conn->query($checkEmailQuery);

            if ($result->num_rows > 0) {
                echo "<script>alert('Email ID already exists. Please use another email ID.');</script>";
                //echo "<script>window.location.href='vr1.html';</script>";
                exit;
            }



        // Process the data as needed (e.g., store it in a database)

        // Establish a database connection
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "mydb";

        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepare and execute SQL insert query
        $stmt = $conn->prepare("INSERT INTO CowSellers (full_name, seller_photo, address, contact_number, email, business_name, seller_role, payment_method, business_license, date_of_sale, certifications) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssssss", $full_name, $seller_photo_name, $address, $contact_number, $email, $business_name, $seller_role, $payment_method, $business_license, $current_date, $certifications_name);

        // Assign values to separate variables
        $seller_photo_name = $seller_photo ? $seller_photo["name"] : null;
        $certifications_name = $certifications ? $certifications["name"] : null;

        // Execute the query
        if ($stmt->execute()) {
            $registrationSuccessful = true;
        }

        // Close the statement and connection
        $stmt->close();
        $conn->close();
    }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cow Seller Form</title>
    <style>
         body {
           
            font-family: 'Arial', sans-serif;
            margin: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-container {
            background: linear-gradient(45deg, rgba(255, 255, 255, 0.8), rgba(211, 224, 234, 2));
            padding: 20px;
            border-radius: 25px;
            box-shadow: 0 0 20px rgba(0.7, 0.7, 0.7, 0.7);
            width: 900px;
            position: flex;
            margin-top: 170px;
            display: flex; /* Added flex display for positioning */
        }

        .form-container img {
            width: 400px; /* Adjust the width as needed */
            margin: 40px;
            height:700px;
            display:flex; /* Adjust the margin as needed */
            margin-top:15%;
        }

    label {
        display: block;
        margin-bottom: 8px;
        color: #9E00BB;
    }

    input, select {
        width:370px;
        padding: 10px;
        margin-bottom: 16px;
        border: 1px solid #bdc3c7;
        border-radius: 5px;
        background-color: #ecf0f1;
        color: #34495e;
        display: inline-block;
    }

    button {
        background-color: #3498db;
        color: #fff;
        padding: 12px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    button:hover {
        background-color: #2980b9;
    }
 h2 {
            text-align: center;
            font-size: 30px;
            text-transform: uppercase;
            margin-bottom: 20px;
            animation: blinkColorChange 2s infinite;
        }

        @keyframes blinkColorChange {
            0% {
                color: #9E00BB;
            }

            50% {
                color: #ff0000; /* Change color at 50% */
            }

            100% {
                color: #9E00BB;
            }
        }

        /* Reset button styles */
        button[type="reset"] {
            background-color: #e74c3c;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }

        button[type="reset"]:hover {
            background-color: #c0392b;
        }

    </style>
    <script>
        // JavaScript validation for contact number length
        function validateContactNumber() {
            var contactNumber = document.getElementById("contact_number").value;
            var contactNumberError = document.getElementById("contactNumberError");

            if (contactNumber.length !== 10) {
                contactNumberError.textContent = "Phone number must be 10 digits.";
                return false;
            } else {
                contactNumberError.textContent = "";
                return true;
            }
        }

        // Form submission validation
        function validateForm() {
            return validateContactNumber();
        }
    </script>
</head>

<body>
    <?php
    // Display success message only if registration is successful
    if ($registrationSuccessful) {
        echo '<script>alert("Registration successful!");</script>';
    }
    ?>
 <div class="form-container">
        <!-- GIF on the left side -->
        <img src="sell4.gif" alt="GIF Image">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
        <!-- Seller Information -->
        <?php if ($contactNumberError) : ?>
            <span style="color: red;"><?php echo $contactNumberError; ?></span><br>
        <?php endif; ?>

        <?php if ($fileUploadError) : ?>
            <span style="color: red;"><?php echo $fileUploadError; ?></span><br>
        <?php endif; ?>
        <h2 class="blink">WELCOME SELLER</h2>
        <label for="full_name">Full Name:</label>
        <input type="text" name="full_name" required><br>

        <label for="seller_photo">Photo:</label>
        <input type="file" name="seller_photo" accept="image/*" required><br>

        <label for="address">Address:</label>
        <input type="text" name="address" required><br>

        <label for="contact_number">Contact Number:</label>
        <input type="text" name="contact_number" id="contact_number" required oninput="validateContactNumber()">
        <span id="contactNumberError" style="color: red;"><?php echo $contactNumberError; ?></span><br>

        <label for="email">Email:</label>
        <input type="email" name="email" required><br>

        <label for="business_name">Business Name (if applicable):</label>
        <input type="text" name="business_name"><br>

        <label for="seller_role">Seller's Role:</label>
        <select name="seller_role">
            <option value="individual">Individual</option>
            <option value="farm">Farm</option>
            <option value="company">Company</option>
        </select><br>

        <!-- Payment and Transaction Information -->
        <label for="payment_method">Preferred Method of Payment:</label>
        <input type="text" name="payment_method"><br>

        <label for="business_license">Business License Number (if applicable):</label>
        <input type="text" name="business_license"><br>

        <!-- Additional Details -->
        <label for="certifications">Certifications (Image):</label>
        <input type="file" name="certifications" accept="image/*"><br>

        <!-- Submit Button -->
        <button type="submit">Submit</button>
        <button type="reset">Reset</button>
    </form>
</div>
</body>

</html>