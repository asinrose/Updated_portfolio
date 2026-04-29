<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'config.php';
require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mail = new PHPMailer(true);

    try {
        // SMTP setup
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = EMAIL;
        $mail->Password = PASSWORD;
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // SMTPDebug disabled for production to prevent raw logs on frontend
        $mail->SMTPDebug = 0;

        // Sender & Receiver
        $mail->setFrom(EMAIL, 'Portfolio');
        $mail->addAddress(EMAIL);
        
        // Add Reply-To so you can reply directly to the user who filled the form
        $userEmail = $_POST['email'] ?? '';
        $userName = $_POST['name'] ?? '';
        if (filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
            $mail->addReplyTo($userEmail, $userName);
        }

        // Content
        $mail->isHTML(false);
        $mail->Subject = 'New Portfolio Message';

        $body = "Name: " . ($_POST['name'] ?? '') . "\n";
        $body .= "Email: " . ($_POST['email'] ?? '') . "\n\n";
        $body .= "Message:\n" . ($_POST['message'] ?? '');

        $mail->Body = $body;

        if ($mail->send()) {
            echo "Message Sent Successfully!";
        } else {
            echo "Mailer Error: " . $mail->ErrorInfo;
        }

    } catch (Exception $e) {
        echo "Error: " . $mail->ErrorInfo;
    }
}
?>