<!DOCTYPE html>
<html lang="en">
<head>
   <style>
body {
    font-family: 'Arial', sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

form {
    max-width: 600px;
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

label {
    display: block;
    margin-bottom: 8px;
}

textarea,
input[type="file"] {
    width: 100%;
    padding: 8px;
    margin-bottom: 10px;
    box-sizing: border-box;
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

.error-message {
    color: #ff0000;
    margin-top: 10px;
}

#previewImage,
#previewVideo {
    margin-top: 10px;
}

</style> <!-- Add your existing head content here -->
</head>
<body>
    <form id="messageForm" action="process_message.php" method="post" enctype="multipart/form-data">
        <label for="message">Message:</label>
        <textarea id="message" name="message" rows="4" cols="50"></textarea>
        <br>

        <!-- File inputs for image and video -->
        <label for="image">Image:</label>
        <input type="file" id="image" name="image">
        <img id="previewImage" src="" alt="Preview Image" style="max-width: 300px; display: none;">
        <br><br>
        
        <label for="video">Video:</label>
        <input type="file" id="video" name="video">
        <video id="previewVideo" width="320" height="240" controls style="display: none;">
            Your browser does not support the video tag.
        </video>
        <br><br>

        <input type="submit" value="Send Message">
        <div id="errorMessage" class="error-message"></div>
    </form>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        // Add JavaScript code for previewing image and video
        $(document).ready(function() {
            $('#image').change(function() {
                previewImage(this);
            });

            $('#video').change(function() {
                previewVideo(this);
            });

            function previewImage(input) {
                var file = input.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#previewImage').attr('src', e.target.result);
                        $('#previewImage').css('display', 'block');
                    };
                    reader.readAsDataURL(file);
                }
            }

            function previewVideo(input) {
                var file = input.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#previewVideo').attr('src', e.target.result);
                        $('#previewVideo').css('display', 'block');
                    };
                    reader.readAsDataURL(file);
                }
            }
        });
    </script>
</body>
</html>
