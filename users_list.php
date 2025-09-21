<?php
// users_list.php - Displays numbered list of users from database

// Database connection
$servername = "localhost";
$username = "root";  // Default XAMPP username
$password = "";      // Default XAMPP password (empty)
$dbname = "task_app_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch users in ascending order
$sql = "SELECT id, name, email FROM users ORDER BY name ASC";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Registered Users</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h2 { color: #333; }
        ol { background-color: #f9f9f9; padding: 20px; border-radius: 5px; }
        li { padding: 5px; margin: 5px 0; }
        .container { max-width: 800px; margin: 0 auto; }
        .back-link { display: inline-block; margin-top: 20px; padding: 10px; background: #4CAF50; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Registered Users List</h2>
        
        <?php
        if ($result->num_rows > 0) {
            echo "<ol>"; // Ordered list for numbering
            
            // Output data of each row
            $count = 1;
            while($row = $result->fetch_assoc()) {
                echo "<li><strong>" . htmlspecialchars($row["name"]) . "</strong> - " . 
                     htmlspecialchars($row["email"]) . " (ID: " . $row["id"] . ")</li>";
                $count++;
            }
            
            echo "</ol>";
            echo "<p>Total users: " . ($count - 1) . "</p>";
        } else {
            echo "<p>No users found in the database.</p>";
            echo "<p>Run database_setup.sql in phpMyAdmin to add sample data.</p>";
        }
        ?>
        
        <a href="index.html" class="back-link">Back to Sign Up</a>
    </div>
</body>
</html>
<?php
$conn->close();
?>