<?php
session_start();
include 'includes/db.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0){

        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row['password'])){

            if($row['approval_status'] != "Approved"){

                $error = "Your account is waiting for admin approval.";

            }else{

                $_SESSION['user'] = $row['name'];
                $_SESSION['role'] = $row['role'];
                $_SESSION['email'] = $row['email'];

                if($row['role'] == "Admin"){
                    header("Location: admin_dashboard.php");
                    exit();
                }
                elseif($row['role'] == "Client"){
                    header("Location: client_dashboard.php");
                    exit();
                }
                elseif($row['role'] == "Technician"){
                    header("Location: technician_dashboard.php");
                    exit();
                }
            }

        }else{
            $error = "Invalid password";
        }

    }else{
        $error = "Email not found";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Login</title>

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

<h1>Welcome Back</h1>

<p>
Smart society maintenance system to manage complaints, assign technicians, track progress and generate reports.
</p>

<div class="auth-features">

<div>✔ Track maintenance tickets</div>
<div>✔ Assign technicians</div>
<div>✔ Email notifications</div>
<div>✔ Generate reports</div>

</div>

</div>

<div class="auth-right">

<div class="auth-box">

<h2>Login</h2>

<p>Sign in to continue</p>
<?php if(isset($error)){ ?>

<div class="error-alert">
<?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

<input type="email" name="email" placeholder="Enter your email" required>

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

<button name="login">Login</button>

</form>

<div class="auth-links">

<a href="forgot_password.php">Forgot Password?</a>
<br><br>
<span>Don’t have an account?</span>
<a href="register.php">Register</a>

</div>

</div>

</div>

</div>

</div>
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