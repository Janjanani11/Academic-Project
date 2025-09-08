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

$vetLoginId = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emailFromForm = $_POST['email'];

    // Validate the email and fetch the vet login ID and status from the database
    $sql = "SELECT id, status FROM cowsellers WHERE email = '$emailFromForm'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Vet login details found
        $row = $result->fetch_assoc();
        $status = $row['status'];

        if ($status === 'approved') {
            // Generate a doctor ID (customize this part based on your needs)
            $vetLoginId = generateDoctorId($conn, $row['id']);
            echo "<script>alert('Seller Login ID: $vetLoginId \\nUse this ID to login as a vet and provide your service.');</script>";
        } elseif ($status === 'rejected') {
            echo "<script>alert('Sorry, you can't proceed as a Seller.');</script>";
        } else {
            echo "<script>alert('Please wait for approval.');</script>";
        }
    } else {
        echo "<script>alert('Email ID not found.');</script>";
    }
}

// Function to generate a unique ID for the approved vet
// Function to generate a unique ID for the approved vet and store it in the database
function generateDoctorId($conn, $vetId)
{
    // You can implement your own logic to generate a unique ID, for example:
    // Concatenate 'SID' with the vet's ID for simplicity
    $vetLoginId = 'SID' . $vetId;

    // Store the generated ID in the doctor table
    $updateIdQuery = "UPDATE cowsellers SET unique_id = '$vetLoginId' WHERE id = $vetId";
    $conn->query($updateIdQuery);

    return $vetLoginId;
}


// Close the connection
$conn->close();
?>
