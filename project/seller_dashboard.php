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

// Assume you have a session or some method to identify the seller (replace 'seller_id' with your actual identifier)
//$sellerId = $_SESSION['seller_id'];

// Fetch seller information from the database
$sqlSellerInfo = "SELECT * FROM cowsellers WHERE unique_id = '" . $_REQUEST['doctorId'] . "'";
$resultSellerInfo = mysqli_query($conn, $sqlSellerInfo);

if ($resultSellerInfo && $rowSellerInfo = mysqli_fetch_assoc($resultSellerInfo)) {
    extract($rowSellerInfo);  $sellerId = $rowSellerInfo['id'];
} else {
    // Handle error, redirect, or display a message if seller information is not found
    header("Location: sellerlogin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
<?php
    if (isset($_POST['save'])) {
        $sellerId = $_GET['doctorId'];
        $updatedName = $_POST['full_name'];
        $updatedEmail = $_POST['email'];
        $updatedPhone = $_POST['contact_number'];
        $updatedBusinessName = $_POST['business_name'];

        $sqlUpdateProfile = "UPDATE cowsellers SET full_name='$updatedName', email='$updatedEmail', contact_number='$updatedPhone', business_name='$updatedBusinessName' WHERE unique_id='$sellerId'";
        if ($conn->query($sqlUpdateProfile) === TRUE) {

            // Disable caching
            header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
            header("Cache-Control: post-check=0, pre-check=0", false);
            header("Pragma: no-cache");
            echo "<script>alert('Profile updated successfully');</script>";
            header("Location: seller_dashboard.php?doctorId=$sellerId");
            exit();
        } else {
            echo "<script>alert('Error updating profile: " . $conn->error . "');</script>";
        }
    }
    ?>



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
            display: flex; /* Use flex container */
        }

        .left-panel {
            background-color: #000;
            padding: 20px;
            height: 1500px;
            border-radius: 15px 0 0 15px;
            color: white;
            width: 20%; /* Set a fixed width for the left panel */
        }

        .left-panel a {
            display: block;
            cursor: pointer;
            text-decoration: none;
            font-size: 18px;
            color: white;
            margin: 20px 0;
        }

        .left-panel a:hover {
            color: #2c3e50;
        }

        .main-content {
            background-color: white;
            padding: 30px;
            border-radius: 0 25px 15px 0;
            flex-grow: 1; /* Allow the main content to grow and take remaining space */
        }

        .box {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding-left: 90px;
            margin-bottom: 20px;
            display: none;
            color: black;
        }

        h1 {
            color: #2c3e50;
            position: relative;
        }

        /* Add these styles to your existing CSS */

        /* Profile Container Styles */
        .profile-container {
            margin-top: 20px;
        }

        .profile-container table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .profile-container td {
            padding: 30px;
            border-bottom: 1px solid #ddd;
        }

        .profile-container td label {
            font-weight: bold;
            color: #3498db;
        }

        .profile-container td span {
            color: #555;
            font-style: italic;
        }

        .profile-container td:first-child {
            width: 30%;
        }

        .profile-container td:last-child {
            text-align: left;
        }

        /* Edit Profile Container Styles */
        .edit-profile-container {
            max-width: 500px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            font-weight: bold;
        }

        .edit-profile-container h2 {
            color: #3498db;
            margin-bottom: 20px;
            margin-top: 20px;
        }

        .edit-profile-container table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 50px;
        }

        .edit-profile-container td {
            padding: 15px;
        }

        .edit-profile-container input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .edit-profile-container button {
            background-color: #3498db;
            color: #fff;
            padding: 12px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        .edit-profile-container button:hover {
            background-color: #2980b9;
        }

        #addcattleform h2 {
            color: #3498db;
            margin-bottom: 20px;
        }

        #addcattleform label {
            display: block;
            margin-bottom: 8px;
            color: #9E00BB;
            font-weight: bold;
        }

        #addcattleform input,
        #addcattleform select,
        #addcattleform textarea {
            width: 500px;
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #bdc3c7;
            border-radius: 5px;
            background-color: #ecf0f1;
            color: #34495e;
        }

        #addcattleform button {
            background-color: #3498db;
            color: #fff;
            padding: 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        #addcattleform button:hover {
            background-color: #2980b9;
        }
    </style>
