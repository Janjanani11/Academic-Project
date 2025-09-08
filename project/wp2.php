<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tailoring Dairy Products and Services</title>

    <!-- Slick Carousel CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
    <!-- Your Custom Styles -->
    <style>
        body { font-family: Gabriola, sans-serif;
            margin: 10px;
            padding: 5px;
            font-size: 30px;
            background-color: #FFFFFF;
        }

        header {
            color: blue;
            text-align: center;
            padding: 1em;
            font-size: 35px;
        }

        nav {
            background-color: #A9F5E1;
            padding: 5px;
            text-align: right;
        }

        nav a {
            color: brown;
            text-decoration: underline;
            padding: 5px;
            margin: 0 5px;
            display: inline-block;
        }

        .scroll-menu {
            display: none;
            position: absolute;
            background-color: #A9F5E1;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1;
        }

        .scroll-menu a {
            display: block;
            padding: 10px;
            color: brown;
            text-decoration: none;
            text-align: right;
        }

        .scroll-menu a:hover {
            background-color: #D6EAF3;
        }

        .scroll-menu.active {
            display: block;
        }

        .scroll-menu.become-dealer {
            right: 0;
            top: 40%;
        }

        .scroll-menu.become-s {
            right: 0;
            top: 40%;
        }
        .slider {
            width: 100%;
            margin: auto;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            padding: 20px;
        }
        .introduction-container,
        .available-products-container,
        .services-container {
            width: 30%;
            background-color: #D6EAF3;
            border-radius: 15px;
            padding: 20px;
            text-align: left;
            margin-bottom: 20px;
        }

        .introduction,
        .available-products-list,
        .services-list {
            font-size: 45px;
        }

        .slides-container {
            width: 60%;
        }

        .featured-products-container {
            width: 100%;
        }

        .product {
            width: 100%;
        }
/* Add styles for the videos container */
.videos-container {
    width: 60%;
    margin: auto;
}

.featured-videos {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

.video {
    width: 45%;
}

/* Add styles for the images container */
.images-container {
    width: 60%;
    margin: auto;
}

.featured-images {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

.image {
    width: 45%;
}

/* Additional styling as needed */

        .product p {
            font-size: 55px;
            color: blue;
        }

        .featured-products {
            font-size: 35px;
            text-align: center;
        }

        .product {
            margin: 20px;
        }

        .contact {
            font-size: 50px;
            color: red;
        }

        footer {
            text-align: center;
            padding: 10px;
            font-size: 30px;
        }
    </style>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.min.css">

    <!-- Your Custom Styles... -->

    <!-- Your Custom JavaScript -->
    <!-- Include SweetAlert JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.all.min.js"></script>
   

       

<script>
        function toggleScrollMenu() {
            var scrollMenu = document.getElementById("scrollMenu");
            scrollMenu.classList.toggle("active");
        }

        function showForm(formType) {
            // Close the scroll menu when a form is chosen
            document.getElementById("scrollMenu").classList.remove("active");

            if (formType === "registration") {
                // Redirect to the dealer_form.php page for registration
                window.location.href = 'dealer_form.php';
            } else {
                // Continue with other form logic
                var formContainer = document.getElementById("formContainer");
                formContainer.style.display = "block";
            }
        }


// Slick Carousel Initialization...
       
        document.addEventListener("DOMContentLoaded", function () {
            var dealerSellerLinks = document.querySelectorAll('.dealer-seller-link');

            dealerSellerLinks.forEach(function (link) {
                link.addEventListener('click', function () {
                    // Remove highlight from all links
                    dealerSellerLinks.forEach(function (el) {
                        el.classList.remove('highlight');
                    });

                    // Highlight the clicked link
                    this.classList.add('highlight');

                    // You can use the data attribute to get the dealer/seller id if needed
                    var dealerSellerId = this.getAttribute('data-dealer-seller-id');
                    console.log('Clicked on dealer/seller with ID: ' + dealerSellerId);
                });
            });
        });



    </script>

</head>

<body>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

$query = "SELECT id, content, advertisement_image, advertisement_video FROM messages ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);

// Check if the query was successful and if there are any results
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    // Store the values in variables
    $messageId = $row['id'];
    $content = $row['content'];
    $advertisementImage = $row['advertisement_image'];
    $advertisementVideo = $row['advertisement_video'];

    // Display SweetAlert2 notification with links
    echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'NEW MESSAGE FOUND',
                text: '**READ IT**',
                confirmButtonText: 'View Details',
                showCancelButton: true,
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to a separate page with parameters
                    window.location.href = 'details_page.php?id=$messageId';
                }
            });
        </script>";
} else {
    // Display SweetAlert2 notification for no results
    echo "<script>
            Swal.fire({
                icon: 'info',
                title: 'No Message Found',
                text: 'There are no messages available.',
                confirmButtonText: 'OK'
            });
        </script>";
}
?>



    <nav>
        <b>
            <a href="http://localhost/sucs45/wp2.php">HOME</a>
            <a href="display_product.php">PRODUCTS</a>
            <a href="b2.html">VETERINARY ASSISTANCE</a>

            <a href="fv.php">FARM VISIT</a>
            <a href="user_change_password.php">CHANGE PASSWORD</a>

            <a href="dealer_form.php">BECOME A DEALER</a>
            <a href="logout.php">LOG-OUT</a>
            <a href="#" onclick="toggleScrollMenu()">COW SELLERS AND BUYERS</a>
            <div class="scroll-menu become-dealer" id="scrollMenu">
                <a href="#" onclick="showForm('srl')">Sellers Registration and login</a>
                <a href="#" onclick="showForm('buy')">Buy a cattle</a>
            </div>
           
        </b>
    </nav>

    <header>
        <h1><b>E-TAILING DAIRY COMMERCE & FARM ENGAGEMENT HUB</b></h1>
    </header>

    <div class="slider">
        <!-- Slides remain unchanged -->
        <div><img src="img4.jpg" alt="Slide 1" width="100%" height="750pixels"></div>
        <div><img src="frontimage2.jpg" alt="Slide 2" width="100%" height="750pixels"></div>
        <div><img src="frontimage.jpg" alt="Slide 3" width="100%" height="750pixels"></div>
        <!-- Add more slides as needed -->
    </div>
    <br><br>
    <div class="container">
        <div class="introduction-container">
            <div class="introduction">
                <b><big><h2>Welcome to E-Tailing Dairy Commerce & Farm Engagement Hub</h2></big></b>
                <p>Discover a wide range of high-quality dairy products and services tailored to meet your needs. We are committed to providing the best solutions for farmers and consumers alike.</p>
            </div>
        </div>

        <div class="available-products-container">
            <h2>Available Products</h2>
            <div class="available-products-list">
                <ul>
                    <li>Kulfi</li>
                    <li>Ghee</li>
                    <li>Paneer</li>
                    <li>Dark Chocolate</li>
                    <li>White Chocolate</li>
                    <li>Curd</li>
                    <li>Palkova</li>
                    <li>Ice Cream</li>
                    <li>Soft Butter</li>
                    <li>Milk Powder</li>
                    <li>Rose Rasagulla</li>
                    <li>So on.......</li>
                    <!-- Add more services as needed -->
                </ul>
            </div>
        </div>

        <div class="services-container">
            <h2>Our Services</h2>
            <div class="services-list">
                <ul>
                    <li>Buy Products Online</li>
                    <li>Veterinary Doctors Registration to Develop their field</li>
                    <li>Veterinary Appointments</li>
                    <li>Farm Visits Online Registration Available</li>
                    <li>Cow Sales</li>
                    <li>Dealership Online Registration</li>

