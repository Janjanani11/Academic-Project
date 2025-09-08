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

$message = ""; // Variable to store success or error message

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $description = $_POST["description"];
    $manufactureDate = $_POST["manufacture_date"];
    $expiryDate = $_POST["expiry_date"];
    $cost = $_POST["cost"];
    $quantity = $_POST["quantity"];

    // File upload handling
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["image"]["name"]);

    // Check if the file is an actual image
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check !== false) {
        // Move the uploaded file to the specified directory
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // Insert data into the database
            $sql = "INSERT INTO Products (Name, Description, ManufactureDate, ExpiryDate, Cost, Quantity, ImageURL)
                    VALUES ('$name', '$description', '$manufactureDate', '$expiryDate', '$cost', '$quantity', '$targetFile')";

            if ($conn->query($sql) === TRUE) {
                $message = "Product added successfully!";
                // Redirect to product.php after displaying the alert
                echo "<script>alert('$message'); window.location.href = 'admin_dashboard.php';</script>";
                exit(); // Stop further execution to prevent unwanted redirection
            } else {
                $message = "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            $message = "Error uploading file.";
        }
    } else {
        $message = "Invalid file format.";
    }
}

// Close the database connection
$conn->close();


// Use JavaScript to display a prompt box and redirect to admin_dashboard.php
echo "<script>alert('$message'); window.location.href = 'admin_dashboard.php';</script>";
?>
