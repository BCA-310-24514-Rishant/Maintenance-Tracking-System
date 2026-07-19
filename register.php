<?php

include 'includes/db.php';
include 'includes/send_email.php';

if(isset($_POST['register'])){

    $name = $_POST['name'];
    if(!preg_match("/^[A-Za-z ]+$/", $name)){
    die("Name must contain only alphabets. Numbers and special characters are not allowed.");
}
    $email = $_POST['email'];
    $password = $_POST['password'];

// ADD THIS LINE (IMPORTANT)
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    if(
!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $password)
){

die("Password must contain:
Minimum 8 characters,
1 uppercase letter,
1 lowercase letter,
1 number,
1 special character.");
}
    $role = $_POST['role'];
$checkEmail = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE email='$email'"
);

if(mysqli_num_rows($checkEmail) > 0){

    echo "<script>
    alert('Email already registered. Please use another email.');
    window.location='register.php';
    </script>";

    exit();
}
    $sql = "INSERT INTO users(name,email,password,role,approval_status)
VALUES('$name','$email','$hashedPassword','$role','Pending')";

    if(mysqli_query($conn,$sql)){

    $adminQuery = mysqli_query(
        $conn,
        "SELECT email FROM users WHERE role='Admin' LIMIT 1"
    );

    $adminData = mysqli_fetch_assoc($adminQuery);

    if($adminData){

        sendEmail(
            $adminData['email'],
            "New User Registration Approval Required",
            "A new user has registered and is waiting for approval.<br><br>
            <b>Name:</b> ".$name."<br>
            <b>Email:</b> ".$email."<br>
            <b>Role:</b> ".$role."<br><br>
            Please login to Admin Panel and approve the user."
        );

    }

    echo "<script>alert('Registration successful. Please wait for admin approval.');</script>";
}
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link rel="stylesheet" href="css/style.css">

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
Smart Society Management
</h4>

<p style="text-align:center;">
Track complaints, assign technicians and monitor maintenance requests in real time.
</p>

<h1>Create Account</h1>

<p>
Join the smart maintenance management system and manage complaints efficiently.
</p>

<div class="auth-features">

<div>✔ Raise maintenance tickets</div>

<div>✔ Track ticket status</div>

<div>✔ Receive email notifications</div>

<div>✔ Easy complaint management</div>

</div>

</div>

<div class="auth-right">

<div class="auth-box">

<h2>Register</h2>

<p>Create your account</p>

<form method="POST">

<input
type="text"
name="name"
placeholder="Enter Full Name"
required
onkeypress="return onlyLetters(event)">

<input
type="email"
name="email"
placeholder="Enter Email"
required>

<div style="position:relative;">

<input
type="password"
id="password"
name="password"
placeholder="Enter Strong Password"
required>

<span
onclick="togglePassword()"
style="
position:absolute;
right:15px;
top:18px;
cursor:pointer;">
👁
</span>

</div>

<select name="role">

<option>Client</option>

<option>Admin</option>

<option>Technician</option>

</select>

<button name="register">

Register

</button>

</form>

<div class="auth-links">

Already have an account?

<a href="login.php">

Login

</a>

</div>

</div>

</div>

</div>

</div>

<script>

function onlyLetters(event){

let char = String.fromCharCode(event.which);

if(!/[A-Za-z ]/.test(char)){

alert("Only alphabets are allowed in Name");

return false;

}

return true;

}

</script>
<script>

function togglePassword(){

let pass =
document.getElementById("password");

if(pass.type==="password"){
    pass.type="text";
}else{
    pass.type="password";
}

}

</script>
</body>

</html>