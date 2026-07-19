<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

$mail = new PHPMailer(true);

try {

$mail->isSMTP();

$mail->Host = 'smtp.gmail.com';

$mail->SMTPAuth = true;

$mail->Username =
'maintenancetracker2026@gmail.com';

$mail->Password =
'dfxn wqem ocey llgp';

$mail->SMTPSecure = 'tls';

$mail->Port = 587;

$mail->setFrom(
'maintenancetracker2026@gmail.com',
'Maintenance Tracker'
);

$mail->addAddress(
'rulstarrs@gmail.com'
);

$mail->Subject =
'Email Test';

$mail->Body =
'Congratulations! Email system is working.';

$mail->send();

echo "Email Sent Successfully";

}
catch(Exception $e){

echo "Error : ".
$mail->ErrorInfo;

}

?>