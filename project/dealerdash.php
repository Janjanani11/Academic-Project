<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = ''; // Initialize the message variable

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['approve'])) {
        $dealerId = $_POST['dealerId'];
        approveDealer($conn, $dealerId);
        $message = "Dealer approved successfully.";
    } elseif (isset($_POST['reject'])) {
        $dealerId = $_POST['dealerId'];
        rejectDealer($conn, $dealerId);
        $message = "Dealer rejected successfully.";
    } elseif (isset($_POST['delete'])) {
        $dealerId = $_POST['dealerId'];
        deleteDealer($conn, $dealerId);
        $message = "Dealer deleted successfully.";
    }
}

function approveDealer($conn, $dealerId)
{
    $sqlUpdateStatus = "UPDATE dealership_data SET status = 'approved', added_status = 'added' WHERE id = $dealerId";
    $conn->query($sqlUpdateStatus);
}

function rejectDealer($conn, $dealerId)
{
    $sqlUpdateStatus = "UPDATE dealership_data SET status = 'rejected', added_status = 'not_added' WHERE id = $dealerId";
    $conn->query($sqlUpdateStatus);
}

function deleteDealer($conn, $dealerId)
{
    $sqlDeleteDealer = "DELETE FROM dealership_data WHERE id = $dealerId";
    $conn->query($sqlDeleteDealer);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
       body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            overflow-y: auto;
        }

        .container {
            max-width: 1000px;
            margin: 20px auto;
            display: flex;
        }

        h1 {
            color: black;
        }

        .table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            font-style: bold;
        }

        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }

        .table th {
            background-color: #3498db;
            color: #fff;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            border-radius: 4px;
        }

        .btn-success {
            background-color: blue;
            color: #fff;
            border: 1px solid white;
        }

        .btn-danger {
            background-color: white;
            color: black;
            border: 1px solid black;
            padding-left: 25px;
            padding-right: 25px;
        }

        .btn-primary {
            background-color: blue;
            color: #fff;
            border: 1px solid white;
        }

        .btn-warning {
            background-color: #f39c12;
            color: #fff;
            border: 1px solid #f39c12;
        }

        .btn-warning:hover {
            background-color: #e08e0b;
            color: #fff;
            border: 1px solid #e08e0b;
        }

        /* New style for pop-up message */
        .popup-message {
            display: none;
            position: fixed;
            top: 9%;
            right: 0%;
            transform: translate(-50%, -50%);
            padding: 20px;
            background-color: black;
            color: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }

        /* Blinking animation for approved rows */
        @keyframes blinkApproved {
            0%,
            50%,
            100% {
                background-color: #98FF98;
            }

            25%,
            75% {
                background-color: white;
            }
        }

        /* Blinking animation for rejected rows */
        @keyframes blinkRejected {
            0%,
            50%,
            100% {
                background-color: #F67280;
            }

            25%,
            75% {
                background-color: white;
            }
        }

        /* Apply blinking animation to rows with the 'approved' class */
        tr.approved td {
            animation: blinkApproved 2s infinite;
        }

        /* Apply blinking animation to rows with the 'rejected' class */
        tr.rejected td {
            animation: blinkRejected 2s infinite;
        }    </style>
</head>

<body>
    <div class="container">
        <div>
            <h1 class="mt-4 mb-4">DEALERSHIP DATA</h1>

            <!-- Pop-up message container -->
            <div id="popupMessage" class="popup-message">
                <?php echo $message; ?>
            </div>

            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <!-- Add other column headers based on your dealership_data table structure -->
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Date of Birth</th>
                        <th>Personal Image</th>
                        <th>Signature</th>
                        <th>Location of Shop</th>
                        <th>Shop Type</th>
                        <th>Shop Size</th>
                        <th>Floor Number</th>
                        <th>Why Dealership</th>
                        <th>Owner Name</th>
                        <th>Shop Name</th>
                        <th>Contact Information</th>
                        <th>Shop Image</th>
                        <th>Proof for Shop</th>
                        <th>Status</th>
                        <th>Actions</th>
                          <th>Add</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sqlDealershipData = "SELECT * FROM dealership_data";
                    $resultDealershipData = $conn->query($sqlDealershipData);

                    while ($row = $resultDealershipData->fetch_assoc()) {
                        $statusClass = ($row['status'] === 'approved') ? 'approved' : (($row['status'] === 'rejected') ? 'rejected' : '');

                        echo "<tr class='$statusClass'>
                        <td>{$row['id']}</td>
                        <td>{$row['firstName']}</td>
                        <td>{$row['lastName']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['address']}</td>
                        <td>{$row['dob']}</td>
                        <td><img src='{$row['personalImage']}' alt='Personal Image' style='max-width: 100px; max-height: 100px;'></td>
                        <td><img src='{$row['signature']}' alt='Signature' style='max-width: 100px; max-height: 100px;'></td>
                        <td>{$row['locationOfShop']}</td>
                        <td>{$row['shopType']}</td>
                        <td>{$row['shopSize']}</td>
                        <td>{$row['numFloors']}</td>
                        <td>{$row['whyDealership']}</td>
                        <td>{$row['ownerName']}</td>
                        <td>{$row['shopName']}</td>
                        <td>{$row['contactInformation']}</td>
                        <td><img src='{$row['shopImage']}' alt='Shop Image' style='max-width: 100px; max-height: 100px;'></td>
                        <td><img src='{$row['proofForShop']}' alt='Proof for Shop' style='max-width: 100px; max-height: 100px;'></td>
                        <td>{$row['status']}</td>
                        <td>
                            <form method='post' style='display: inline;'>
                                <input type='hidden' name='dealerId' value='{$row['id']}'>
                                <button type='submit' name='approve' class='btn btn-success'>Approve</button>
                                <button type='submit' name='reject' class='btn btn-danger'>Reject</button>
                            </form>
                        </td>
                     <td>";

            // Add the "Add" button if the doctor is approved
            if ($row['status'] === 'approved') {
              echo "<a href='dealerlist.php?dealerd={$row['id']}' class='btn btn-primary'>Add</a>";
            }

            echo "</td>
                        <td>
                            <form method='post' onsubmit='return confirm(\"Are you sure you want to delete this record?\");'>
                                <input type='hidden' name='dealerId' value='{$row['id']}'>
                                <button type='submit' name='delete' class='btn btn-warning'>
                                    <i class='fas fa-trash'></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS and Popper.js (required for Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- Add JavaScript for the pop-up message -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Display the pop-up message if it exists
            var popupMessage = document.getElementById('popupMessage');
            if (popupMessage && popupMessage.innerHTML.trim() !== '') {
                popupMessage.style.display = 'block';
                setTimeout(function () {
                    popupMessage.style.display = 'none';
                }, 3000); // Hide the pop-up after 3 seconds
            }
        });
    </script>
</body>

</html>
