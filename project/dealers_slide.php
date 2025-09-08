<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dealer Search</title>
    <style>
        body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(to right, #f5f5f5, #e0e0e0);
    margin: 0;
    padding: 0;
}

#header h1 {
    margin: 0;
    font-size: 24px;
    text-transform: uppercase;
    letter-spacing: 2px;
    white-space: nowrap;
    overflow: hidden;
    animation: slide 20s linear infinite;
}

@keyframes slide {
    0% {
        transform: translateX(-100%);
    }
    100% {
        transform: translateX(100%);
    }
}

#searchContainer {
    text-align: center;
    margin-top: 60px;
}

#locationInput {
    padding: 15px;
    width: 300px;
    margin-right: 10px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
}

#searchButton {
    padding: 15px;
    cursor: pointer;
    background-color: #28a745;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
}

#resultContainer {
    margin: 20px auto;
    text-align: center;
}

.popup-container {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
}

.popup-content {
    background: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
}

.popup-close {
    cursor: pointer;
    margin-top: 10px;
    padding: 15px;
    background: #28a745;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
}

.slider-container {
    overflow: hidden;
    margin: 20px auto;
}

.slides {
    display: flex;
    transition: transform 0.5s ease-in-out;
}

.dealer-card {
    max-width: 300px;
    margin: 20px;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    background-color: white;
    text-align: left;
    font-weight: bold;
    align-items: center;
}

.photo-card {
    max-width: 150px;
    margin: 0 auto;
    border-radius: 50%;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0.8, 0, 0, 0.8);
}

.photo-card img {
    width: 100%;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
}

#viewMoreBtn,
#backBtn {
    padding: 15px;
    cursor: pointer;
    background-color: #28a745;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
}

.autocomplete-items {
    position: absolute;
    border: 1px solid #d4d4d4;
    max-height: 150px;
    overflow-y: auto;
    z-index: 99;
    width: 300px;
    background: white;
}

.autocomplete-items div {
    padding: 10px;
    cursor: pointer;
    border-bottom: 1px solid #d4d4d4;
    font-size: 16px;
}

.autocomplete-items div:last-child {
    border-bottom: none;
}

.autocomplete-items div:hover {
    background-color: #e9e9e9;
}

.autocomplete-active {
    background-color: DodgerBlue !important;
    color: #ffffff;
}

    </style>
</head>

<body>

    <div id="header">
        <h1>MEET OUR APPROVED DEALERS</h1>
    </div>

    <div id="searchContainer">
        <input type="text" id="locationInput" placeholder="Enter Area Name" autocomplete="off">
        <button id="searchButton" onclick="searchLocation()">Search</button>
    </div>

    <div id="resultContainer"></div>

    <div class="popup-container" id="popup">
        <div class="popup-content">
            <p id="popupMessage"></p>
            <button class="popup-close" onclick="closePopup()">Close</button>
        </div>
    </div>

    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "mydb";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $dealerDetailsArray = getAllApprovedDealers($conn);

    if ($dealerDetailsArray) {
        //echo "<h1>MEET OUR APPROVED DEALERS</h1>";

        // Display only the first 10 dealers initially
        echo "<div class='slider-container'>";
        echo "<div class='slides'>";

        for ($i = 0; $i < min(10, count($dealerDetailsArray)); $i++) {
            displayDealerCard($dealerDetailsArray[$i]);
        }

        echo "</div></div>";

        // View More button to see all dealers
        echo "<button id='viewMoreBtn' onclick='viewMoreDealers()'>View More</button>";
    } else {
        echo "No approved dealers found.";
    }

    function getAllApprovedDealers($conn)
    {
        $sqlGetAllDealers = "SELECT * FROM dealership_data WHERE added_status = 'added'";
        $result = $conn->query($sqlGetAllDealers);

        $dealerDetailsArray = array();

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $dealerDetailsArray[] = $row;
            }
        }

        return $dealerDetailsArray;
    }

    function displayDealerCard($dealerDetails)
    {
        echo "<div class='dealer-card'>";
        // Display photo in a circular card
        echo "<div class='photo-card'>";
        echo "<img src='{$dealerDetails['personalImage']}' alt='Dealer Photo' align='middle'>";
        echo "</div>";

        echo "<p>ID: {$dealerDetails['id']}</p>";
        echo "<p>Name: {$dealerDetails['firstName']}</p>";
        echo "<p>Email: {$dealerDetails['email']}</p>";
        echo "<p>Phone: {$dealerDetails['phone']}</p>";
        echo "<p>Locations: {$dealerDetails['locationOfShop']}</p>";

        echo "</div>";
    }
    ?>
 <div class="slide-nav">
            <button id="backBtn" onclick="goBack()">Back</button>
            
        </div>
    </div>

    <script>
        // JavaScript for handling slider and "View More" functionality
        var currentIndex = 0;
        var totalDealers = <?php echo count($dealerDetailsArray); ?>;

        function viewMoreDealers() {
            var slidesContainer = document.querySelector('.slides');
            var viewMoreBtn = document.getElementById('viewMoreBtn');

            // Calculate the number of remaining dealers
            var remainingDealers = totalDealers - currentIndex;

            // Determine how many dealers to show in the next slide
            var dealersToShow = Math.min(5, remainingDealers);

            // Check if there are more dealers to show
            if (remainingDealers > 0) {
                // Move the slider to show the next set of dealers
                currentIndex += dealersToShow;
                var translateValue = -currentIndex * (100 / totalDealers) + '%';
                slidesContainer.style.transform = 'translateX(' + translateValue + ')';
            }

            // Hide "View More" button if no more dealers to show
            if (remainingDealers <= 0) {
                viewMoreBtn.style.display = 'none';
            }
        }

