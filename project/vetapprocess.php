
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$alt_phone = $_POST['alt_phone'];
$reason = isset($_POST['reason']) ? implode(', ', $_POST['reason']) : '';
$other_reason = isset($_POST['other_reason']) ? $_POST['other_reason'] : '';
$appointment_date = $_POST['appointment_date'];
$time_slot = $_POST['time_slot'];
$comments = $_POST['comments'];
$docid = $_POST['docid'];


// Check if the selected time slot is available
if (!isTimeSlotAvailable($conn, $appointment_date, $time_slot)) {
    echo "The selected time slot is not available. Please choose another time slot.";
} else {
    // Insert the appointment details into the database
    $sql = "INSERT INTO appointments (name, email, phone, alt_phone, reason, other_reason, appointment_date, time_slot, comments, docid)
            VALUES ('$name', '$email', '$phone', '$alt_phone', '$reason', '$other_reason', '$appointment_date', '$time_slot', '$comments', '$docid')";

    if ($conn->query($sql) === TRUE) {
        echo "Appointment booked successfully!!!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();

// Function to check if the selected time slot is available
function isTimeSlotAvailable($conn, $appointment_date, $time_slot) {
    $sql = "SELECT * FROM appointments WHERE appointment_date = '$appointment_date' AND time_slot = '$time_slot'";
    $result = $conn->query($sql);

    return $result->num_rows === 0;
}
?>