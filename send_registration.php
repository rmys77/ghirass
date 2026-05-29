<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function sendTelegram($token, $chat_id, $text) {
    $url = "https://api.telegram.org/bot{$token}/sendMessage";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, [
        'chat_id'    => $chat_id,
        'text'       => $text,
        'parse_mode' => 'HTML'
    ]);
    curl_exec($ch);
    curl_close($ch);
}

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name       = htmlspecialchars($_POST['name'] ?? '');
    $country    = htmlspecialchars($_POST['country'] ?? '');
    $muslimType = htmlspecialchars($_POST['muslimType'] ?? '');
    $phone      = htmlspecialchars($_POST['phone'] ?? '');
    $email      = htmlspecialchars($_POST['email'] ?? '');
    $custom     = htmlspecialchars($_POST['customSubject'] ?? '');
    $notes = htmlspecialchars($_POST['notes'] ?? '');

    $subject = '';
    if (!empty($_POST['revertSubject'])) {
        $subject = htmlspecialchars($_POST['revertSubject']);
    } elseif (!empty($_POST['bornMuslimSubject'])) {
        $subject = htmlspecialchars($_POST['bornMuslimSubject']);
    }

    // ===== YOUR CREDENTIALS =====
    $your_email       = 'khaldiromaissae7@gmail.com';
    $gmail_password   = 'odbgnsrfewyioelv';
    $telegram_token   = '8835384035:AAFKUYrWUfruC34G0j8zODCQGHjm494jXVY';
    $telegram_chat_id = '8285931518';

    $message = "
    New Private Class Registration
    --------------------------------
    Name:     $name
    Country:  $country
    Type:     $muslimType
    Phone:    $phone
    Email:    $email
    Subject:  $subject
    Notes:    $custom
     Notes:    $notes
    --------------------------------
    ";

    $success = true;

    // ===== SEND GMAIL =====
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $your_email;
        $mail->Password   = $gmail_password;
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom($your_email, 'Ghiras Academy');
        $mail->addAddress($your_email);
        $mail->Subject = 'New Private Class Registration - ' . $name;
        $mail->Body    = $message;
        

        $mail->send();
    } catch (Exception $e) {
        $success = false;
    }

    // ===== SEND TELEGRAM =====
    $tg_message = "📩 <b>New Private Class Registration!</b>
👤 Name: $name
🌍 Country: $country
📞 Phone: $phone
📧 Email: $email
🕌 Type: $muslimType
📚 Subject: $subject
📝 Notes: $custom";
📝 Notes: $notes

    sendTelegram($telegram_token, $telegram_chat_id, $tg_message);

    echo json_encode(['success' => $success]);
    exit;
}
?>