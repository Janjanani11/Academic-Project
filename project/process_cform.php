<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb"; // Replace with your actual database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$response = array(); // Create an array to store the response data

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate form data (add appropriate validation)
    $cowAge = $_POST["cowAge"];
    $cowColor = $_POST["cowColor"];
    $cowBreed = $_POST["cowBreed"];
    $cowWeight = $_POST["cowWeight"];
    $cowBirthdate = $_POST["cowBirthdate"];
    $cowHealthStatus = $_POST["cowHealthStatus"];
    $cowDescription = $_POST["cowDescription"];
    $cowAmount = $_POST["cowAmount"];
    $milkQuantity = $_POST["milkQuantity"];
    $seller_id = $_POST["seller_id"];

    // Check if the seller_id exists in the cowsellers table using prepared statements
    $seller_check_sql = "SELECT id FROM cowsellers WHERE id = ?";
    $stmt = $conn->prepare($seller_check_sql);
    $stmt->bind_param("s", $seller_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 0) {
        // If seller_id does not exist, handle this case appropriately.
        $response['success'] = false;
        $response['message'] = "Error: Seller with ID $seller_id does not exist.";
    } else {
        // Check if a cow with the same details already exists for the seller
        $duplicate_check_sql = "SELECT id FROM cows WHERE seller_id = ? AND cowAge = ? AND cowColor = ? AND cowBreed = ? AND cowWeight = ? AND cowBirthdate = ? AND cowHealthStatus = ? AND cowDescription = ? AND amount = ? AND milkQuantity = ?";
        $stmt_duplicate = $conn->prepare($duplicate_check_sql);
        $stmt_duplicate->bind_param("ssssssssss", $seller_id, $cowAge, $cowColor, $cowBreed, $cowWeight, $cowBirthdate, $cowHealthStatus, $cowDescription, $cowAmount, $milkQuantity);
        $stmt_duplicate->execute();
        $stmt_duplicate->store_result();

        if ($stmt_duplicate->num_rows > 0) {
            // If a similar cow already exists for the seller, show an error
            $response['success'] = false;
            $response['message'] = "Error: Cow details already exist for this seller.";
        } else {
            // Handle file upload (add proper validation and unique filename generation)
            $targetDir = "uploads/";
            $targetFile = $targetDir . basename($_FILES["cowImage"]["name"]);
            move_uploaded_file($_FILES["cowImage"]["tmp_name"], $targetFile);

            // Add image file path, cow amount, and seller_id to the database using prepared statements
            $imagePath = $targetFile;

            $insert_sql = "INSERT INTO cows (seller_id, cowImage, cowAge, cowColor, cowBreed, cowWeight, cowBirthdate, cowHealthStatus, cowDescription, amount, milkQuantity)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_insert = $conn->prepare($insert_sql);
            $stmt_insert->bind_param("sssssssssss", $seller_id, $imagePath, $cowAge, $cowColor, $cowBreed, $cowWeight, $cowBirthdate, $cowHealthStatus, $cowDescription, $cowAmount, $milkQuantity);

            if ($stmt_insert->execute()) {
                $response['success'] = true;
                $response['message'] = "Cow details added successfully";
            } else {
                $response['success'] = false;
                $response['message'] = "Error adding cow details";
            }

            $stmt_insert->close();
        }

        $stmt_duplicate->close();
    }

    $stmt->close();
}

$conn->close();

// Send the JSON-encoded response back to the client
header('Content-Type: application/json');
echo json_encode($response);
?>