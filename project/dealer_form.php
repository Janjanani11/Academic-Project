
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dairy Products Dealership Application</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('mibg.jpg') center/cover fixed no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        section {
            position: relative;
            padding: 20px;
            border-radius: 10px;
            max-width: 600px;
            width: 100%;
            box-sizing: border-box;
            text-align: left;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            color: #000;
            margin-bottom: 20px;
        }

        section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 60%;
            height: 100%;
            background: inherit;
            filter: blur(10px);
            pointer-events: none;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        fieldset {
            margin-top: 20px;
            display: none;
        }

        fieldset.active {
            display: block;
        }

        fieldset legend {
            font-weight: bold;
            color: #222;
        }

        button {
            background-color: #3498db;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
            margin-top: 10px;
        }

        button:hover {
            background-color: #2980b9;
        }

        label {
            margin-top: 10px;
            display: block;
        }
    </style>

    <script>
    function validateForm() {
        // Additional validation conditions
        var phone = document.forms["dealershipForm"]["phone"].value;
        if (phone.length !== 10 || isNaN(phone)) {
            alert("Phone number must be a 10-digit number.");
            return false;
        }

        // Check required fields
        var inputs = document.querySelectorAll('input, textarea');
        for (var i = 0; i < inputs.length; i++) {
            if (inputs[i].hasAttribute('required') && inputs[i].value.trim() === '') {
                alert("All fields must be filled.");
                return false;
            }
        }

        // Check photo formats
        var photoInput = document.forms["dealershipForm"]["personalImage"];
        var signatureInput = document.forms["dealershipForm"]["signature"];
        var shopImageInput = document.forms["dealershipForm"]["shopImage"];

        if (!isValidImageFormat(photoInput) || !isValidImageFormat(signatureInput) || !isValidImageFormat(shopImageInput)) {
            alert("Upload photos must be in image formats (JPG, JPEG, PNG, GIF) or PDF.");
            return false;
        }

        // Additional logic for text location goes here...
        // No alert here, as you mentioned you don't want it.

        return true;
    }

    function isValidImageFormat(input) {
        var allowedFormats = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
        var fileName = input.value.toLowerCase();
        var fileExtension = fileName.split('.').pop();
        return allowedFormats.includes(fileExtension);
    }

    function nextSection(currentSection, nextSection) {
        currentSection.classList.remove("active");
        nextSection.classList.add("active");
    }

    function skipSection(currentSection, previousSection) {
        currentSection.classList.remove("active");
        previousSection.classList.add("active");
    }
</script>
</head>
<body>

    <section>
        <form name="dealershipForm" method="post" action="store_data.php" onsubmit="return validateForm()" enctype="multipart/form-data">
            <!-- Section 1: Personal Information -->
            <fieldset class="active">
                <legend>Personal Information</legend>
                <label for="firstName">First Name:</label>
                <input type="text" name="firstName" required>

                <label for="lastName">Last Name:</label>
                <input type="text" name="lastName" required>

                <label for="email">Email Address:</label>
                <input type="email" name="email" required>

                <label for="phone">Phone Number:</label>
                <input type="tel" name="phone" required>

                <label for="address">Address:</label>
                <textarea name="address" rows="4" required></textarea>

                <label for="dob">Date of Birth:</label>
                <input type="date" name="dob" required>

                <label for="personalImage">Upload Personal Image:</label>
                <input type="file" name="personalImage" accept="image/*" required>

                <label for="signature">Signature:</label>
                <input type="file" name="signature" accept="image/*" required>

                <button type="button" onclick="nextSection(this.parentElement, this.parentElement.nextElementSibling)">Next</button>
            </fieldset>

             <fieldset>
                <legend>Business Details</legend>
                <label for="locationOfShop">Location of the Shop:</label>
                <input type="text" name="locationOfShop" placeholder="Enter your shop location" required>

                <!-- Placeholder for other fields in this section -->
                <label for="shopType">Shop Type:</label>
                <input type="text" name="shopType" required>

                <label for="shopSize">Shop Size (in sq. ft.):</label>
                <input type="number" name="shopSize" required>

                <label for="numFloors">Which floor is your shop located on?</label>
                <input type="text" name="numFloors" required>

                <label for="whyDealership">Why do you want the dealership?</label>
                <input type="text" name="whyDealership" required>

                <label for="ownerName">Name of the owner:</label>
                <input type="text" name="ownerName" required>

                <label for="shopName">Shop Name:</label>
                <input type="text" name="shopName" required>

                <label for="contactInformation">Contact Information:</label>
                <input type="text" name="contactInformation" required>

                <label for="shopImage">Upload Shop Image:</label>
                <input type="file" name="shopImage" accept="image/*" required>

                <label for="proofForShop">Upload Proof for Shop:</label>
                <input type="file" name="proofForShop" accept="image/*" required>

                <button type="button" onclick="nextSection(this.parentElement, this.parentElement.nextElementSibling)">Next</button>
                <button type="button" onclick="skipSection(this.parentElement, this.parentElement.previousElementSibling)">Back</button>
            </fieldset>

            <!-- Section 3: Equipment and Facilities -->
            <fieldset>
                <legend>Equipment and Facilities</legend>

                <!-- Placeholder for fields related to equipment and facilities -->
                <label for="refrigerationDetails">Refrigeration Equipment Details:</label>
                <textarea name="refrigerationDetails" rows="4" required></textarea>

                <label for="storageFacilities">Storage Facilities:</label>
                <textarea name="storageFacilities" rows="4" required></textarea>

                <div style="display: flex; align-items: center; margin-bottom: 16px;">
                    <label style="margin-right: 10px;">Have you ever declared bankruptcy?</label>
                    <input type="radio" name="bankruptcy" value="Yes" required> Yes
                    <input type="radio" name="bankruptcy" value="No" required> No
                </div>

                <div style="display: flex; align-items: center; margin-bottom: 16px;">
                    <label style="margin-right: 10px;">Have you ever been convicted of a felony?</label>
                    <input type="radio" name="felony" value="Yes" required> Yes
                    <input type="radio" name="felony" value="No" required> No
                </div>

                <label for="hearingAboutOpportunity">How did you hear about our dairy products dealership opportunity?</label>
                <input type="text" name="hearingAboutOpportunity">

                <button type="button" onclick="skipSection(this.parentElement, this.parentElement.previousElementSibling)">Back</button>
                <button type="submit">Submit</button>
            </fieldset>
        </form>

</body>
</html>