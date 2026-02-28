<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$error = "";

/* VALIDATION */
if (empty($_POST['name']) || !preg_match('/^[a-zA-Z\s]+$/', $_POST['name'])) {
    $error .= "Invalid name. ";
}
if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $error .= "Invalid email. ";
}
if (empty($_POST['phone'])) {
    $error .= "Phone required. ";
}
if (empty($_POST['message'])) {
    $error .= "Message required. ";
}

if ($error !== "") {
    echo $error;
    exit;
}

/* SANITIZE */
$name = htmlspecialchars(trim($_POST['name']));
$email = htmlspecialchars(trim($_POST['email']));
$phone = htmlspecialchars(trim($_POST['phone']));
$message = htmlspecialchars(trim($_POST['message']));

$mail = new PHPMailer(true);

try {
    /* SMTP */
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'designernetcom@gmail.com';
    $mail->Password = 'zorekeuwtjyuqhdg'; // app password
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    /* ADMIN MAIL */
    $mail->setFrom('info@yourdomain.com', 'Website Contact');
    $mail->addAddress('clientemail@gmail.com');
    $mail->addReplyTo($email, $name);

    $mail->isHTML(true);
    $mail->Subject = 'New Contact Form Message';

    $mail->Body = "
    <table border='1' cellpadding='10'>
      <tr><td><b>Name</b></td><td>$name</td></tr>
      <tr><td><b>Email</b></td><td>$email</td></tr>
      <tr><td><b>Phone</b></td><td>$phone</td></tr>
      <tr><td><b>Message</b></td><td>$message</td></tr>
    </table>";

    $mail->send();

    /* AUTO-REPLY */
    $mail->clearAllRecipients();
    $mail->addAddress($email);
    $mail->Subject = 'Thanks for contacting us!';
    $mail->Body = "Hi $name,<br><br>Thanks for reaching out. Our team will contact you soon.<br><br>— Team";

    $mail->send();

    echo "sent";

} catch (Exception $e) {
    echo "Mailer Error: " . $mail->ErrorInfo;
}
?>
