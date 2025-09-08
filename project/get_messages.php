<?php
// Connect to your database (replace these variables with your actual database connection details)
$servername = "localhost";
$username = "user";
$password = "";
$dbname = "mydb";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch messages from the database
    $sql = "SELECT content FROM messages";
    $result = $conn->query($sql);

    // Output messages as a list
    echo "<ul>";
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        $message = $row['content'];
        echo "<li>$message</li>";
    }
    echo "</ul>";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
