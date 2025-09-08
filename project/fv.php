<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farm Visit Registration</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to top, white, #4169E1);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>Education Institution Farm Visit Registration</h2>
        <form action="regp2.php" method="post">
            <label for="institution">Institution Type*:</label>
            <select name="institution" required>
                <option value="disabled">Select Institution Type</option>
                <option value="school">School</option>
                <option value="college">College</option>
            </select>

            <label for="institution_name">Institution Name*:</label>
            <input type="text" name="institution_name" required>

            <label for="institution_email">Email ID*:</label>
            <input type="email" id="institution_email" name="institution_email" required>

            <label for="institution_contact">Contact Number*:</label>
            <input type="text" id="institution_contact" name="institution_contact" placeholder="Enter 10 digit contact number" required>

            <label for="visitors_count">Number of Visitors*:</label>
            <input type="number" name="visitors_count" min="1" required>

            <label for="visit_date">Tentative Date of Visit*:</label>
            <input type="date" id="Test_Date" name="visit_date" required>

            <label for="intention">Intention of Visit*:</label>
            <input type="text" name="intention" required>

            <label for="comments">Comments:</label>
            <textarea name="comments" rows="4"></textarea>

            <input type="submit" value="Submit">
            <input type="reset" value="Reset">
        </form>
    </div>
</body>

</html>
