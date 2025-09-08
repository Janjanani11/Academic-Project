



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

$registrationWasSuccessful = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["register_user"])) {
    $name = $_POST["register_fname"];
    $username = $_POST["register_uname"];
    $email = $_POST["register_email"];
    $password = $_POST["register_password"];
    $contact = $_POST["register_contact"];

    $stmt = $conn->prepare("INSERT INTO users (fname, uname, email, password, contactno) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $username, $email, $password, $contact);

    if ($stmt->execute()) {
        $registrationWasSuccessful = true;
    } else {
        die("Error during registration. Please try again later.");
    }

    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to top, white, #4169E1);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }


        .center-form {
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            width: 100%;
            box-sizing: border-box;
            text-align: center;
        }

        input {
            width: 100%;
            padding: 10px;
            border: none;
            border-bottom: 2px solid black;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        button {
            background-color: #D6EAF3;
            color: red;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .navigation-button {
            display: block;
            margin-top: 10px;
            text-align: center;
            text-decoration: bold;
            color: red;
        }

        .landing-section {
            text-align: center;
            margin-top: 50px;
            box-shadow: inset 0 0 10px #000000;
            background-color: #D6EAF3;
            padding: 10px;
            border-radius: 1px;
        }
    </style>


    <!-- Add JavaScript for immediate error display -->
    <script>
        function validateUsername() {
            var usernameInput = document.getElementById("register_uname");
            var usernameError = document.getElementById("username_error");

            var registerButton = document.getElementById("register_button");

            var usernameValue = usernameInput.value.trim();

            // Check if the username is empty
            if (usernameValue.length === 0) {
                usernameError.innerHTML = "Please enter a username.";
                registerButton.disabled = true; // Disable the button
            } else {
                // Check if the username already exists (you may need to adjust the AJAX code)
                checkUsernameAvailability(usernameValue);
            }
        }

        function checkUsernameAvailability(username) {
            // You may need to use AJAX to check the availability on the server-side
            // For simplicity, I'll simulate the server check here (replace this with your actual logic)

            // Simulate an AJAX request (you may need to use XMLHttpRequest or fetch)
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "check_username_availability.php?username=" + encodeURIComponent(username), true);

            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    var response = JSON.parse(xhr.responseText);

                    var usernameError = document.getElementById("username_error");
                    var registerButton = document.getElementById("register_button");

                    if (response.available) {
                        usernameError.innerHTML = "";
                        // Check other fields and enable the button if they are valid
                        validateOtherFields(registerButton);
                    } else {
                        usernameError.innerHTML = "Username already exists. Please choose a different one.";
                        registerButton.disabled = true; // Disable the button
                    }
                }
            };

            xhr.send();
        }

        function validateOtherFields(registerButton) {
            var passwordInput = document.getElementById("register_password");
            var contactInput = document.getElementById("register_contact");
            var passwordError = document.getElementById("password_error");
            var contactError = document.getElementById("contact_error");

            var passwordValue = passwordInput.value;
            var contactValue = contactInput.value;

            // Password validation
            if (passwordValue.length !== 6 || isNaN(passwordValue)) {
                passwordError.innerHTML = "Please enter a valid 6-digit password";
                registerButton.disabled = true; // Disable the button
            } else {
                passwordError.innerHTML = "";
                // Contact number validation
                if (contactValue.length !== 10 || isNaN(contactValue)) {
                    contactError.innerHTML = "Please enter a valid 10-digit contact number";
                    registerButton.disabled = true; // Disable the button
                } else {
                    contactError.innerHTML = "";
                    // All fields are valid, enable the button
                    registerButton.disabled = false; // Enable the button
                }
            }
        }
    function validatePassword() {
    var passwordInput = document.getElementById("register_password");
    var passwordError = document.getElementById("password_error");
    var registerButton = document.getElementById("register_button");

    var passwordValue = passwordInput.value;

    // Check if the password is empty
    if (passwordValue.length === 0) {
        passwordError.innerHTML = ""; // Clear the error message
        registerButton.disabled = true; // Disable the button
    } else {
        // Check if the password is valid
        if (passwordValue.length !== 6 || isNaN(passwordValue)) {
            passwordError.innerHTML = "Please enter a valid 6-digit password";
            registerButton.disabled = true; // Disable the button
        } else {
            passwordError.innerHTML = ""; // Clear the error message
            registerButton.disabled = false; // Enable the button
        }
    }
}




        function validateContact() {
            var contactInput = document.getElementById("register_contact");
            var contactError = document.getElementById("contact_error");

            var contactValue = contactInput.value;
            if (contactValue.length !== 10 || isNaN(contactValue)) {
                contactError.innerHTML = "Please enter a valid 10-digit contact number";
            } else {
                contactError.innerHTML = "";
            }
        }

        function displaySuccessMessage() {
            console.log("Displaying success message");
            window.alert("\u2713 Successfully Registered!");
        }
    </script>


</head>





<body>
    <section class="landing-section">
 <form method="post" action="register.php" class="center-form">
            <h2 align="center">USER SIGN UP</h2>
            <label for="register_fname">Full Name:</label>
            <input type="text" id="register_fname" name="register_fname" required>

            <label for="register_uname">User Name:</label>
            <input type="text" id="register_uname" name="register_uname" oninput="validateUsername()" required>
            <p id="username_error" style="color: red; margin-top: 5px;"></p>

            <label for="register_email">Email:</label>
            <input type="email" id="register_email" name="register_email" required>

            <label for="register_password">Password:</label>
            <input type="text" placeholder="Enter your password" id="register_password" name="register_password"
                oninput="validatePassword()" required>
            <p id="password_error" style="color: red; margin-top: 5px;"></p>

            <label for="register_contact">Contact Number:</label>
            <input type="text" id="register_contact" name="register_contact" oninput="validateContact()" required>
            <p id="contact_error" style="color: red; margin-top: 5px;"></p>

            <center>
                <button type="submit" id="register_button" name="register_user" disabled>Register</button>
            </center>

            <!-- New button to go back to the login page -->
            <a href="login5.php" class="navigation-button">Already Registered? Login</a>
<!-- Display success message with tick icon upon successful registration -->
            <?php if ($registrationWasSuccessful): ?>
                <script>
                    console.log("Registration success detected");
                    displaySuccessMessage();

                    // Redirect to wp2.php after clicking "OK"
                    setTimeout(function () {
                        console.log("Redirecting to wp2.php");
                        window.location.href = 'wp2.php';
                    }, 1000); // Redirect after 3 seconds (adjust as needed)
                </script>
            <?php endif; ?>
        </form>
    </section>
</body>

</html>

<?php
$conn->close();
?>
           

            