<?php
session_start(); // Start the session

// Check if the vet is logged in
if (!isset($_SESSION['loggedInDoctorId'])) {
    header("Location: login.php"); // Redirect to the login page if not logged in
    exit();
}

$loggedInDoctorId = $_SESSION['loggedInDoctorId'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Edit</title>
    <!-- Add your CSS styles and Bootstrap or other styling frameworks here -->
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <h1>Profile Edit</h1>
        <!-- Add your profile editing form or content here -->
    </div>
</body>

</html>
