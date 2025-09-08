<?php
// Establish a database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle delete request
if (isset($_POST['delete_id'])) {
    $deleteId = $_POST['delete_id'];
    $deleteSql = "DELETE FROM products WHERE ProductID = ?";
    $deleteStmt = $conn->prepare($deleteSql);
    $deleteStmt->bind_param("i", $deleteId);

    if ($deleteStmt->execute()) {
        echo "Product with ID $deleteId deleted successfully.";
    } else {
        echo "Error deleting product: " . $conn->error;
    }

    $deleteStmt->close();
    exit; // Stop further execution after deletion
}

// Redirect to product.php when Add button is pressed
if (isset($_POST['add'])) {
    header("Location: product.php");
    exit;
}

// Retrieve data from the products table
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

// Display the table
if ($result->num_rows > 0) {
    echo "<html>
            <head><style>
    body {
        font-family: 'Arial', sans-serif;
        margin: 20px;
        overflow-y: auto;
    }

    #container {
        width: 80%;
        margin: 20px auto;
    }

   

    table {
        border-collapse: collapse;
        width: 100%;
        margin-top: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    table, th, td {
        border: 1px solid #ddd;
    }

    th, td {
        padding: 12px;
        text-align: left;
    }

    th {
        background-color: #3498db;
        color: white;
    }

    img {
        max-width: 100px;
        max-height: 100px;
    }

    .delete-btn {
        background-color: #e74c3c;
        color: white;
        padding: 8px 12px;
        border: none;
        border-radius: 3px;
        cursor: pointer;
    }
</style>




            </head>
            <body>";

    echo "<div id='container'>
            <table>
                <tr>
                    <th>ProductID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>ManufactureDate</th>
                    <th>ExpiryDate</th>
                    <th>Cost</th>
                    <th>Quantity</th>
                    <th>ImageURL</th>
                    <th>averageRating</th>
                    <th>totalRatings</th>
                    <th>Action</th>
                </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['ProductID']}</td>
                <td>" . (isset($row['Name']) ? $row['Name'] : "") . "</td>
                <td>" . (isset($row['Description']) ? $row['Description'] : "") . "</td>
                <td>" . (isset($row['ManufactureDate']) ? $row['ManufactureDate'] : "") . "</td>
                <td>" . (isset($row['ExpiryDate']) ? $row['ExpiryDate'] : "") . "</td>
                <td>" . (isset($row['Cost']) ? $row['Cost'] : "") . "</td>
                <td>" . (isset($row['Quantity']) ? $row['Quantity'] : "") . "</td>
                <td><img src='" . (isset($row['ImageURL']) ? $row['ImageURL'] : "") . "' alt='Product Image'></td>
                <td>" . (isset($row['averageRating']) ? $row['averageRating'] : "") . "</td>
                <td>" . (isset($row['totalRatings']) ? $row['totalRatings'] : "") . "</td>
                <td>
                    <button class='delete-btn' onclick='deleteProduct({$row['ProductID']})'>Delete</button>
                </td>
            </tr>";
    }

    echo "</table></div>
          </body>
        </html>";
} else {
    echo "0 results";
}

// Close the database connection
$conn->close();
?>