<li><a href="doclist2.php">Available Dealers</a></li>

<li><a href="sellerlist.php">Available Sellers</a></li>
                    <!-- Add more services as needed -->
                </ul>
            </div>
        </div>

        <div class="featured-products-container">
            <h2 class="featured-products">Featured Products</h2>
            <div class="featured-products"><strong>
                    <div class="product">
                        <img src="oreomilkshake.jpg" alt="Product 1">
                        <p>Milk_Shake very tasty and juicy</p>
                    </div>
                    <div class="product">
                        <img src="icecream.jpg" alt="Product 2">
                        <p>Ice cream, frozen dairy food and common dessert made from cream or butterfat, milk, sugar, and flavourings.</p>
                    </div>
                    <div class="product">
                        <img src="ghee.jpg" alt="Product 3">
                        <p>Real ghee is made from cow-milk butter.</p>
                    </div>
                    <div class="product">
                        <img src="kulfi.jpg" alt="Product 4">
                        <p>Each serving of malai kulfi contains 9 grams of fat or 81 kcal. It is denser and creamier than regular ice cream.</p>
                    </div>
                </strong>
                <!-- Add more products as needed -->
            </div>
        </div>
    </div>


    <div class="contact">
        <h2>Contact Us</h2>
        <p>For inquiries or assistance, feel free to contact us:</p>
        <p>Email: abcde@example.com</p>
        <p>Phone: +91 123-456-7890</p>
<p><a href="feedform.php">FEEDBACK</a></p>

<p><a href="display_feedback.php">Top product</a></p>

    </div>

</div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> E-TAILING DAIRY COMMERCE & FARM ENGAGEMENT HUB.</p>
    </footer>

    <!-- Slick Carousel JavaScript -->
    <script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <!-- Your Custom JavaScript -->
    <script>
        function toggleScrollMenu() {
            var scrollMenu = document.getElementById("scrollMenu");
            scrollMenu.classList.toggle("active");
        }

        function showForm(formType) {
            // Close the scroll menu when a form is chosen
            document.getElementById("scrollMenu").classList.remove("active");

            if (formType === "srl") {
                // Redirect to the dealer_form.php page for registration
                window.location.href = 'sellerlist.php';
            } 

if(formType === "buy")
{
window.location.href = "display_cows.php";
}

        }

        $(document).ready(function () {
            $('.slider').slick({
                autoplay: true,
                autoplaySpeed: 2000,
                dots: true,
                infinite: true,
                speed: 500,
                fade: true,
                cssEase: 'linear'
            });
        });
document.addEventListener("DOMContentLoaded", function () {
            var dealerSellerLinks = document.querySelectorAll('.dealer-seller-link');

            dealerSellerLinks.forEach(function (link) {
                link.addEventListener('click', function () {
                    // Remove highlight from all links
                    dealerSellerLinks.forEach(function (el) {
                        el.classList.remove('highlight');
                    });

                    // Highlight the clicked link
                    this.classList.add('highlight');

                    // You can use the data attribute to get the dealer/seller id if needed
                    var dealerSellerId = this.getAttribute('data-dealer-seller-id');
                    console.log('Clicked on dealer/seller with ID: ' + dealerSellerId);
                });
            });
        });

    </script>

</body>

</html>
