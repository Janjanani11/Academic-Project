<html>
<head>
<style>
body{
margin:50px;
background-color:#D6F8F7;
color:brown;
font-size:30px;
padding:30px;
}
</style>
</head>
<body align="center">
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}
else
{
echo "Database Connected successfully<br>";
}
// SQL query to create 'admins' table
$sqlAdmins = "CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sqlAdmins) === TRUE) {
    echo "Table 'admins' created successfully in the Database<br>";

    // Insert admin record
    $insertAdmin = "INSERT INTO admins (username, email, password) VALUES ('admin', 'admin@gmail.com', 'password')";
    
    if ($conn->query($insertAdmin) === TRUE) {
        echo "Record inserted successfully in the admin table.<br>";
    } else {
        echo "Error inserting admin record: " . $conn->error . "<br>";
    }
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// SQL query to create 'users' table
$sqlUsers = "CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(50) NOT NULL,
    uname VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(6) NOT NULL,
    contactno varchar(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";


if ($conn->query($sqlUsers) === TRUE) {
    echo "Table 'users' created successfully in the Database<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$sqlvisit = "CREATE TABLE farm_visit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    institution VARCHAR(255) NOT NULL,
    institution_name VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    contactno varchar(10) NOT NULL,
    visitors_count INT NOT NULL,
    visit_date DATE NOT NULL,
    intention VARCHAR(255) NOT NULL,
    comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sqlvisit) === TRUE) {
    echo "Table farm_visit created successfully in the Database<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}


$sqlvd="CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(10) NOT NULL,
    qualification VARCHAR(255) NOT NULL,
    experience INT NOT NULL,
    worked_place VARCHAR(255),
    experience_document VARCHAR(255),
    specialization VARCHAR(255) NOT NULL,
    photo VARCHAR(255) NOT NULL,
    signature VARCHAR(255) NOT NULL,
    id_proof VARCHAR(255) NOT NULL,
)";

if ($conn->query($sqlvd) === TRUE) {
    echo "Table doctors created successfully in the Database<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$sqlpro="CREATE TABLE Products (
    ProductID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(255),
    Description TEXT,
    ManufactureDate DATE,
    ExpiryDate DATE,
    Cost DECIMAL(10, 2),
    Quantity VARCHAR(20),
    ImageURL VARCHAR(255)
)";

if ($conn->query($sqlpro) === TRUE) {
    echo "Table Products created successfully in the Database<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}


$sqlpur="CREATE TABLE Purchase (
    PurchaseID INT AUTO_INCREMENT PRIMARY KEY,
    UserName VARCHAR(255) NOT NULL,
    UserPhone VARCHAR(15) NOT NULL,
    UserAddress TEXT NOT NULL,
    PurchaseDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    TotalAmount DECIMAL(10, 2) NOT NULL
)";
if ($conn->query($sqlpur) === TRUE) {
    echo "Table Purchase created successfully in the Database<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}
// Close the connection when you're done
$conn->close();
?>

</body>
</html>








