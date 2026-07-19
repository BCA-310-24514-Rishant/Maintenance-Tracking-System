<?php

session_start();
include 'includes/db.php';

if(!isset($_SESSION['email'])){
    header("Location: login.php");
}

$email = $_SESSION['email'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($result);

if(isset($_POST['change_password'])){

    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if(!password_verify($current_password, $user['password'])){
        $error = "Current password is incorrect";
    }
    elseif($new_password != $confirm_password){
        $error = "New password and confirm password do not match";
    }
    elseif(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $new_password)){
        $error = "Password must contain 8+ characters, uppercase, lowercase, number and special character";
    }
    else{
        $hashedPassword = password_hash($new_password, PASSWORD_BCRYPT);

        mysqli_query(
            $conn,
            "UPDATE users SET password='$hashedPassword' WHERE email='$email'"
        );

        $success = "Password changed successfully";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Change Password</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>My Account</h2>

<a href="profile.php">
<i class="fa-solid fa-user"></i>
My Profile
</a>

<a href="<?php echo strtolower($_SESSION['role']); ?>_dashboard.php">
<i class="fa-solid fa-house"></i>
Dashboard
</a>

<a href="logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>Change Password</h2>

<div class="header-center">
Update your account password securely
</div>

<div class="header-right">

<a href="logout.php" class="logout-btn">
Logout
</a>

</div>

</div>

<div class="card chart-card">

<h3>
<i class="fa-solid fa-key"></i>
Password Details
</h3>

<?php if(isset($error)){ ?>
<div class="error-alert">
<?php echo $error; ?>
</div>
<?php } ?>

<?php if(isset($success)){ ?>
<div class="success-alert">
<?php echo $success; ?>
</div>
<?php } ?>

<form method="POST">

<label>Current Password</label>
<input type="password" name="current_password" required>

<label>New Password</label>
<input type="password" name="new_password" required>

<label>Confirm New Password</label>
<input type="password" name="confirm_password" required>

<button name="change_password" class="complete-btn">
<i class="fa-solid fa-key"></i>
Change Password
</button>

</form>

</div>

</div>

</body>
</html>