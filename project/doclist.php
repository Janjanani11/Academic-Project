<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Approved Doctors</title>
    <style>
        /* Attractive Heading Style */
        h1 {
            color: blue;
            font-family: 'Roboto', sans-serif;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
            text-transform: uppercase;
            background: linear-gradient(to right, #3498db, #6ab0de);
            -webkit-background-clip: text;
            padding: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Flex container for doctors */
        .doctors-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
             margin: 20px;
        }

        /* Circular card styling for doctor details */
        /* Existing styles */

/* Blinking effect for the vet registration/login box */
@keyframes blink {
    50% {
        opacity: 0;
    }
}

/* Vet registration/login box styling */
.vet-box {
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: #fff;
    border: 2px solid blue;
    padding: 15px;
    border-radius: 10px;
    animation: blink 1s infinite;
    z-index: 1000; /* Ensure the vet box is displayed above other elements */
}

/* Your existing doctor card styles */
.doctor-card {
    max-width: 300px;
    margin: 40px;
    padding: 20px;
    border-radius: 30%;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    background-color: white;
    text-align: left;
    font-weight: bold;
    align-items: center;
    position: relative;
    z-index: 1; /* Ensure doctor cards are behind the vet box */
}

/* Additional styling for responsiveness */
@media (max-width: 768px) {
    .vet-box {
        display: none;
    }
}


        .doctor-card h2 {
            color: black;
        }

        .doctor-card p {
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
            .doctor-card {
                max-width: 80%;
            }
        }

        /* Additional styling for the "Book Appointment" button */
        .doctor-card button {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            border-radius: 4px;
            background-color: blue;
            color: #fff;
            border: none;
            margin: 30px;
            
            align-items: center;
        }

        /* Hover effect for the button */
        .doctor-card button:hover {
            background-color: #218838;
        }


* Blinking effect for the vet registration/login box */
        @keyframes blink {
            50% {
                opacity: 0;
            }
        }

       

        /* Styling for the buttons inside the vet registration/login box */
        .vet-box button {
            display: block;
            margin-top: 10px;
            padding: 10px;
            font-size: 14px;
             border:2px solid blue;
            border-radius: 5px;
            cursor: pointer;
             width:150px;
        }

        /* Additional styling for responsiveness */
        @media (max-width: 768px) {
            .vet-box {
                display: none;
            }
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
        background-color: black;
        color:cyan;
    }
    </style>
</head>

<body bgcolor="skyblue">
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "mydb";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Number of doctors to display per page
    $doctorsPerPage = 6;

    // Current page, default to 1 if not set
    $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;

    // Calculate the offset for the SQL query
    $offset = ($currentPage - 1) * $doctorsPerPage;

    $doctorDetailsArray = getApprovedDoctorsByPage($conn, $offset, $doctorsPerPage);

    if ($doctorDetailsArray) {
        echo "<h1>MEET OUR EXPERIENCED VETS</h1>";
        echo "<div class='doctors-container'>";

        foreach ($doctorDetailsArray as $doctorDetails) {
            echo "<div class='doctor-card'>";
            echo "<div class='photo-card'>";
            echo "<img src='{$doctorDetails['photo']}' alt='Doctor Photo' align='middle'>";
            echo "</div>";

            echo "<p>ID: {$doctorDetails['id']}</p>";
            echo "<p>Name: {$doctorDetails['name']}</p>";
            echo "<p>Email: {$doctorDetails['email']}</p>";
            echo "<p>Phone: {$doctorDetails['phone']}</p>";
            echo "<p>Qualification: {$doctorDetails['qualification']}</p>";
            echo "<p>Experience: {$doctorDetails['experience']}</p>";
            echo "<p>Specialization: {$doctorDetails['specialization']}</p>";
            echo "<button onclick='redirectToBooking({$doctorDetails['id']})'>Book Appointment</button>";

            echo "</div>";
        }
        echo "</div>";

        // Pagination links
        echo "<div class='pagination'>";
        $totalPages = ceil(getTotalApprovedDoctorsCount($conn) / $doctorsPerPage);

        if ($currentPage > 1) {
            echo "<a href='?page=" . ($currentPage - 1) . "'>Previous</a>";
        }

        for ($i = 1; $i <= $totalPages; $i++) {
            echo "<a href='?page=$i'>$i</a>";
        }

        if ($currentPage < $totalPages) {
            echo "<a href='?page=" . ($currentPage + 1) . "'>Next Page</a>";
        }
        echo "</div>";
    } else {
        echo "No approved doctors found.";
    }

    function getApprovedDoctorsByPage($conn, $offset, $doctorsPerPage)
    {
        $sqlGetAllDoctors = "SELECT * FROM doctors WHERE added_status = 'added' LIMIT $offset, $doctorsPerPage";
        $result = $conn->query($sqlGetAllDoctors);

        $doctorDetailsArray = array();

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $doctorDetailsArray[] = $row;
            }
        } else {
            echo "Error: " . $conn->error;
        }

        return $doctorDetailsArray;
    }

    function getTotalApprovedDoctorsCount($conn)
    {
        $sqlCountDoctors = "SELECT COUNT(*) as count FROM doctors WHERE added_status = 'added'";
        $result = $conn->query($sqlCountDoctors);

        if ($result) {
            $row = $result->fetch_assoc();
            return $row['count'];
        } else {
            echo "Error: " . $conn->error;
            return 0;
        }
    }
    ?>


<div class="vet-box">
        <p>Are you a vet?</p>
        <button onclick="registerAsVet()">Register</button>
        <button onclick="getVetLoginId()">Get Login ID</button>
        <button onclick="loginAsVet()">Login</button>
    </div>
    <script>




    function registerAsVet() {
        // Redirect to the vet registration page
        window.location.href = 'vr1.html';
    }

    function getVetLoginId() {
        // Redirect to the page to get Vet Login ID
        window.location.href = 'getid.html';
    }

    function loginAsVet() {
        // Redirect to the vet login page
        window.location.href = 'vetlogin.html';
    }


    function redirectToBooking(doctorId) {
        // Redirect to the vetap1.html page with the doctorId as a query parameter
        window.location.href = 'vetap1.html?doctorId=' + doctorId;
    }
</script>


</body>

</html>
