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
        $sellerId = $_POST['sellerId'];
        approveSeller($conn, $sellerId);
        $message = "Seller approved successfully.";
    } elseif (isset($_POST['reject'])) {
        $sellerId = $_POST['sellerId'];
        rejectSeller($conn, $sellerId);
        $message = "Seller rejected successfully.";
    } elseif (isset($_POST['delete'])) {
        $sellerId = $_POST['sellerId'];
        deleteSeller($conn, $sellerId);
        $message = "Seller deleted successfully.";
    }
}

function approveSeller($conn, $sellerId)
{
    $sqlUpdateStatus = "UPDATE cowsellers SET status = 'approved' WHERE id = $sellerId";
    $conn->query($sqlUpdateStatus);
}

function rejectSeller($conn, $sellerId)
{
    $sqlUpdateStatus = "UPDATE cowsellers SET status = 'rejected' WHERE id = $sellerId";
    $conn->query($sqlUpdateStatus);
}

function deleteSeller($conn, $sellerId)
{
    $sqlDeleteSeller = "DELETE FROM cowsellers WHERE id = $sellerId";
    $conn->query($sqlDeleteSeller);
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
        /* Your existing CSS styles */
        /* Add specific styles for the seller form if needed */
    </style>
</head>

<body>
    <div class="container">
        <div>
            <h2>COW SELLER DETAILS</h2>

            <!-- Pop-up message container -->
            <div id="popupMessage" class="popup-message">
                <?php echo $message; ?>
            </div>

            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                    <th>Full Name</th>
                    <th>Seller Photo</th>
                    <th>Address</th>
                    <th>Contact Number</th>
                    <th>Email</th>
                    <th>Business Name</th>
                    <th>Seller Role</th>
                    <th>Payment Method</th>
                    <th>Business License</th>
                    <th>Date of Sale</th>
                    <th>Certifications</th>
                        <th>Status</th>
                        <th>Actions</th>
                        <th>Add</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sqlSellerDetails = "SELECT * FROM cowsellers";

                    $resultSellerDetails = $conn->query($sqlSellerDetails);

                    while ($row = $resultSellerDetails->fetch_assoc()) {
                        $statusClass = ($row['status'] === 'approved') ? 'approved' : (($row['status'] === 'rejected') ? 'rejected' : '');

                        echo "<tr class='$statusClass'>
                                <td>{$row['id']}</td>
                <td>{$row['full_name']}</td>
                <td><img src='{$row['seller_photo']}' alt='Seller Photo'></td>
                <td>{$row['address']}</td>
                <td>{$row['contact_number']}</td>
                <td>{$row['email']}</td>
                <td>{$row['business_name']}</td>
                <td>{$row['seller_role']}</td>
                <td>{$row['payment_method']}</td>
                <td>{$row['business_license']}</td>
                <td>{$row['date_of_sale']}</td>
                <td><img src='{$row['certifications']}' alt='Certifications'></td>
                                <td>{$row['status']}</td>
                                <td>
                                    <form method='post' style='display: inline;'>
                                        <input type='hidden' name='sellerId' value='{$row['id']}'>
                                        <button type='submit' name='approve' class='btn btn-success'>Approve</button>
                                        <button type='submit' name='reject' class='btn btn-danger'>Reject</button>
                                    </form>
                                </td>
<td>";

            // Add the "Add" button if the doctor is approved
            if ($row['status'] === 'approved') {
              echo "<a href='sellerlist.php?doctorId={$row['id']}' class='btn btn-primary'>Add</a>";
            }

            echo "</td>
                                <td>
                                    <form method='post' onsubmit='return confirm(\"Are you sure you want to delete this record?\");'>
                                        <input type='hidden' name='sellerId' value='{$row['id']}'>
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
