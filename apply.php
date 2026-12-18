
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request.");
}

$name = trim($_POST['name'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$phone = trim($_POST['phone'] ?? '');
$position = trim($_POST['position'] ?? '');
$experience = trim($_POST['experience'] ?? '');
$message = trim($_POST['message'] ?? '');

if (!$name || !$email || !$phone || !$position || !$experience) {
    exit("Please fill all required fields.");
}

if (
    empty($_FILES['resume']) ||
    $_FILES['resume']['error'] !== UPLOAD_ERR_OK
) {
    exit("Please upload a valid resume.");
}

$file = $_FILES['resume'];

if ($file['size'] > 5 * 1024 * 1024) {
    exit("Resume must be smaller than 5 MB.");
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);

$allowed = [
    'pdf' => 'application/pdf',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];

$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!isset($allowed[$extension]) || $mime !== $allowed[$extension]) {
    exit("Only PDF, DOC and DOCX files are allowed.");
}

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();

    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    // Your company Gmail address
    $mail->Username = 'irinetechologies@gmail.com';

    // Use your Google App Password, NOT your Gmail password
    $mail->Password = 'YOUR_GMAIL_APP_PASSWORD';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom(
        'irinetechologies@gmail.com',
        'IRINE TECHNOLOGIES Careers'
    );

    $mail->addAddress('irinetechologies@gmail.com');

    // Applicant email for reply
    $mail->addReplyTo($email, $name);

    $mail->isHTML(true);
    $mail->Subject = 'New Job Application - ' . $position;

    $mail->Body = "
        <h2>New Career Application</h2>
        <p><b>Name:</b> " . htmlspecialchars($name) . "</p>
        <p><b>Email:</b> " . htmlspecialchars($email) . "</p>
        <p><b>Phone:</b> " . htmlspecialchars($phone) . "</p>
        <p><b>Position:</b> " . htmlspecialchars($position) . "</p>
        <p><b>Experience:</b> " . htmlspecialchars($experience) . "</p>
        <p><b>Message:</b><br>" .
            nl2br(htmlspecialchars($message)) . "</p>
    ";

    $mail->addAttachment(
        $file['tmp_name'],
        basename($file['name'])
    );

    $mail->send();

    echo "<script>
        alert('Application submitted successfully!');
        window.location.href='index.html';
    </script>";

} catch (Exception $e) {

    error_log($mail->ErrorInfo);
    http_response_code(500);
    echo "Sorry, your application could not be sent. Please try again.";

}
?>
