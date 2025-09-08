<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farm Cows</title>
    <script>
        function handleFormSubmit(event) {
            event.preventDefault(); // Prevent the default form submission

            var formData = new FormData(document.getElementById('cowForm'));

            fetch('process_cow.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    // Optionally, you can perform additional actions on success
                    // For example, reset the form: document.getElementById('cowForm').reset();
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
    <style>
        body {
            background: url('cow.jpg') center/cover no-repeat;
            font-family: 'Arial', sans-serif;
            margin: 100px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
           
        }

        form {
            background: linear-gradient(45deg, rgba(255, 255, 255, 0.8), rgba(211, 224, 234, 2));
            padding: 20px;
            border-radius: 25px;
            box-shadow: 0 0 20px rgba(0.7, 0.7, 0.7, 0.7);
            width: 600px;
            position: relative;
            margin-top: 90px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #9E00BB;
        }

        input, select, textarea {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #bdc3c7;
            border-radius: 5px;
            background-color: #ecf0f1;
            color: #34495e;
            display: inline-block;
        }

        button {
            background-color: #3498db;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #2980b9;
        }

        .cow-card {
            display: flex;
            margin: 20px;
            padding: 20px;
            background: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .cow-image {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 20px;
        }

        .cow-details {
            flex-grow: 1;
        }
    </style>
</head>
<body>
    <form id="cowForm" action="process_cform.php" method="post" enctype="multipart/form-data">
        <!-- Removed Cow Name field -->
<label for="seller_id">Seller ID:</label>
        <input type="text" id="seller_id" name="seller_id" placeholder="eg:xx[Sxx]" required>

        <label for="cowAge">Cow Age:</label>
        <input type="text" id="cowAge" name="cowAge">

        <label for="cowColor">Cow Color:</label>
        <input type="text" id="cowColor" name="cowColor">

        <label for="cowBreed">Cow Breed:</label>
        <input type="text" id="cowBreed" name="cowBreed" required>

        <label for="cowWeight">Cow Weight:</label>
        <input type="text" id="cowWeight" name="cowWeight">

        <label for="cowBirthdate">Cow Birthdate:</label>
        <input type="date" id="cowBirthdate" name="cowBirthdate">

        <label for="cowHealthStatus">Health Status:</label>
        <select id="cowHealthStatus" name="cowHealthStatus">
            <option value="Healthy">Healthy</option>
            <option value="Sick">Sick</option>
            <option value="Under Treatment">Under Treatment</option>
        </select>
<label for="milkQuantity">Milk Quantity per Day:</label>
<input type="text" id="milkQuantity" name="milkQuantity">

        
        <label for="cowAmount">Cow Amount:</label>
        <input type="text" id="cowAmount" name="cowAmount" required>

        <label for="cowImage">Cow Image:</label>
        <input type="file" id="cowImage" name="cowImage" accept="image/*">
<label for="cowDescription">Cow Description:</label>
        <textarea id="cowDescription" name="cowDescription" rows="5" cols="70"></textarea>

        <button type="submit">Add Cow</button>
    </form>
</body>
</html>
