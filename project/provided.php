
        // Additional condition for a successful user login
        $userData = $resultUser->fetch_assoc();
        if (!empty($userData['contactno'])) {
            echo "id number provided: " . $userData['id'];
            // You can add more conditions or actions here
        } else {
            echo "\ID is not provided.";
            // You can add more conditions or actions here
        }

        // You can redirect to the user panel or perform other actions here
    } else {
        echo "Invalid username or password";
    }