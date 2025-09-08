<?php
header('Content-Type: application/json');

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

// Admin and User login process
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["login_name"]) && isset($_POST["login_password"])) {
    $loginName = $_POST["login_name"];
    $loginPassword = $_POST["login_password"];

    // Validate admin credentials
    $sqlAdmin = "SELECT * FROM admins WHERE username = '$loginName' AND password = '$loginPassword'";
    $resultAdmin = $conn->query($sqlAdmin);

    // Validate user credentials
    $sqlUser = "SELECT * FROM users WHERE uname = '$loginName' AND password = '$loginPassword'";
    $resultUser = $conn->query($sqlUser);

    if ($resultAdmin === false) {
        echo json_encode(['success' => false]);
    } elseif ($resultAdmin->num_rows > 0) {
        // Admin Login successful - Redirect to admin dashboard
        echo json_encode(['success' => true]);
    } elseif ($resultUser === false) {
        echo json_encode(['success' => false]);
    } elseif ($resultUser->num_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
}

// Close the connection when you're done
$conn->close();
?>
