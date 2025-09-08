<?php
// Shared functions for updating admin and user information

// Function to update admin username and password in the admins table
function updateAdmin($username, $password) {
    $servername = "localhost";
    $db_username = "root";
    $db_password = "";
    $database = "mydb";

    $conn = new mysqli($servername, $db_username, $db_password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $updateQuery = "UPDATE admins SET password = ? WHERE username = ?";
    $stmt = $conn->prepare($updateQuery);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ss", $password, $username);

    if ($stmt->execute()) {
        echo "Admin information updated successfully!";
    } else {
        echo "Error updating admin information: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}

// Function to update user username and password in the users table
function updateUser($username, $password) {
    $servername = "localhost";
    $db_username = "root";
    $db_password = "";
    $database = "mydb";

    $conn = new mysqli($servername, $db_username, $db_password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $updateQuery = "UPDATE users SET password = ? WHERE uname = ?";
    $stmt = $conn->prepare($updateQuery);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ss", $password, $username);

    if ($stmt->execute()) {
        echo "User information updated successfully!";
    } else {
        echo "Error updating user information: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