</head>

<body>
    <h1 class="mt-4 mb-4"> <i class="fas fa-user"></i>WELCOME CATTLE SELLER </h1>

    <div class="container-fluid">
        <div class="left-panel">
            <a onclick="toggleBox('sellerprofile')"><span class="link-icon"><i class="fas fa-users"></i></span> My Profile</a>
<a onclick="toggleBox('editprofile')"><span class="link-icon"><i class="fas fa-user"></i></span> Edit Profile</a>
<a onclick="toggleBox('addcattleform')"><span class="link-icon"><i class="fas fa-plus"></i></span> Add Cattle</a>
<a onclick="toggleBox('addedcattle')"><span class="link-icon"><i class="fas fa-list"></i></span> Added Cattle</a>

        </div>
        <div class="main-content">

            <!-- Seller Profile -->
            <div class="box" id="sellerprofile">
                <h2>My Profile</h2>
                <div class="profile-container">
                    <table>
                        <tr>
                            <td><label>Name:</label></td>
                            <td><?= $full_name ?></td>
                        </tr>
                        <tr>
                            <td><label>Email:</label></td>
                            <td><?= $email ?></td>
                        </tr>
                        <tr>
                            <td><label>Phone:</label></td>
                            <td><?= $contact_number ?></td>
                        </tr>
                        <tr>
                            <td><label>Business Name:</label></td>
                            <td><?= $business_name ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Edit Seller Profile -->
            <div class="box" id="editprofile">
                <h2 align="center">EDIT YOUR PROFILE</h2>
                <div class="edit-profile-container">
                    <form method="post">
                        <table>
                            <tr>
                                <td>Name</td>
                                <td><input type="text" name="full_name" value="<?= $full_name ?>" required></td>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <td><input type="email" name="email" value="<?= $email ?>" required></td>
                            </tr>
                            <tr>
                                <td>Phone</td>
                                <td><input type="tel" name="contact_number" value="<?= $contact_number ?>"
                                        pattern="[0-9]{10}" required></td>
                            </tr>
                            <tr>
                                <td>Business Name</td>
                                <td><input type="text" name="business_name" value="<?= $business_name ?>" required></td>
                            </tr>
                            <tr>
                                <td colspan="2"><button type="submit" name="save">Update Profile</button></td>
                            </tr>
                        </table>
                    </form>
                </div>
            </div>
<!-- Display Added Cattle -->
<div class="box" id="addedcattle">
    <h2>Added Cattle</h2>
    <?php
    // Fetch added cattle information from the database
    $sqlCattleInfo = "SELECT * FROM cows WHERE seller_id = '$sellerId'";
    $resultCattleInfo = mysqli_query($conn, $sqlCattleInfo);

    if ($resultCattleInfo && mysqli_num_rows($resultCattleInfo) > 0) {
        echo '<table class="table table-striped">';
        echo '<thead>';
        echo '<tr>';
        echo '<th scope="col">Cattle ID</th>';
        echo '<th scope="col">Image</th>';
        echo '<th scope="col">Age</th>';
        echo '<th scope="col">Color</th>';
        echo '<th scope="col">Breed</th>';
        echo '<th scope="col">Milk Quantity</th>';
        echo '<th scope="col">Weight</th>';
        echo '<th scope="col">Birthdate</th>';
        echo '<th scope="col">Health Status</th>';
        echo '<th scope="col">Description</th>';
        echo '<th scope="col">Amount</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';
        while ($rowCattleInfo = mysqli_fetch_assoc($resultCattleInfo)) {
            echo '<tr>';
            echo '<td>' . $rowCattleInfo['id'] . '</td>';
            echo '<td><img src="' . $rowCattleInfo['cowImage'] . '" alt="Cattle Image" style="max-width: 100px; max-height: 100px;"></td>';
            echo '<td>' . $rowCattleInfo['cowAge'] . '</td>';
            echo '<td>' . $rowCattleInfo['cowColor'] . '</td>';
            echo '<td>' . $rowCattleInfo['cowBreed'] . '</td>';
            echo '<td>' . $rowCattleInfo['milkQuantity'] . '</td>';
            echo '<td>' . $rowCattleInfo['cowWeight'] . '</td>';
            echo '<td>' . $rowCattleInfo['cowBirthdate'] . '</td>';
            echo '<td>' . $rowCattleInfo['cowHealthStatus'] . '</td>';
            echo '<td>' . $rowCattleInfo['cowDescription'] . '</td>';
            echo '<td>' . $rowCattleInfo['amount'] . '</td>';
            echo '</tr>';
        }
        echo '</tbody>';
        echo '</table>';
    } else {
        echo '<p>No cattle added yet.</p>';
    }
    ?>
