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

// Number of user logins
$sqlUserLogins = "SELECT COUNT(*) AS userLogins FROM users";
$resultUserLogins = $conn->query($sqlUserLogins);
$userLogins = $resultUserLogins->fetch_assoc()['userLogins'];

// Number of registration requests
$sqlRegistrationRequests = "SELECT COUNT(*) AS registrationRequests FROM farm_visit";
$resultRegistrationRequests = $conn->query($sqlRegistrationRequests);
$registrationRequests = $resultRegistrationRequests->fetch_assoc()['registrationRequests'];

// Number of veterinary assistance requests
$sqlVeterinaryAssistance = "SELECT COUNT(*) AS veterinaryAssistance FROM doctors";
$resultVeterinaryAssistance = $conn->query($sqlVeterinaryAssistance);
$veterinaryAssistance = $resultVeterinaryAssistance->fetch_assoc()['veterinaryAssistance'];

// Number of products
$sqlProductsCount = "SELECT COUNT(*) AS productCount FROM products";
$resultProductsCount = $conn->query($sqlProductsCount);
$productCount = $resultProductsCount->fetch_assoc()['productCount'];

// Display today's farm visit registrations
$todayDate = date('Y-m-d');
$sqlTodayRegistrations = "SELECT COUNT(*) AS todayRegistrations FROM farm_visit WHERE DATE(created_at) = '$todayDate'";
$resultTodayRegistrations = $conn->query($sqlTodayRegistrations);
$todayRegistrationsCount = $resultTodayRegistrations->fetch_assoc()['todayRegistrations'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
              <b>  <h1 class="mt-4 mb-4">Welcome to the Admin Dashboard</h1>
    <div class="container-fluid">
        <div class="row">
          <div class="col-md-3 left-panel">
                <a onclick="toggleBox('userCounts')"><span class="link-icon"><i class="fas fa-users"></i></span> USERS COUNT</a>
                <a onclick="toggleBox('registrationCounts')"><span class="link-icon"><i class="far fa-bell"></i></span> NOTIFICATIONS</a>
                <a href="#" onclick="toggleBox('addProductForm')"><span class="link-icon"><i class="fas fa-plus"></i></span>  VIEW PRODUCTS</a>
                <a href="viewvet.php"><span class="link-icon"><i class="fas fa-user-md"></i></span> VIEW TODAY REGISTRATIONS</a>
                <a href="dealerdash.php"><span class="link-icon"><i class="fas fa-check"></i></span> DEALEARSHIP APPROVE</a>
<a href="sellerdisplay.php"><span class="link-icon"><i class="fas fa-check"></i></span>SELLER APPROVE</a>
 <a href="cform.php"><span class="link-icon"><i class="fas fa-plus"></i></span> ADD CATTLE</a>
                <a href="noti.php"><span class="link-icon"><i class="fas fa-bullhorn"></i></span> SENT NOTIFICATIONS</a>
                <a href="#" onclick="toggleBox('changepassword')"><span class="link-icon"><i class="fas fa-key"></i></span> CHANGE PASSWORD</a>
                <a href="h.php"><span class="link-icon"><i class="fas fa-sign-out-alt"></i></span> LOGOUT</a></b>
            </div>


            <!-- Main content -->
            <div class="col-md-9 main-content">

                <!-- Display user-related information -->
                <div class="box" id="userCounts">
                    <h2>User Logins: <span class="badge-circle"><?php echo $userLogins; ?></span></h2>
                    <h2>Farm Visit Registrations: <span class="badge-circle"><?php echo $registrationRequests; ?></span></h2>
                    <h2>Veterinary Assistance Requests: <span class="badge-circle"><?php echo $veterinaryAssistance; ?></span></h2>
                    <h2>Product Count: <span class="badge-circle"><?php echo $productCount; ?></span></h2>
                </div>

                <!-- ... Rest of your code ... -->

                <div class="box" id="registrationCounts">
                    <h2>Today's Farm Visit Registrations: <?php echo $todayRegistrationsCount; ?></h2>
                    <ul>
                        <?php
                        if ($resultTodayRegistrations === false) {
                            echo "<li>Error executing today's registrations query: " . $conn->error . "</li>";
                        } else {
                            $sqlTodayRegistrationsData = "SELECT * FROM farm_visit WHERE DATE(created_at) = '$todayDate' ORDER BY created_at DESC LIMIT 5";
                            $resultTodayRegistrationsData = $conn->query($sqlTodayRegistrationsData);

                            while ($row = $resultTodayRegistrationsData->fetch_assoc()) {
                                echo "<li>Institution Name: {$row['institution_name']}, Visitors: {$row['visitors_count']}, Date: {$row['visit_date']}</li>";
                            }
                        }
                        ?>
                    </ul>
                </div>

                <div class="box" id="addProductForm">
                    <?php include('asproductdisplay.php'); ?>
                </div>


		
                <div class="box" id="changepassword">
                    <?php include('admin_change_password.php'); ?>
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