<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$error = "";

/* =====================
   VALIDATION
===================== */

if (empty($_POST['name']) || !preg_match('/^[a-zA-Z\s]+$/', trim($_POST['name']))) {
    $error .= "Invalid name. ";
}

if (empty($_POST['email']) || !filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL)) {
    $error .= "Invalid email address. ";
}

if (empty($_POST['phone'])) {
    $error .= "Phone number is required. ";
}

if (empty($_POST['message'])) {
    $error .= "Message cannot be empty. ";
}

/* =====================
   PROCESS FORM
===================== */

if ($error === "") {

    // Sanitize inputs
    $name    = htmlspecialchars(trim($_POST['name']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $phone   = htmlspecialchars(trim($_POST['phone']));
    $message = htmlspecialchars(trim($_POST['message']));

    $mail = new PHPMailer(true);

    try {
        /* SMTP CONFIG */
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'designernetcom@gmail.com'; // SMTP email
        $mail->Password   = 'zorekeuwtjyuqhdg';          // App password
        $mail->SMTPSecure = 'ssl';
        $mail->Port       = 465;

        /* ADMIN MAIL */
        $mail->setFrom('director@fdgroup.co.in', 'FD Group');
        $mail->addAddress('director@fdgroup.co.in'); // Client email
        $mail->addReplyTo($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'New Contact Form Submission';

        $mail->Body = "
        <html>
        <body>
            <table border='1' cellpadding='10' cellspacing='0' width='100%'>
                <tr>
                    <td colspan='2' style='background:#0f172a;color:#fff;font-size:18px;'>
                        <strong>New Inquiry Received</strong>
                    </td>
                </tr>
                <tr><td><strong>Name</strong></td><td>{$name}</td></tr>
                <tr><td><strong>Email</strong></td><td>{$email}</td></tr>
                <tr><td><strong>Phone</strong></td><td>{$phone}</td></tr>
                <tr><td><strong>Message</strong></td><td>{$message}</td></tr>
            </table>
        </body>
        </html>";

        $mail->send();

        /* AUTO-REPLY TO USER */
        $mail->clearAllRecipients();
        $mail->addAddress($email);

        $mail->Subject = 'Thanks for contacting us!';
        $mail->Body = "
        <html>
        <body>
            <p>Hey <strong>{$name}</strong>, 👋</p>
            <p>Thanks for reaching out to us.</p>
            <p>We’ve received your message and our team will get back to you shortly.</p>
            <br>
            <p>Cheers,<br><strong>Team</strong></p>
        </body>
        </html>";

        $mail->send();

        echo "sent";

    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }

} else {
    echo $error;
}
?>
