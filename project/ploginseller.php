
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

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emailFromForm = $_POST['doctorEmail'];
    $enteredVetLoginId = $_POST['doctorId'];

    // Validate the email and fetch the vet login ID and unique ID from the database
    $sql = "SELECT id, unique_id FROM cowsellers WHERE email = '$emailFromForm'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Doctor details found
        $row = $result->fetch_assoc();
        $uniqueIdFromDB = $row['unique_id'];
        $doctorId = $row['id'];
        if ($uniqueIdFromDB == $enteredVetLoginId) {
            // Store vet login details in the vet_logins table (customize this part based on your needs)
           
           // $sqlStoreLoginDetails = "INSERT INTO vet_logins (doctor_id, doctor_email, login_time) VALUES ('$enteredVetLoginId', '$emailFromForm', NOW())";
           // $conn->query($sqlStoreLoginDetails);
           
            // Redirect to the doctor's profile page
            header("Location: seller_dashboard.php?doctorId=$enteredVetLoginId&id=$doctorId");
            exit();
        } else {
            echo "<script>alert('Invalid Seller Login ID.');</script>";
        }
    } else {
        echo "<script>alert('Email ID not found.');</script>";
    }
}

// Close the connection
$conn->close();
?>