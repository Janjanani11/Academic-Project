<?php
// Include the shared functions file
include 'shared_functions.php';

// Initialize variables to avoid undefined index warnings
$newAdminUsername = "";
$newAdminPassword = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Process the form data
    $newAdminUsername = isset($_POST["newAdminUsername"]) ? $_POST["newAdminUsername"] : "";
    $newAdminPassword = isset($_POST["newAdminPassword"]) ? $_POST["newAdminPassword"] : "";

    // Call the update function with admin input
    updateAdmin($newAdminUsername, $newAdminPassword);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Change Password</title>
</head>

<body>
    <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
        <h2>Change Admin Password</h2><br>
        <label for="newAdminUsername">Username:</label><br><br>
        <input type="text" id="newAdminUsername" name="newAdminUsername" value="<?php echo htmlspecialchars($newAdminUsername); ?>" required>
        <br>

        <label for="newAdminPassword">New Password:</label><br><br>
        <input type="password" id="newAdminPassword" name="newAdminPassword" value="<?php echo htmlspecialchars($newAdminPassword); ?>" required>
        <br><br>

        <input type="submit" value="Update Information">
    </form>
</body>

</html>
