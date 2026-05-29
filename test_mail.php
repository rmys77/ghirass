<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'khaldiromaissae7@gmail.com';    // replace with your Gmail
    $mail->Password   = 'odbgnsrfewyioelv';        // replace with App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;
    $mail->SMTPDebug  = 2;                          // shows detailed error

    $mail->setFrom('khaldiromaissae7@gmail.com', 'Ghiras Test');
    $mail->addAddress('khaldiromaissae7@gmail.com');
    $mail->Subject = 'Test Email from Ghiras';
    $mail->Body    = 'If you see this, Gmail is working!';

    $mail->send();
    echo '✅ Email sent successfully!';

} catch (Exception $e) {
    echo '❌ Error: ' . $mail->ErrorInfo;
}
?>