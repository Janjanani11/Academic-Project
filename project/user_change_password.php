<?php
// Include the shared functions file
include 'shared_functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form submitted, process the data
    $newUserUsername = $_POST["newUserUsername"];
    $newUserPassword = $_POST["newUserPassword"];

    // Call the update function with user input
    updateUser($newUserUsername, $newUserPassword);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Change Password</title>
<script>
        function validatePassword() {
            var passwordInput = document.getElementById("newUserPassword");
            var passwordError = document.getElementById("password_error");

            var passwordValue = passwordInput.value;
            if (passwordValue.length !== 6 || isNaN(passwordValue)) {
                passwordError.innerHTML = "Please enter a valid 6-character password(it may be a letter or digits or special character)";
            } else {
                passwordError.innerHTML = "";
            }
        }
    </script>
</head>
<body>

<form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
    <h2>Change User Password</h2>
    <label for="newUserUsername">Username:</label>
    <input type="text" id="newUserUsername" name="newUserUsername" required>
    <br>

    <label for="newUserPassword">New Password:</label>
            <input type="text" placeholder="Enter 6 digit number" id="newUserPassword" name="newUserPassword" oninput="validatePassword()" required>
            <p id="password_error" style="color: red; margin-top: 5px;"></p>
<br>

    <input type="submit" value="Update Information">
</form>

</body>
</html>
