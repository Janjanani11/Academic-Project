<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f8f8;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .feedback-form {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
        }

        select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .rating {
            unicode-bidi: bidi-override;
            direction: rtl;
            font-size: 30px;
            display: inline-block;
            margin-bottom: 15px;
        }

        .rating > span {
            display: inline-block;
            position: relative;
            width: 1.1em;
        }

        .rating > span:hover:before,
        .rating > span:hover ~ span:before {
            content: "\2605";
            position: absolute;
            color: gold;
        }

        textarea {
            resize: vertical;
        }

        input[type="submit"] {
            background-color: #4caf50;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
    <title>Feedback Form</title>
</head>
<body>
    <div class="feedback-form">
        <h2>Feedback Form</h2>
        <form action="submit-feedback.php" method="post">
            <label for="favoriteProduct">Choose Your Favorite Product:</label>
            <select id="favoriteProduct" name="favoriteProduct" required>
                <?php
                    // Retrieve product names from the "products" table
                    $query = "SELECT Name FROM products";
                    $result = $conn->query($query);

                    // Populate dropdown options with product names
                    while ($row = $result->fetch_assoc()) {
                        echo '<option value="' . $row['Name'] . '">' . $row['Name'] . '</option>';
                    }
                ?>
            </select>

            <br>

            <label for="productRating">Rate the Product:</label>
            <div class="rating" id="starRating">
                <input type="hidden" name="productRating" id="productRating" value="0">
                <span data-rating="5">☆</span><span data-rating="4">☆</span><span data-rating="3">☆</span><span data-rating="2">☆</span><span data-rating="1">☆</span>
            </div>

            <br>

            <label for="serviceSuggestions">Suggestions for Our Services:</label>
            <textarea id="serviceSuggestions" name="serviceSuggestions" rows="4" required></textarea>

            <br>

            <input type="submit" value="Submit Feedback">
        </form>
    </div>

  <script>
    // JavaScript to handle star rating
    const starRating = document.getElementById('starRating');
    const productRatingInput = document.getElementById('productRating');

    starRating.addEventListener('click', function(e) {
        let target = e.target;
        while (target !== starRating) {
            if (target.tagName === 'SPAN') {
                productRatingInput.value = target.dataset.rating;
                updateStarRating(target);
                return;
            }
            target = target.parentNode;
        }
    });

    function updateStarRating(selectedStar) {
        const stars = starRating.querySelectorAll('span');
        stars.forEach(star => {
            if (star.dataset.rating <= selectedStar.dataset.rating) {
                star.innerHTML = '★';
            } else {
                star.innerHTML = '☆';
            }
        });
    }
</script>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
