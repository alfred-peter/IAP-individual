<?php
// mail.php - Handles email validation and sending

// Function to validate email address
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to send welcome email (simulated in this example)
function sendWelcomeEmail($email, $name) {
    // In a real application, this would actually send an email
    // For demonstration purposes, we'll just simulate it
    
    $logMessage = date('Y-m-d H:i:s') . " - Email sent to: $name <$email>\n";
    file_put_contents('email_log.txt', $logMessage, FILE_APPEND);
    
    return true; // Simulate successful email sending
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['name'])) {
    $email = isset($_POST['email']) ? $_POST['email'] : "alfredkilonzo10@gmail.com";
    $name = $_POST['name'];
    
    // If no email is provided, use the default email
    if (empty($email)) {
        $email = "alfredkilonzo10@gmail.com";
    }
    
    if (validateEmail($email)) {
        if (sendWelcomeEmail($email, $name)) {
            // Redirect back with success message
            header("Location: index.html?message=Welcome+email+sent+successfully+to+$name+at+$email&success=1");
            exit();
        } else {
            header("Location: index.html?message=Failed+to+send+welcome+email&success=0");
            exit();
        }
    } else {
        header("Location: index.html?message=Invalid+email+address:+$email&success=0");
        exit();
    }
} else {
    header("Location: index.html");
    exit();
}
?>