<?php
// Get form data safely
$name          = isset($_POST['name']) ? trim($_POST['name']) : '';
$visitor_email = isset($_POST['email']) ? trim($_POST['email']) : '';
$message       = isset($_POST['message']) ? trim($_POST['message']) : '';

// Basic validation (optional but recommended)
if (empty($name) || empty($visitor_email) || empty($message)) {
    die('Please fill in all required fields.');
}

// Email settings
$email_from    = 'mildiplosports25@gmail.com';          // your domain email
$email_subject = 'New Form Submission';

// Build email body
$email_body  = "User Name: $name\n";
$email_body .= "User Email: $visitor_email\n";
$email_body .= "User Message:\n$message\n";

// IMPORTANT: set a real destination email
$to = 'mildiplosports25@gmail.com'; // <- change to the email where you want to receive messages

// Headers
$headers  = "From: $email_from\r\n";
$headers .= "Reply-To: $visitor_email\r\n";

// Send email
mail($to, $email_subject, $email_body, $headers);

// Redirect after sending
header("Location: Contact.html");
exit;
?>