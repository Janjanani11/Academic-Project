<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farm Visit Registration</title>
    <link rel="stylesheet" href="styles.css">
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
    </style>
</head>

<body align="center" bgcolor="red">
    <?php
    // Database connection parameters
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

    echo "<br><br><br>";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Validate and sanitize form data
        $institutionType = filter_input(INPUT_POST, 'institution', FILTER_SANITIZE_STRING);
        $institutionName = filter_input(INPUT_POST, 'institution_name', FILTER_SANITIZE_STRING);
        $institutionemail = filter_input(INPUT_POST, 'institution_email', FILTER_SANITIZE_STRING);
        $institutioncontact = filter_input(INPUT_POST, 'institution_contact', FILTER_SANITIZE_STRING);
        $numOfVisitors = filter_input(INPUT_POST, 'visitors_count', FILTER_VALIDATE_INT);
        $visitDate = filter_input(INPUT_POST, 'visit_date', FILTER_SANITIZE_STRING);
        $intention = filter_input(INPUT_POST, 'intention', FILTER_SANITIZE_STRING);
        $comments = filter_input(INPUT_POST, 'comments', FILTER_SANITIZE_STRING);

        // Check if there are existing registrations for the selected date
        $checkQuery = "SELECT * FROM farm_visit WHERE DATE(visit_date) = DATE('$visitDate')";
        $checkResult = $conn->query($checkQuery);

        // If registrations exist, display a prompt box with JavaScript
        if ($checkResult === false) {
            echo "<h2>Error checking existing registrations: " . $conn->error . "</h2>";
        } elseif ($checkResult->num_rows > 0) {
            echo "<script>alert('A registration already exists for the selected date.');</script>";
        } else {
            // If there are no existing registrations, proceed with registration
            // Prepare and execute SQL statement to insert data into the table
            $sql = "INSERT INTO farm_visit (institution, institution_name, visitors_count, visit_date, intention, comments, email, contactno) 
                    VALUES ('$institutionType', '$institutionName', $numOfVisitors, '$visitDate', '$intention', '$comments', '$institutionemail', '$institutioncontact')";

            if ($conn->query($sql) === TRUE) {
                echo "<h2>Registration successful. We will contact you shortly.</h2>";
            } else {
                echo "<h2>Error inserting registration: " . $conn->error . "</h2>";
            }
        }

        // Close the database connection
        $conn->close();
    } else {
        echo "<h2>Form submission error.</h2>";
    }
    ?>
</body>

</html>
