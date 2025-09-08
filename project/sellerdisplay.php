
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cow Sellers Table</title>
    <style> body {
            font-family: 'Arial', sans-serif;
            margin: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
             padding:30px;  
           }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #3498db;
            color: white;
        }

        img {
            max-width: 100px;
            max-height: 100px;
        }

        .delete-btn {
            background-color: #e74c3c;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
.btn-success {
      background-color: blue;
      color: #fff;
      border: 1px solid #white;
    }

    .btn-danger {
      background-color: white;
      color: black;
      border: 1px solid black;
      padding-left:25px;
      padding-right:25px;
    }

    .btn-primary {
      background-color: blue;
      color: #fff;
      border: 1px solid white;
    }

    /* Blinking animation for approved rows */
    @keyframes blinkApproved {
      0%,
      50%,
      100% {
        background-color: #98FF98;
      }

      25%,
      75% {
        background-color: white;
      }
    }

    /* Blinking animation for rejected rows */
    @keyframes blinkRejected {
      0%,
      50%,
      100% {
        background-color: #F67280;
      }

      25%,
      75% {
        background-color: white;
      }
    }

    /* Apply blinking animation to rows with the 'approved' class */
    tr.approved td {
      animation: blinkApproved 2s infinite;
    }

    /* Apply blinking animation to rows with the 'rejected' class */
    tr.rejected td {
      animation: blinkRejected 2s infinite;
    }

   
  /* Add this CSS for the delete button */
  .btn-warning {
    background-color: #f39c12;
    color: #fff;
    border: 1px solid #f39c12;
  }

  .btn-warning:hover {
    background-color: #e08e0b;
    color: #fff;
    border: 1px solid #e08e0b;
  }



    /* New style for pop-up message */
    .popup-message {
      display: none;
      position: fixed;
      top: 9%;
      right: 0%;
      transform: translate(-50%, -50%);
      padding: 20px;
      background-color: black;
      color: white;
      border-radius: 5px;
      
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
    }
 h2 {
            text-align: left;
            font-size: 40px;
            text-transform: uppercase;
            margin-bottom: 20px;
            animation: blinkColorChange 2s infinite;
        }

        @keyframes blinkColorChange {
            0% {
                color: #9E00BB;
            }

            50% {
                color: #ff0000; /* Change color at 50% */
            }

            100% {
                color: black;
            }
        }

    </style>
</head>

<body>
    <?php include('sellers_table.php'); ?>
    
    <script>
        function deleteSeller(id) {
            if (confirm("Are you sure you want to delete this seller?")) {
                var xhttp = new XMLHttpRequest();
                xhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        var response = this.responseText;
                        alert(response);
                        updateTable();
                    }
                };
                xhttp.open("POST", 'delete.php', true);
                xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhttp.send("delete_id=" + id);
            }
        }

        function updateTable() {
            var tableContainer = document.getElementById('table-container');
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    tableContainer.innerHTML = this.responseText;
                }
            };
            xhttp.open("GET", 'sellers_table.php', true);
            xhttp.send();
        }
    </script>
</body>

</html>