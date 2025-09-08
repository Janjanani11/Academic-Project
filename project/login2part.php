elseif ($resultAdmin->num_rows > 0) {
        echo "<h2>Admin Login successful!</h2>";
echo "<form method='post' action='logout.php'>";
        echo "<input type='submit' value='Logout'>";
        echo "</form>";

echo "<form method='post' action='logout.php'>";
        echo "<input type='submit' value='Logout'>";
        echo "</form>";
    } else {
        echo "Invalid login credentials";
    }
}



