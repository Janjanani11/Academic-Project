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

// Fetch vet details for pre-filling the form
$vetId = $_GET['doctorId'];

$vetDetails = getVetDetails($conn, $vetId);

    // Display the edit profile form with pre-filled data
    echo "<!DOCTYPE html>";
    echo "<html lang='en'>";
    echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
    echo "<title>Edit Veterinarian Profile</title>";
    echo "<style>";
    echo "body {";
    echo "font-family: 'Arial', sans-serif;";
    echo "background-color: #f4f4f4;";
    echo "margin: 0;";
    echo "padding: 0;";
    echo "color: #333;";
    echo "display: flex;";
    echo "align-items: center;";
    echo "justify-content: center;";
    echo "height: 100vh;";
    echo "}";
    echo ".edit-profile-container {";
    echo "width: 80%;";
    echo "max-width: 500px;";
    echo "margin: auto;";
    echo "padding: 20px;";
    echo "background-color: #fff;";
    echo "border-radius: 10px;";
    echo "box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);";
    echo "}";
    echo "h2 {";
    echo "text-align: center;";
    echo "color: #008080;";
    echo "}";
    echo "label {";
    echo "display: block;";
    echo "margin-bottom: 8px;";
    echo "color: #555;";
    echo "}";
    echo "input {";
    echo "width: 100%;";
    echo "padding: 10px;";
    echo "margin-bottom: 15px;";
    echo "border: 1px solid #ddd;";
    echo "border-radius: 5px;";
    echo "box-sizing: border-box;";
    echo "}";
    echo "button {";
    echo "width: 100%;";
    echo "padding: 10px;";
    echo "border: none;";
    echo "border-radius: 5px;";
    echo "cursor: pointer;";
    echo "font-weight: bold;";
    echo "font-size: 15px;";
    echo "background-color: #008080;";
    echo "color: #fff;";
    echo "}";
    echo "button:hover {";
    echo "opacity: 0.8;";
    echo "}";
    echo "</style>";
    echo "</head>";
?>
    <body>
    <div class='edit-profile-container'>
    <h2>Edit Veterinarian Profile</h2>
    <form  method="post">
    <input type='hidden' name='vet_id' value='<?=$vetDetails['id']?>'>
    <label for='name'>Name:</label>
    <input type='text' name='name' value='<?=$vetDetails['name']?>' required>
    <label for='email'>Email:</label>
    <input type='email' name='email' value='<?=$vetDetails['email']?>' required>
    <label for='phone'>Phone:</label>
    <input type='tel' name='phone' value='<?=$vetDetails['phone']?>' pattern='[0-9]{10}' required>
    <label for='qualification'>Qualification:</label>
    <input type='text' name='qualification' value='<?=$vetDetails['qualification']?>' required>
    <label for='experience'>Experience:</label>
    <input type='text' name='experience' value='<?=$vetDetails['experience']?>' required>
   <label for='specialization'>Specialization:</label>
    <input type='text' name='specialization' value='<?=$vetDetails['specialization']?>' required>
    <input type='submit' name ='save' value='Save Changes'>
    </form>
    </div>
    </body>
    </html>
<?php
// Check if the form is submitted
if (isset($_POST['save'])) {



    $vetId = $_GET['doctorId'];
    $updatedName = $_POST['name'];
    $updatedEmail = $_POST['email'];
    $updatedPhone = $_POST['phone'];
    $updatedQualification = $_POST['qualification'];
    $updatedExperience = $_POST['experience'];
    $updatedSpecialization = $_POST['specialization'];

    $sqlUpdateProfile = "UPDATE doctors SET name='".$updatedName."', email='".$updatedEmail."', phone='".$updatedPhone."', qualification='".$updatedQualification."', experience='".$updatedExperience."', specialization='".$updatedSpecialization."' WHERE unique_id='".$vetId."'";

    if ($conn->query($sqlUpdateProfile) === TRUE) {
        echo "<script>alert('Profile updated successfully');</script>";
echo $sqlUpdateProfile;
    } else {
        echo "<script>alert('Error updating profile: " . $conn->error . "');</script>";
    }
header("Location: edit-profile.php?doctorId=$vetId");
            exit();
}





function getVetDetails($conn, $vetId)
{
    $sqlGetVetDetails = "SELECT * FROM doctors WHERE unique_id = '".$vetId."' ";
//echo $sqlGetVetDetails;
    $result = $conn->query($sqlGetVetDetails);

    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    } else {
        return false;
    }
}

// Close the connection
$conn->close();

?>
