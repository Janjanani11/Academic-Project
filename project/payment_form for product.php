<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Form</title>
<style>
body {
   
            margin: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
    
    font-family: 'Arial', sans-serif;
    color: black;
}


.container {
             background: rgba(255, 255, 255, 0.5); /* Semi-transparent white background */
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 0 20px rgba(0.7, 0.7, 0.7, 0.7);
            width: 800px;
            position: flex;
             
            display: flex; /* Added flex display for positioning */
           box-shadow: 0 0 10px rgba(0, 0, 0, 0.3); /* Adding a shadow effect */
        }

        .form-container img {
            width: 100px; /* Adjust the width as needed */
            margin: 40px;
            height:500px;
            display:flex; /* Adjust the margin as needed */
            margin-top:15%;
        }

.inputBox {
    margin-bottom: 20px;
}

.inputBox span {
    display: block;
    margin-bottom: 5px;
}

.inputBox input,
.inputBox select {
    width: 100%;
    padding: 8px;
    box-sizing: border-box;
    border: 2px solid #ffa500; /* Orange border */
    border-radius: 5px;
    background: rgba(255, 255, 255, 0.3); /* Semi-transparent white background */
    color: #000; /* Black text color */
}

.flex {
    display: flex;
    justify-content: space-between;
}

.submit-btn {
    background-color: #ff4500; /* Orange-red color */
    color: #fff;
    padding: 10px 20px; /* Increased padding */
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px; /* Increased font size */
    transition: background-color 0.3s; /* Smooth transition */
}

.submit-btn:hover {
    background-color: #ff6347; /* Lighter shade of orange-red on hover */
}

.error-message {
    color: red;
}

.success-message {
    color: green;
}
.cvv-input {
            width: 50px;
            display: inline-block;
        }
</style>
</head>
<body>

<div class="container">
    <img src="pay1.jpg" alt="GIF Image">

    <form method="post" action="">
        <div class="row">
            <div class="col">
                <h3 class="title">Billing Address</h3>
                <div class="inputBox">
                    <span>Full Name:</span>
                    <input type="text" name="full_name" placeholder="John Doe" required>
                </div>
                <div class="inputBox">
                    <span>Email:</span>
                    <input type="email" name="email" placeholder="example@example.com" required>
                </div>
                <div class="inputBox">
                    <span>Address:</span>
                    <input type="text" placeholder="Room - Street - Locality" name="address" required>
                </div>
                <div class="inputBox">
                    <span>City:</span>
                    <select id="city" name="city" class="form-select" required>
                        <option value="">City</option>
                        <option value="Madurai">Madurai</option>
                         <option value="Coimbatore">Coimbatore</option>
                         <option value="Dindugal">Dindugal</option>
                         <option value="Erode">Erode</option>
                         <option value="Trichy">Trichy</option>
                    </select>
                </div>
                <div class="flex">
                    <div class="inputBox">
                        <span>State:</span>
                        <select id="state" name="state" class="form-select" required>
                            
                            <option value="Tamil Nadu">Tamil Nadu</option>
                            
                        </select>
                    </div>
                    <div class="inputBox">
                        <span>Zip Code:</span>
                        <input type="text" placeholder="123456" name="zip_code" required>
                    </div>
                </div>
            </div>

            <div class="col">
                <h3 class="title">Payment</h3>
                <div class="inputBox">
                    <span>Name on Card:</span>
                    <input type="text" placeholder="Mr. John Doe" name="name_on_card" required>
                </div>
                <div class="inputBox">
                    <span>Credit Card Number:</span>
                    <input type="text" placeholder="1111-2222-3333-4444" name="card_number" required>
                </div>
                <div class="inputBox">
                    <span>Exp Month:</span>
                    
<select name="expiryMonth">
 <option value="" selected disabled>Select Expiry Month</option>
  <option value="01">January</option>
  <option value="02">February</option>
  <option value="03">March</option>
  <option value="04">April</option>
  <option value="05">May</option>
  <option value="06">June</option>
  <option value="07">July</option>
  <option value="08">August</option>
  <option value="09">September</option>
  <option value="10">October</option>
  <option value="11">November</option>
  <option value="12">December</option>
</select>
                </div>
                <div class="flex">
                    <div class="inputBox">
                        <span>Exp Year:</span>
                        <select  name="expiryYear">
  <!-- Replace the range of years as needed -->
 <option value="" selected disabled>Select Expiry year</option>
  <option value="2024">2024</option>
  <option value="2025">2025</option>
  <option value="2026">2026</option>
  <option value="2027">2027</option>
  <option value="2028">2028</option>
  <option value="2029">2029</option>
  <option value="2030">2030</option>
  <option value="2031">2031</option>
  <option value="2032">2032</option>
  <option value="2033">2033</option>
</select>
                    </div>
<div class="inputBox">
                <span>CVV:</span>
                <input type="password" placeholder="123" name="cvv" required maxlength="3" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3);">
            </div>
           
                </div>
            </div>
        </div>

<input type="hidden" id="productIdInput" name="productId">
<input type="hidden" id="productNameInput" name="productName">
<input type="hidden" id="productCostInput" name="productCost">
        <input type="submit" value="PAY NOW" class="submit-btn">  <input type="submit" value="CANCEL" class="submit-btn"> 
       <input type="reset" value="RESET" class="submit-btn" align="middle">
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('form');
        const cvvInput = form.querySelector('[name="cvv"]');
        const cvvPlaceholder = document.querySelector('.cvv-input');

        cvvInput.addEventListener('input', function () {
            cvvPlaceholder.textContent = 'CVV';
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            // Validate each input field
            const fullName = form.querySelector('[name="full_name"]').value;
            const email = form.querySelector('[name="email"]').value;
            const address = form.querySelector('[name="address"]').value;
            const city = form.querySelector('[name="city"]').value;
            const state = form.querySelector('[name="state"]').value;
            const zipCode = form.querySelector('[name="zip_code"]').value;
            const nameOnCard = form.querySelector('[name="name_on_card"]').value;
            const cardNumber = form.querySelector('[name="card_number"]').value;
            const expiryMonth = form.querySelector('[name="expiryMonth"]').value;
            const expiryYear = form.querySelector('[name="expiryYear"]').value;
            const cvv = form.querySelector('[name="cvv"]').value;

            // Simple validation - check if any field is empty
            if (
                !fullName ||
                !email ||
                !address ||
                !city ||
                !state ||
                !zipCode ||
                !nameOnCard ||
                !cardNumber ||
                !expiryMonth ||
                !expiryYear ||
                !cvv
            ) {
                alert('Please fill in all the fields');
                return;
            }

            // Check if card number is 16 digits
            if (cardNumber.length !== 16) {
                alert('Please enter a valid 16-digit credit card number');
                return;
            }

            // You can add more specific validation based on your requirements

            // If all validations pass, you can proceed with the form submission
            // showAlert(); // Assuming showAlert is a function to display success message and redirect
        });
    });
</script>

</body>
</html>
