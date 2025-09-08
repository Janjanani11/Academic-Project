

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
        $doctorId = $_POST['doctorId'];
        approveDoctor($conn, $doctorId);
        $message = "Doctor approved successfully.";
    } elseif (isset($_POST['reject'])) {
        $doctorId = $_POST['doctorId'];
        rejectDoctor($conn, $doctorId);
        $message = "Doctor rejected successfully.";
    }
     elseif (isset($_POST['delete'])) {
    $doctorId = $_POST['doctorId'];
    deleteDoctor($conn, $doctorId);
    $message = "Doctor deleted successfully.";
}

}

function approveDoctor($conn, $doctorId)
{
    $sqlUpdateStatus = "UPDATE doctors SET status = 'approved', added_status = 'added' WHERE id = $doctorId";
    $conn->query($sqlUpdateStatus);
}


function rejectDoctor($conn, $doctorId)
{
    $sqlUpdateStatus = "UPDATE doctors SET status = 'rejected', added_status = 'not_added' WHERE id = $doctorId";
    $conn->query($sqlUpdateStatus);
}

function deleteDoctor($conn, $doctorId)
{
    $sqlDeleteDoctor = "DELETE FROM doctors WHERE id = $doctorId";
    $conn->query($sqlDeleteDoctor);
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <!-- Font Awesome CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!-- Custom CSS -->
  <style>
    /* Your existing CSS styles */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f8f9fa;
    }

    .container {
      max-width: 1000px;
      margin: 20px auto;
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
      border: 1px solid #white;
    }

    .btn-danger {
      background-color: white;
      color: black;
      border: 1px solid black;
      padding-left:25px;
      padding-right:25px;
    }

    .btn-primary {
      background-color: blue;
      color: #fff;
      border: 1px solid white;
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
    }

   
  /* Add this CSS for the delete button */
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
  </style>
</head>

<body>
  <div class="container">
    <div>
      <h1 class="mt-4 mb-4">VET DETAILS</h1>

      <!-- Pop-up message container -->
      <div id="popupMessage" class="popup-message">
        <?php echo $message; ?>
      </div>


      <table class="table table-sm"> <!-- Adjust the size of the table -->
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Qualification</th>
            <th>Experience</th>
            <th>Specialization</th>
            <th>Photo</th>
            <th>Signature</th>
            <th>Experience Document</th>
            <th>ID Proof</th>
            <th>Status</th>
            <th>Actions</th>
            <th>Add</th>
            <th>Delete</th>

          </tr>
        </thead>
        <tbody>
          <?php
          $sqlVetDetails = "SELECT * FROM doctors";

          $resultVetDetails = $conn->query($sqlVetDetails);

          while ($row = $resultVetDetails->fetch_assoc()) {
            $statusClass = ($row['status'] === 'approved') ? 'approved' : (($row['status'] === 'rejected') ? 'rejected' : '');

            echo "<tr class='$statusClass'>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['qualification']}</td>
                    <td>{$row['experience']}</td>
                    <td>{$row['specialization']}</td>
                    <td><img src='{$row['photo']}' alt='Doctor Photo' style='max-width: 100px; max-height: 100px;'></td>
                    <td><img src='{$row['signature']}' alt='Doctor Signature' style='max-width: 100px; max-height: 100px;'></td>
                    <td><a href='{$row['experience_document']}' target='_blank'>View Document</a></td>
                    <td><a href='{$row['id_proof']}' target='_blank'>View ID Proof</a></td>
                    <td>{$row['status']}</td>
                    <td>
                        <form method='post' style='display: inline;'>
                            <input type='hidden' name='doctorId' value='{$row['id']}'>
                            <button type='submit' name='approve' class='btn btn-success'>Approve</button>
                            <button type='submit' name='reject' class='btn btn-danger'>Reject</button>
                       </form>
                   </td>
                    
                    <td>";

            // Add the "Add" button if the doctor is approved
            if ($row['status'] === 'approved') {
              echo "<a href='doclist.php?doctorId={$row['id']}' class='btn btn-primary'>Add</a>";
            }

            echo "</td>

            <td>
                <form method='post' onsubmit='return confirm(\"Are you sure you want to delete this record?\");'>
                    <input type='hidden' name='doctorId' value='{$row['id']}'>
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

  <script>
document.getElementById('deleteButton').addEventListener('click', function() {
  var confirmed = confirm("Are you sure you want to delete this record?");
  if (!confirmed) {
    event.preventDefault();
  }
});
</script>


</body>

</html>