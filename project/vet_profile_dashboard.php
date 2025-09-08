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
 <style>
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

        .badge-circle {
            display: inline-block;
            width: 30px;
            height: 30px;
            line-height: 30px;
            text-align: center;
            border-radius: 50%;
            background-color: #007bff;
            color: #fff;
            font-size: 14px;
            margin-left: 5px;
        }

        h1 {
            color: #2c3e50;
        }
    </style>
</head>

<body>
              <b>  <h1 class="mt-4 mb-4">Welcome to the Vet Dashboard</h1>
    <div class="container-fluid">
        <div class="row">
          <div class="col-md-3 left-panel">
                <a onclick="toggleBox('vetprofile')"><span class="link-icon"><i class="fas fa-users"></i></span> My Profile</a>
                <a onclick="toggleBox('vetappointment')"><span class="link-icon"><i class="far fa-bell"></i></span> View Appointments</a>
               
            </div>


            <!-- Main content -->
            <div class="col-md-9 main-content">

<?php
$sqlUserLogins = "SELECT * FROM `doctors` where unique_id='".$_REQUEST['doctorId']."'";
$resultUserLogins = mysqli_query($conn,$sqlUserLogins);
while($row=mysqli_fetch_array($resultUserLogins))
{
extract($row);
}
//$userLogins = $resultUserLogins->fetch_assoc()['userLogins'];
?>

                <!-- Display user-related information -->
                <div class="box" id="vetprofile">
                    <!--<h3>Profile</span></h3>
                   

		
    <body>
	<form  method="post">
    <div class='edit-profile-container'>
    <h2>Edit Veterinarian Profile</h2>
    
	<table>
	<tr>
		<td>Name</td>
		<td><input type='text' name='name' value='<?=$name?>' required></td>

	</tr>
	<tr>
		<td>Email</td>
		<td><input type='email' name='email' value='<?=$email?>' required></td>

	</tr>
	<tr>
		<td>Phone</td>
		<td><input type='tel' name='phone' value='<?=$phone?>' pattern='[0-9]{10}' required></td>

	</tr>
	<tr>
		<td>Qualification</td>
		<td><input type='text' name='qualification' value='<?=$qualification?>' required></td>

	</tr>
	<tr>
		<td>Experience</td>
		<td><input type='text' name='experience' value='<?=$experience?>' required></td>

	</tr>
	<tr>
		<td>Specialization</td>
		<td><input type='text' name='specialization' value='<?=$specialization?>' required></td>

	</tr>
<tr>
<td colspan='2' ><center><input type='submit' name ='save' value='Save Changes'></center></td>
</tr>
	</table>
    
   
   
  
    </div>
<?php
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
//echo $sqlUpdateProfile;
    } else {
        echo "<script>alert('Error updating profile: " . $conn->error . "');</script>";
    }
//
//header("Location: vet_profile_dashboard.php?doctorId=$vetId");
           // exit();


echo "<meta http-equiv='refresh' content='0; url=vet_profile_dashboard.php?doctorId=".$vetId;

}

?>
    </body>

</form>


              

                <!-- ... Rest of your code ... -->


		<?php

//$userLogins = $resultUserLogins->fetch_assoc()['userLogins'];
?>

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
		$sqlUserLogins = "SELECT * FROM `appointments` ";
		$resultUserLogins = mysqli_query($conn,$sqlUserLogins);
		while($row=mysqli_fetch_array($resultUserLogins))
		{
		
		
		?>
		<tr>
		
<td><?=$row['name']?></td>
<td><?=$row['email']?></td>
<td><?=$row['phone']?></td>
<td><?=$row['reason']?></td>
<td><?=$row['appointment_date']?></td>
<td><?=$row['time_slot']?></td>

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