</div>


<div class="box" id="addcattleform">
               <h2>Add Cattle</h2>
            <form id="cowForm" action="process_cform.php" method="post" enctype="multipart/form-data">
        <!-- Removed Cow Name field -->
<label for="seller_id">Seller ID:</label>
        <input type="text" id="seller_id" name="seller_id" placeholder="eg:xx[Sxx]" required>

        <label for="cowAge">Cattle Age:</label>
        <input type="text" id="cowAge" name="cowAge">

        <label for="cowColor">Cattle Color:</label>
        <input type="text" id="cowColor" name="cowColor">

        <label for="cowBreed">Cattle Breed:</label>
        <input type="text" id="cowBreed" name="cowBreed" required>

        <label for="cowWeight">Cattle Weight:</label>
        <input type="text" id="cowWeight" name="cowWeight">

        <label for="cowBirthdate">Cattle Birthdate:</label>
        <input type="date" id="cowBirthdate" name="cowBirthdate">

        <label for="cowHealthStatus">Health Status:</label>
        <select id="cowHealthStatus" name="cowHealthStatus">
            <option value="" disabled selected>Select health status</option>
            <option value="Healthy">Healthy</option>
            <option value="Sick">Sick</option>
            <option value="Under Treatment">Under Treatment</option>
        </select>
<label for="milkQuantity">Milk Quantity per Day:</label>
<input type="text" id="milkQuantity" name="milkQuantity">

        
        <label for="cowAmount">Cattle Amount:</label>
        <input type="text" id="cowAmount" name="cowAmount" required>

        <label for="cowImage">Cattle Image:</label>
        <input type="file" id="cowImage" name="cowImage" accept="image/*">
<label for="cowDescription">Cattle Description:</label>
        <textarea id="cowDescription" name="cowDescription" rows="5" cols="70"></textarea>

        <button type="submit" name="savecattle">Add Cattle</button>
    </form>
       </div>
</div>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['savecattle'])) {
    $file_name = $_FILES['cowImage']['name'];

    if (strlen($file_name) > 0) {
        $file_name1 = $file_name;

        $sqlUpdatecattle = "INSERT INTO `cows` SET 
            `seller_id`='{$_POST['seller_id']}',
            `cowAge`='{$_POST['cowAge']}',
            `cowColor`='{$_POST['cowColor']}',
            `cowBreed`='{$_POST['cowBreed']}',
            `cowWeight`='{$_POST['cowWeight']}',
            `cowBirthdate`='{$_POST['cowBirthdate']}',
            `cowHealthStatus`='{$_POST['cowHealthStatus']}',
            `milkQuantity`='{$_POST['milkQuantity']}',
            `cowAmount`='{$_POST['cowAmount']}',
            `cowImage`='$file_name1',
            `cowDescription`='{$_POST['cowDescription']}'";

        if ($conn->query($sqlUpdatecattle) === TRUE) {
            echo "<script>alert('Cattle Added successfully');</script>";
        } else {
            echo "<script>alert('Error Adding Cattle: " . $conn->error . "');</script>";
        }
    }
}

// Close the database connection
$conn->close();
?>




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

<script>
        function handleFormSubmit(event) {
            event.preventDefault(); // Prevent the default form submission

            var formData = new FormData(document.getElementById('cowForm'));

            fetch('process_cform.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);

                if (data.success) {
                    // Optionally, you can perform additional actions on success
                    // For example, reset the form: document.getElementById('cowForm').reset();
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>

</html>
