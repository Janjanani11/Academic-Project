<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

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

        section {
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            width: 100%;
            box-sizing: border-box;
            text-align: center;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 8px;
            font-weight: bold;
            color: #2C3E50;
        }

        input {
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            width: 100%;
        }

        button {
            background-color: #3498db;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #2980b9;
        }

        .navigation-button {
            display: block;
            margin-top: 10px;
            color: #3498db;
            text-decoration: none;
            cursor: pointer;
        }

        .navigation-button:hover {
            text-decoration: underline;
        }

        /* Added styles for the messages */
        .message {
            margin-top: 10px;
            font-weight: bold;
            color: red;
        }

        .success-message {
            color: green;
        }
    </style>


    <script>
        // JavaScript function to display messages
        function displayMessage(message, success = false) {
            var messageElement = document.getElementById("login-message");
            messageElement.innerHTML = message;
            messageElement.style.color = success ? "green" : "red";
        }

        // JavaScript function to handle form submission
        async function handleLogin(event) {
            event.preventDefault();

            var username = document.getElementById("login_name").value;
            var password = document.getElementById("login_password").value;

            const response = await fetch('login2.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    'login_name': username,
                    'login_password': password,
                }),
            });

            const data = await response.json();

            if (data.success) {
                // Display success message
                displayMessage("Login Successfully \u2713", true);
                
                // Redirect to the desired page (e.g., wp2.php)
                window.location.href = 'wp2.php';
            } else {
                // Display error message
                displayMessage("Incorrect username or password. Please try again.");
            }
        }
    </script>
</head>

<body>
    <section>
        <!-- Admin and User Login Form -->
        <form method="post" action="login2.php" class="center-form" onsubmit="handleLogin(event)">
            <h2>Login</h2>
            <label for="login_name">User Name:</label>
            <input type="text" id="login_name" name="login_name" required>

            <label for="login_password">Password:</label>
            <input type="password" id="login_password" name="login_password" required>

            <button type="submit" name="login">Login</button>
            <!-- New button to go to the registration page -->
            <a href="register.php" class="navigation-button">New User? Register</a>

            <!-- Display messages -->
            <p id="login-message" class="message"></p>
        </form>
    </section>
</body>

</html>
