<?php
include 'locate1.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "mydb";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    }

    // Function for sanitizing input
    function sanitizeInput($input) {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES);
        return $input;
    }

    // Function for handling file uploads
    function handleFileUpload($inputName, $uploadDirectory) {
        $targetDirectory = __DIR__ . DIRECTORY_SEPARATOR . $uploadDirectory;

        if (!file_exists($targetDirectory) && !is_dir($targetDirectory)) {
            mkdir($targetDirectory, 0777, true);
        }

        $targetFile = $targetDirectory . DIRECTORY_SEPARATOR . uniqid() . '_' . basename($_FILES[$inputName]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        $check = isset($_FILES[$inputName]["tmp_name"]) ? getimagesize($_FILES[$inputName]["tmp_name"]) : false;
        if ($check === false) {
            echo "File is not an image.";
            $uploadOk = 0;
        }

        if (file_exists($targetFile)) {
            echo "Sorry, file already exists.";
            $uploadOk = 0;
        }

        if ($_FILES[$inputName]["size"] > 500000) {
            echo "Sorry, your file is too large.";
            $uploadOk = 0;
        }

        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            echo "Only JPG, JPEG, PNG & GIF files are allowed.";
            $uploadOk = 0;
        }

        if ($uploadOk == 0) {
            echo "Sorry, your file was not uploaded.";
        } else {
            if (move_uploaded_file($_FILES[$inputName]["tmp_name"], $targetFile)) {
                return $uploadDirectory . DIRECTORY_SEPARATOR . basename($targetFile);
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        }

        return null;
    }

    // Sanitize and handle file uploads
    $firstName = sanitizeInput($_POST['firstName']);
    $lastName = sanitizeInput($_POST['lastName']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $address = sanitizeInput($_POST['address']);
    $dob = sanitizeInput($_POST['dob']);
    $personalImagePath = handleFileUpload('personalImage', 'personal_images/');
    $signaturePath = handleFileUpload('signature', 'signatures/');
    $shopImagePath = handleFileUpload('shopImage', 'shop_images/');
    $locationOfShop = isset($_POST['locationOfShop']) ? sanitizeInput($_POST['locationOfShop']) : '';
    $shopType = isset($_POST['shopType']) ? sanitizeInput($_POST['shopType']) : '';
    $shopSize = isset($_POST['shopSize']) ? sanitizeInput($_POST['shopSize']) : '';
    $numFloors = isset($_POST['numFloors']) ? sanitizeInput($_POST['numFloors']) : '';
    $ownerName = isset($_POST['ownerName']) ? sanitizeInput($_POST['ownerName']) : '';
    $shopName = isset($_POST['shopName']) ? sanitizeInput($_POST['shopName']) : '';
    $contactInformation = isset($_POST['contactInformation']) ? sanitizeInput($_POST['contactInformation']) : '';
    $proofForShop = isset($_FILES['proofForShop']) ? handleFileUpload('proofForShop', 'proof_for_shop/') : '';

    $refrigerationDetails = isset($_POST['refrigerationDetails']) ? sanitizeInput($_POST['refrigerationDetails']) : '';
    $storageFacilities = isset($_POST['storageFacilities']) ? sanitizeInput($_POST['storageFacilities']) : '';
    $bankruptcy = isset($_POST['bankruptcy']) ? sanitizeInput($_POST['bankruptcy']) : '';
    $felony = isset($_POST['felony']) ? sanitizeInput($_POST['felony']) : '';
    $whyDealership = isset($_POST['whyDealership']) ? sanitizeInput($_POST['whyDealership']) : '';
    $hearingAboutOpportunity = isset($_POST['hearingAboutOpportunity']) ? sanitizeInput($_POST['hearingAboutOpportunity']) : '';

    // Use prepared statements to prevent SQL injection
  $stmt = $conn->prepare("INSERT INTO dealership_data(firstName, lastName, email, phone, address, dob, personalImage, signature, shopImage, locationOfShop, shopType, shopSize, numFloors, ownerName, shopName, contactInformation, proofForShop, refrigerationDetails, storageFacilities, bankruptcy, felony, whyDealership, hearingAboutOpportunity) VALUES (?, ?, ?, ?, ?, ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

if ($stmt) {
    $stmt->bind_param("sssssssssssssssssssssss", $firstName, $lastName, $email, $phone, $address, $dob, $personalImagePath, $signaturePath, $shopImagePath, $locationOfShop, $shopType, $shopSize, $numFloors, $ownerName, $shopName, $contactInformation, $proofForShop, $refrigerationDetails, $storageFacilities, $bankruptcy, $felony, $whyDealership, $hearingAboutOpportunity);

    if ($stmt->execute()) {
        echo "Form submitted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Error in prepared statement: " . $conn->error;
}

    $conn->close();
}
?>

