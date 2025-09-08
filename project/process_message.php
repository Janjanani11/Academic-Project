<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = $_POST['message'];

    // Handle file uploads with unique filenames
    $imagePath = uploadFile('image', 'uploads/images/');
    $videoPath = uploadFile('video', 'uploads/videos/');

    // Mark the message as an admin message
    $adminMessage = 1;

    // Save data to the database
    // Assuming you have a table named 'messages'
    $sql = "INSERT INTO messages (content, advertisement_image, advertisement_video) VALUES (?, ?, ?)";

    // Check for errors during prepare
    if ($stmt = $conn->prepare($sql)) {
        // Bind parameters
        $stmt->bind_param('sss', $message, $imagePath, $videoPath);
        
        // Execute statement and check for errors
        if ($stmt->execute()) {
            echo 'Message sent successfully.';
        } else {
            echo 'Error executing statement: ' . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        echo 'Error preparing statement: ' . $conn->error;
    }
}

function uploadFile($inputName, $uploadDir) {
    $targetDir = __DIR__ . '/' . $uploadDir;

    // Create the target directory if it doesn't exist
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $originalFileName = basename($_FILES[$inputName]['name']);
    $extension = pathinfo($originalFileName, PATHINFO_EXTENSION);

    // Generate a unique filename using timestamp and random component
    $uniqueFileName = time() . '_' . uniqid() . '.' . $extension;

    $targetFile = $targetDir . $uniqueFileName;

    // Check if the file was uploaded without errors
    if ($_FILES[$inputName]['error'] === UPLOAD_ERR_OK) {
        // Move the uploaded file to the destination directory
        if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $targetFile)) {
            return $uploadDir . $uniqueFileName;
        } else {
            return ''; // Return an empty string or handle the error accordingly
        }
    } else {
        return ''; // Return an empty string or handle the error accordingly
    }
}

// Close the database connection
$conn->close();
?>
