<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Approved Sellers</title>
    <style>
        /* Attractive Heading Style */
        h1 {
            color: black;
            font-family: 'Roboto', sans-serif;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
            text-transform: uppercase;
            background-color:hsl(0, 100%, 50%);
            
            padding: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Flex container for sellers */
        .sellers-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            margin: 20px;
        }

        /* Circular card styling for seller details */
        .seller-card {
            max-width: 300px;
            margin: 20px;
            padding: 20px;
            border-radius: 30%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color:rgba(255, 99, 71, 0.2);
            text-align: left;
            font-weight: bold;
            align-items: center;
        }

        .seller-card h2 {
            color: black;
        }

        .seller-card p {
            margin: 10px 0;
        }

        .photo-card {
            max-width: 150px;
            margin: 0 auto;
            border-radius: 20%;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .photo-card img {
            width: 100%;
            height: 100%;
            border-radius: 0%;
        }

        /* Additional styling for responsiveness */
        @media (max-width: 768px) {
            .seller-card {
                max-width: 80%;
            }
        }

        /* Additional styling for the "Add to Cart" button */
        .seller-card button {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            border-radius: 4px;
            background-color: green;
            color: #fff;
            border: none;
            margin: 30px;
        }

        /* Hover effect for the button */
        .seller-card button:hover {
            background-color: #218838;
        }




        /* Styling for the buttons inside the vet registration/login box */
        .vet-box button {
            display: block;
            margin-top: 10px;
            padding: 10px;
            font-size: 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Additional styling for responsiveness */
        @media (max-width: 768px) {
            .vet-box {
                display: none;
            }
        }

/* Blinking effect for the vet registration/login box */
@keyframes blink {
    50% {
        opacity: 0;
    }
}

/* Vet registration/login box styling */
.vet-box {
    position: fixed;
    top: 90px;
    right: 20px;
    background-color: white;
    border: 2px solid red;
    padding: 15px;
    border-radius: 10px;
    animation: blink 1s infinite;
    z-index: 1000; /* Ensure the vet box is displayed above other elements */
}

 /* Styling for the buttons inside the vet registration/login box */
        .vet-box button {
            display: block;
            margin-top: 10px;
            padding: 10px;
            font-size: 14px;
            border:2px solid red;
            border-radius: 5px;
            cursor: pointer;
              width:150px;
        }
.pagination {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }

    .pagination a {
        padding: 10px;
        margin: 0 5px;
        text-decoration: none;
        color: cyan;
        background-color: black;
        border: 3px solid white;
        border-radius: 5px;
        transition: background-color 0.3s;
    }

    .pagination a:hover {
        background-color: hotpink;
        color: white;
    }

    .pagination .active {
        background-color: red;
        color:black;
        font-weight:bold;
    </style>
</head>

<body bgcolor="#f8f9fa">
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "mydb";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Function to get all approved sellers
    function getAllApprovedSellers($conn) {
        $sqlGetAllSellers = "SELECT * FROM cowsellers WHERE status = 'approved'";
        $result = $conn->query($sqlGetAllSellers);

        $sellerDetailsArray = array();

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $sellerDetailsArray[] = $row;
            }
        }

        return $sellerDetailsArray;
    }

    // Define the number of sellers to display per page
    $itemsPerPage = 10;

    // Get the total number of approved sellers
    $sellerDetailsArray = getAllApprovedSellers($conn);
    $totalSellers = count($sellerDetailsArray);

    // Calculate the total number of pages
    $totalPages = ceil($totalSellers / $itemsPerPage);

    // Get the current page number from the URL parameter, default to page 1
    $current_page = isset($_GET['page']) ? $_GET['page'] : 1;

    // Calculate the starting index for the current page
    $startIndex = ($current_page - 1) * $itemsPerPage;

    // Get a subset of the sellerDetailsArray based on the current page
    $currentPageSellers = array_slice($sellerDetailsArray, $startIndex, $itemsPerPage);

    if ($currentPageSellers) {
        echo "<h1>Explore Our Approved Sellers</h1>";
        echo "<div class='sellers-container'>";

        foreach ($currentPageSellers as $sellerDetails) {
            echo "<div class='seller-card'>";
            echo "<div class='photo-card'>";
            echo "<img src='{$sellerDetails['seller_photo']}' alt='Seller Photo' align='middle'>";
            echo "</div>";

            echo "<p>ID: {$sellerDetails['id']}</p>";
            echo "<p>Name: {$sellerDetails['full_name']}</p>";
            echo "<p>Email: {$sellerDetails['email']}</p>";
            echo "<p>Contact Number: {$sellerDetails['contact_number']}</p>";
            echo "<p>Business Name: {$sellerDetails['business_name']}</p>";
            //echo "<button onclick='addToCart({$sellerDetails['id']})'>Add to Cart</button>";

            echo "</div>";
        }

        echo "</div>";

        // Display pagination links
        echo "<div class='pagination'>";
        for ($i = 1; $i <= $totalPages; $i++) {
            $activeClass = ($i == $current_page) ? 'active' : '';
            echo "<a href='?page=$i' class='$activeClass'>$i</a> ";
        }
        echo "</div>";
    } else {
        echo "No approved sellers found.";
    }

    // Close the database connection
    $conn->close();
    ?>
    
</body>

</html>

<div class="vet-box">
        <p><b> Are you a Seller?</b></p>
        <button onclick="registerAsVet()"><b>Register</b></button>
        <button onclick="getVetLoginId()"><b>Get Login ID</b></button>
        <button onclick="loginAsVet()"><b>Login</b></button>
    </div>
 <script>




    function registerAsVet() {
        // Redirect to the vet registration page
        window.location.href = 'sellerform.php';
    }

    function getVetLoginId() {
        // Redirect to the page to get Vet Login ID
        window.location.href = 'sellergetid.html';
    }

    function loginAsVet() {
        // Redirect to the vet login page
        window.location.href = 'sellerlogin.html';
    }


    function redirectToBooking(doctorId) {
        // Redirect to the vetap1.html page with the doctorId as a query parameter
        window.location.href = 'vetap1.html?doctorId=' + doctorId;
    }
</script>
</body>

</html>