function goBack() {
            var slidesContainer = document.querySelector('.slides');

            // Check if there are previous dealers to show
            if (currentIndex > 0) {
                // Move the slider to show the previous set of dealers
                currentIndex -= 5;
                if (currentIndex < 0) {
                    currentIndex = 0;
                }
                var translateValue = -currentIndex * (100 / totalDealers) + '%';
                slidesContainer.style.transform = 'translateX(' + translateValue + ')';
            }
        }

        function autocomplete(input, arr) {
            var currentFocus;

            input.addEventListener("input", function (e) {
                var val = this.value;

                // Close any already open lists of autocompleted values
                closeAllLists();

                if (!val) {
                    return false;
                }
                currentFocus = -1;

                // Create a DIV element that will contain the items (values)
                var a = document.createElement("div");
                a.setAttribute("id", this.id + "autocomplete-list");
                a.setAttribute("class", "autocomplete-items");

                // Append the DIV element as a child of the autocomplete container
                this.parentNode.appendChild(a);

                // For each item in the array...
                for (var i = 0; i < arr.length; i++) {
                    // Check if the item starts with the same letters as the text field value
                    if (arr[i].substr(0, val.length).toUpperCase() == val.toUpperCase()) {
                        // Create a DIV element for each matching element
                        var b = document.createElement("div");

                        // Bold the matching part of the string
                        b.innerHTML = "<strong>" + arr[i].substr(0, val.length) + "</strong>";
                        b.innerHTML += arr[i].substr(val.length);

                        // Insert a hidden input field with the current array item's value
                        b.innerHTML += "<input type='hidden' value='" + arr[i] + "'>";

                        // Execute a function when someone clicks on the item value (DIV element)
                        b.addEventListener("click", function (e) {
                            // Insert the value for the autocomplete text field
                            input.value = this.getElementsByTagName("input")[0].value;

                            // Close the list of autocompleted values
                            closeAllLists();
                        });

                        a.appendChild(b);
                    }
                }
            });

            function closeAllLists(elmnt) {
                // Close all autocomplete lists except the one passed as an argument
                var x = document.getElementsByClassName("autocomplete-items");
                for (var i = 0; i < x.length; i++) {
                    if (elmnt != x[i] && elmnt != input) {
                        x[i].parentNode.removeChild(x[i]);
                    }
                }
            }

            // Execute a function when someone clicks in the document
            document.addEventListener("click", function (e) {
                closeAllLists(e.target);
            });
        }

        var availableLocations = [
            'Anna Nagar', 'Goripalayam', 'Tallakulam', 'Simakkal', 'Kochadai', 'Thiruparankundram',
            'Ellis Nagar', 'Periyar Bus Stand', 'Palanganatham', 'SS Colony', 'Vilangudi', 'Ponmeni',
            'Kamarajar Salai', 'Teppakulam', 'Vadipatti', 'Bibikulam', 'Alagarkoil', 'Melakkal',
            'Kadachanendal', 'Simmakkal', 'Tirunagar', 'Alwarpuram', 'Bharathiyar University', 'Yanaimalai',
            'S S Colony', 'Sellur', 'Vikram Hospital', 'Munichalai', 'Keelavasal', 'Sambakkulam',
            'Villapuram', 'Anuppanadi', 'Thiruvathavur', 'Nagamalai', 'Avaniapuram', 'Pudur', 'Kallampatti',
            'Koodal Pudur', 'Karupayoorani', 'Kalavasal', 'Surya Nagar', 'Pandi Kovil', 'Chockikulam',
            'Surveyor Colony', 'Sathamangalam', 'Naicker New Street', 'Kochampatti', 'Theni Main Road',
            'Keerathurai', 'Karpaga Nagar', 'South Masi Street', 'Simmakkal', 'Nelpettai', 'North Veli Street',
            'Vaigai Pudur', 'Thirumalai Nayakkar Mahal', 'Arapalayam', 'Thoppur', 'Karimedu', 'Madurai', 'Mahalipatti',
            'Pandhadi Street'
        ];

        autocomplete(document.getElementById("locationInput"), availableLocations);

        function searchLocation() {
            var locationInput = document.getElementById('locationInput').value;
            if (locationInput.trim() === "") {
                alert("Please enter a location.");
                return;
            }

            // Use AJAX to perform location check
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    var response = this.responseText;
                    if (response === 'found') {
                        // User's area found in madurai_areas table, proceed to fetch dealers
                        window.location.href = 'locatedealer.php?area=' + locationInput;
                    } else {
                        // User's area not found in madurai_areas table, display alert
                        alert('Area not found. Please choose an available location.');
                    }
                }
            };
            xhttp.open("GET", "check_location.php?area=" + locationInput, true);
            xhttp.send();
        }

        function closePopup() {
            document.getElementById('popup').style.display = 'none';
        }
    </script>

</body>

</html>
