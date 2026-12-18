
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request.");
}

// Get form data
$name = trim($_POST['name'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validate fields
if (!$name || !$email || !$phone || !$subject || !$message) {
    exit("Please fill all required fields.");
}

$mail = new PHPMailer(true);

try {

    // SMTP Settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    $mail->Username = 'irinetechologies@gmail.com';

    // Gmail App Password
    $mail->Password = 'YOUR_GMAIL_APP_PASSWORD';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Sender
    $mail->setFrom(
        'irinetechologies@gmail.com',
        'IRINE TECHNOLOGIES Website'
    );

    // Receiver
    $mail->addAddress('irinetechologies@gmail.com');

    // Reply to customer
    $mail->addReplyTo($email, $name);

    // Email Content
    $mail->isHTML(true);

    $mail->Subject = 'New Contact Enquiry - ' . $subject;

    $mail->Body = "
        <h2>New Website Contact Enquiry</h2>

        <p><b>Name:</b> " . htmlspecialchars($name) . "</p>

        <p><b>Email:</b> " . htmlspecialchars($email) . "</p>

        <p><b>Phone:</b> " . htmlspecialchars($phone) . "</p>

        <p><b>Subject:</b> " . htmlspecialchars($subject) . "</p>

        <p><b>Message:</b><br>" .
        nl2br(htmlspecialchars($message)) . "</p>
    ";

    $mail->AltBody =
        "Name: $name\n" .
        "Email: $email\n" .
        "Phone: $phone\n" .
        "Subject: $subject\n" .
        "Message: $message";

    // Send Email
    $mail->send();

    // Redirect after success
    header("Location: thank-you.html");
    exit;

} catch (Exception $e) {

    error_log($mail->ErrorInfo);

    http_response_code(500);

    echo "Sorry! Your message could not be sent. Please try again.";

}
?>
