<?php

include 'includes/db.php';
include 'includes/send_email.php';

if(isset($_POST['submit'])){

    $email = $_POST['email'];

    $token = bin2hex(random_bytes(16));

    $sql = "UPDATE users
            SET reset_token='$token'
            WHERE email='$email'";

    mysqli_query($conn,$sql);

    $link =
    "http://localhost/maintenance-tracker/reset_password.php?token=".$token;

    sendEmail(

    $email,

    "Reset Password",

    "Click the link below to reset your password:<br><br>".$link

    );

    $message = "Reset link sent successfully.";

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Forgot Password</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="auth-page">

<div class="auth-wrapper">

<div class="auth-left">

<h3>
<i class="fa-solid fa-screwdriver-wrench"></i>
Maintenance Tracker
</h3>

<img
src="https://cdn-icons-png.flaticon.com/512/2422/2422606.png"
class="auth-img">

<h4 style="text-align:center;">
Password Recovery
</h4>

<p style="text-align:center;">
Enter your registered email and receive a secure password reset link.
</p>

<div class="auth-features">

<div>✔ Secure reset link</div>
<div>✔ Email verification</div>
<div>✔ Quick password recovery</div>
<div>✔ Safe account access</div>

</div>

</div>

<div class="auth-right">

<div class="auth-box">

<h2>Forgot Password</h2>

<p>Enter your email to receive reset link</p>
<?php if(isset($message)){ ?>

<div class="success-alert">
<?php echo $message; ?>
</div>

<?php } ?>

<form method="POST">

<input
type="email"
name="email"
placeholder="Enter Registered Email"
required>

<button name="submit">
Send Reset Link
</button>

</form>

<div class="auth-links">

<a href="login.php">
Back to Login
</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>