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

// Check if the vetId is set in the URL
if (isset($_GET['doctorId']) && isset($_GET['id'])) {
    $vetId = $_GET['doctorId'];
    $iid = $_GET['id'];

} else {
    // Handle appropriately if the vetId is not set (redirect or show an error)
    echo "<script>alert('Vet ID not provided.'); window.location.href = 'doclist.php';</script>";
}

// Function to fetch vet details
function getVetDetails($conn, $vetId)
{
    $sqlUserLogins = "SELECT * FROM `doctors` where unique_id='" . $vetId . "'";
    $resultUserLogins = mysqli_query($conn, $sqlUserLogins);
    return mysqli_fetch_assoc($resultUserLogins);
}

// Function to update vet profile
function updateVetProfile($conn, $vetId, $name, $email, $phone, $qualification, $experience, $specialization)
{
    $sqlUpdateProfile = "UPDATE doctors SET name='$name', email='$email', phone='$phone', qualification='$qualification', experience='$experience', specialization='$specialization' WHERE unique_id='$vetId'";
    return $conn->query($sqlUpdateProfile);
}

// Fetch vet details for the profile box
$vetDetails = getVetDetails($conn, $vetId);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save'])) {
        $updatedName = $_POST['name'];
        $updatedEmail = $_POST['email'];
        $updatedPhone = $_POST['phone'];
        $updatedQualification = $_POST['qualification'];
        $updatedExperience = $_POST['experience'];
        $updatedSpecialization = $_POST['specialization'];

        if (updateVetProfile($conn, $vetId, $updatedName, $updatedEmail, $updatedPhone, $updatedQualification, $updatedExperience, $updatedSpecialization)) {
            echo "<script>alert('Profile updated successfully');</script>";
            $vetDetails = getVetDetails($conn, $vetId); // Refresh vet details after update
        } else {
            echo "<script>alert('Error updating profile: " . $conn->error . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vet Dashboard</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
    <style>
        /* Your existing styles... */


   body {
            background: linear-gradient(to right, #6666FF, pink);
            color: #fff;
            padding: 20px;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container-fluid {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .left-panel {
            background-color: #000; /* Black background */
            padding: 20px;height: 850px; 
            border-radius: 15px 0 0 15px;
            color: white;
        }

        .left-panel a {
            display: block;
            cursor: pointer;
            text-decoration: none;
            font-size: 18px;color: white;
            margin: 20px 0; /* Adjust margin for spacing between links */
        }

        .left-panel a:hover {
            color: #2c3e50;
        }

        .main-content {
            background-color: white;
            padding: 30px;
            border-radius: 0 25px 15px 0;
        }

        .box {

            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
            display: none;
            color: black;
        }

        

        h1 {
            color: #2c3e50;
        }

        /* Additional styles for form */
        form {
            margin-top: 20px;
        }

        .edit-profile-container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
            color: black;
        }

        .edit-profile-container h2 {
            color: #2c3e50;
        }

        .edit-profile-container table {
            width: 100%;
        }

        .edit-profile-container table td {
            padding: 10px;
        }

        .edit-profile-container input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        .edit-profile-container input[type="submit"] {
            background-color: #3498db;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px;
            cursor: pointer;
        }

        .edit-profile-container input[type="submit"]:hover {
            background-color: #218838;
        }

        /* Additional styles for appointments table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
            color:brown;
            font-weight:bold;
        }

        th, td {
            padding: 15px;
            text-align: left;
            
        
        }

        th {
            background-color: #2c3e50;
            color: #fff;
        }
    </style>
</head>
<body>
    <h1 class="mt-4 mb-4"><i class="fas fa-user-md"></i> Welcome to the Vet Dashboard</h1>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 left-panel">
                <a onclick="toggleBox('vetprofile')"><span class="link-icon"><i class="fas fa-users"></i></span> My Profile</a>
                <a onclick="toggleBox('vetappointment')"><span class="link-icon"><i class="far fa-bell"></i></span> View Appointments</a>
            </div>

            <!-- Main content -->
            <div class="col-md-9 main-content">
                <!-- Display user-related information -->
                <div class="box" id="vetprofile">
    <h3>Profile</h3>
    <form method="post">
        <div class='edit-profile-container'>
            <h2>Edit Your Profile</h2>
            <table>
                <tr>
                    <td>Name</td>
                    <td><input type='text' name='name' value='<?= $vetDetails['name'] ?>' required></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><input type='email' name='email' value='<?= $vetDetails['email'] ?>' required></td>
                </tr>
                <tr>
                    <td>Phone</td>
                    <td><input type='tel' name='phone' value='<?= $vetDetails['phone'] ?>' pattern='[0-9]{10}' required></td>
                </tr>
                <tr>
                    <td>Qualification</td>
                    <td><input type='text' name='qualification' value='<?= $vetDetails['qualification'] ?>' required></td>
                </tr>
                <tr>
                    <td>Experience</td>
                    <td><input type='text' name='experience' value='<?= $vetDetails['experience'] ?>' required></td>
                </tr>
                <tr>
                    <td>Specialization</td>
                    <td><input type='text' name='specialization' value='<?= $vetDetails['specialization'] ?>' required></td>
                </tr>
                <tr>
                    <td colspan='2'><center><input type='submit' name='save' value='Save Changes'></center></td>
                </tr>
            </table>
        </div>
    </form>
</div>

<!-- Inside the 'vetappointment' box -->
<div class="box" id="vetappointment">
    <h2>Appointments</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Reason</th>
            <th>Appointment Date</th>
            <th>Time Slot</th>
        </tr>
        <?php
        $sqlAppointments = "SELECT * FROM `appointments`where docid='" . $iid . "'";
        $resultAppointments = mysqli_query($conn, $sqlAppointments);
        while ($row = mysqli_fetch_array($resultAppointments)) {
            ?>
            <tr>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['reason'] ?></td>
                <td><?= $row['appointment_date'] ?></td>
                <td><?= $row['time_slot'] ?></td>
            </tr>
        <?php
        }
        ?>
    </table>
</div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and Popper.js (required for Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        function toggleBox(boxId) {
            var boxes = document.getElementsByClassName("box");
            for (var i = 0; i < boxes.length; i++) {
                boxes[i].style.display = "none";
            }

            var box = document.getElementById(boxId);
            box.style.display = "block";
        }
    </script>
</body>

</html>