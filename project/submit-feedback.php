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

// Process form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $favoriteProduct = $_POST["favoriteProduct"];
    $productRating = $_POST["productRating"];
    $serviceSuggestions = $_POST["serviceSuggestions"];

    // Prepare and execute the SQL query to insert data into the feedback table
    $sql = "INSERT INTO feedback (favoriteProduct, productRating, serviceSuggestions) 
            VALUES ('$favoriteProduct', '$productRating', '$serviceSuggestions')";

  // ... (existing code)

if ($conn->query($sql) === TRUE) {
    echo "Feedback submitted successfully";

    // Update total ratings for the selected product
    $updateTotalRatingsQuery = "UPDATE products 
                                SET totalRatings = totalRatings + 1 
                                WHERE Name = '$favoriteProduct'";
    $conn->query($updateTotalRatingsQuery);

    // Calculate average rating for the selected product and update the products table
    $avgRatingQuery = "UPDATE products 
                       SET averageRating = (SELECT AVG(productRating) 
                                          FROM feedback 
                                          WHERE favoriteProduct = '$favoriteProduct') 
                       WHERE Name = '$favoriteProduct'";
    $conn->query($avgRatingQuery);
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// ... (remaining code)
// Close the database connection

}
$conn->close();
?>
