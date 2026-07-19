<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__.'/../PHPMailer/Exception.php';
require_once __DIR__.'/../PHPMailer/PHPMailer.php';
require_once __DIR__.'/../PHPMailer/SMTP.php';

function sendEmail($to, $subject, $message)
{
    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'maintenancetracker2026@gmail.com';

        $mail->Password = 'dfxn wqem ocey llgp';

        $mail->SMTPSecure = 'tls';

        $mail->Port = 587;

        $mail->Timeout = 10;
$mail->SMTPKeepAlive = false;

        $mail->setFrom(
    'maintenancetracker2026@gmail.com',
    'Maintenance Tracker'
);

        $mail->addAddress($to);

        $mail->isHTML(true);

        $mail->Subject = $subject;

        $mail->Body = $message;

        $mail->send();

        return true;

    } catch (Exception $e) {

        return false;

    }
}
?>