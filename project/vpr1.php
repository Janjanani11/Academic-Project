<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize form data
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $qualification = filter_input(INPUT_POST, 'qualification', FILTER_SANITIZE_STRING);
    $experience = filter_input(INPUT_POST, 'experience', FILTER_VALIDATE_INT);
    $workedPlace = filter_input(INPUT_POST, 'worked_place', FILTER_SANITIZE_STRING);
    $experienceDocument = $_FILES['experience_document'] ?? null;
    $specialization = filter_input(INPUT_POST, 'specialization', FILTER_SANITIZE_STRING);
    $photo = $_FILES['photo'] ?? null;
    $signature = $_FILES['signature'] ?? null;
    $idProof = $_FILES['id_proof'] ?? null;

    // Basic validation
    if (empty($name) || empty($email) || empty($phone) || empty($qualification) || empty($specialization)) {
        echo "Please fill in all required fields.";
    } elseif ($experience < 0) {
        echo "Invalid experience.";
    } else {
        // Check if the admin has approved the registration
        $adminApproval = true;

        if ($adminApproval) {
            // Validate phone number (must have 10 digits)
            if (strlen($phone) !== 10 || !is_numeric($phone)) {
                echo "Invalid phone number. Please enter a valid 10-digit phone number.";
                exit;
            }
 // Validate if the email already exists
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "mydb";
            $conn = new mysqli($servername, $username, $password, $dbname);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $checkEmailQuery = "SELECT email FROM doctors WHERE email = '$email'";
            $result = $conn->query($checkEmailQuery);

            if ($result->num_rows > 0) {
                echo "<script>alert('Email ID already exists. Please use another email ID.');</script>";
                echo "<script>window.location.href='vr1.html';</script>";
                exit;
            }


    

            // Validate document uploads
            function validateFile($file, $allowedFormats) {
                if ($file && $file['error'] === 0) {
                    $fileName = $file['name'];
                    $fileTmpName = $file['tmp_name'];
                    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                    if (!in_array($fileExtension, $allowedFormats)) {
                        echo "Invalid file format. Please upload a file in PDF or image format.";
                        exit;
                    }
                } 
            }

            validateFile($experienceDocument, ['pdf', 'jpg', 'jpeg', 'png']);
            validateFile($photo, ['jpg', 'jpeg', 'png']);
            validateFile($signature, ['jpg', 'jpeg', 'png']);
            validateFile($idProof, ['pdf', 'jpg', 'jpeg', 'png']);

            // Database connection parameters
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "mydb"; // Replace with your actual database name

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Create directories if they don't exist
            $experienceDocumentDirectory = "uploads/experience_documents/";
            $photoDirectory = "uploads/photos/";
            $signatureDirectory = "uploads/signatures/";
            $idProofDirectory = "uploads/id_proofs/";

            if (!file_exists($experienceDocumentDirectory)) {
                mkdir($experienceDocumentDirectory, 0777, true);
            }

            if (!file_exists($photoDirectory)) {
                mkdir($photoDirectory, 0777, true);
            }

            if (!file_exists($signatureDirectory)) {
                mkdir($signatureDirectory, 0777, true);
            }

            if (!file_exists($idProofDirectory)) {
                mkdir($idProofDirectory, 0777, true);
            }

            // Upload document proof for experience
            if ($experienceDocument) {
                $experienceDocumentName = $experienceDocument['name'];
                $experienceDocumentTmpName = $experienceDocument['tmp_name'];
                $experienceDocumentPath = $experienceDocumentDirectory . $experienceDocumentName;
                move_uploaded_file($experienceDocumentTmpName, $experienceDocumentPath);
            }

            // Upload other documents
            function uploadDocument($file, $directory) {
                global $_FILES;
                if (!empty($_FILES[$file]['name'])) {
                    $fileName = $_FILES[$file]['name'];
                    $fileTmpName = $_FILES[$file]['tmp_name'];
                    $filePath = $directory . $fileName;
                    move_uploaded_file($fileTmpName, $filePath);
                    return $filePath;
                }
                return null;
            }

            $photoPath = uploadDocument('photo', $photoDirectory);
            $signaturePath = uploadDocument('signature', $signatureDirectory);
            $idProofPath = uploadDocument('id_proof', $idProofDirectory);

            // Insert data into the 'doctors' table
            $insertProfileSQL = "INSERT INTO doctors (name, email, phone, qualification, experience, worked_place, experience_document, specialization, photo, signature, id_proof) 
                                VALUES ('$name', '$email', '$phone', '$qualification', $experience, '$workedPlace', '$experienceDocumentPath', '$specialization', '$photoPath', '$signaturePath', '$idProofPath')";

            if ($conn->query($insertProfileSQL) === TRUE) {
                echo "Registration successful. Welcome, Dr. $name!";
            } else {
                echo "Error: " . $insertProfileSQL . "<br>" . $conn->error;
            }

            // Close the database connection
            $conn->close();
        } else {
            // The registration is not approved
            echo "Registration is pending approval from the admin.";
        }
    }
} else {
    echo "Form submission error.";
}
?>
