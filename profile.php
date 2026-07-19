<?php

session_start();
include 'includes/db.php';

if(!isset($_SESSION['email'])){
    header("Location: login.php");
}

$email = $_SESSION['email'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE email='$email'"
);

$user = mysqli_fetch_assoc($result);

$profileImage = "uploads/profile/default.png";

if(!empty($user['profile_image'])){
    $profileImage = "uploads/profile/".$user['profile_image'];
}

?>

<!DOCTYPE html>
<html>
<head>

<title>My Profile</title>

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

<div class="profile-card">

<h1>My Profile</h1>

<div class="profile-row">

<div class="profile-label">Photo</div>

<div>
<img src="<?php echo $profileImage; ?>" class="profile-photo">
</div>

</div>

<div class="profile-row">
<div class="profile-label">Name</div>
<div><?php echo $user['name']; ?></div>
</div>

<div class="profile-row">
<div class="profile-label">Email</div>
<div><?php echo $user['email']; ?></div>
</div>

<div class="profile-row">
<div class="profile-label">Role</div>
<div><?php echo $user['role']; ?></div>
</div>

<div class="profile-row">
<div class="profile-label">Phone</div>
<div><?php echo $user['phone'] ?? 'Not Added'; ?></div>
</div>

<div class="profile-row">
<div class="profile-label">Address</div>
<div><?php echo $user['address'] ?? 'Not Added'; ?></div>
</div>

<div class="profile-row">
<div class="profile-label">
<i class="fa-solid fa-cake-candles"></i> Birthday
</div>
<div>
<?php
if(!empty($user['birthday'])){
    echo date('d M Y', strtotime($user['birthday']));
}else{
    echo "Not Added";
}
?>
</div>
</div>

<div class="profile-row">
<div class="profile-label">
<i class="fa-solid fa-house"></i> Flat Number
</div>
<div><?php echo !empty($user['flat_no']) ? $user['flat_no'] : 'Not Added'; ?></div>
</div>

<div class="profile-row">
<div class="profile-label">
<i class="fa-solid fa-building"></i> Block
</div>
<div><?php echo !empty($user['block_name']) ? $user['block_name'] : 'Not Added'; ?></div>
</div>

<div class="profile-row">
<div class="profile-label">
<i class="fa-solid fa-phone-volume"></i> Emergency Contact
</div>
<div><?php echo !empty($user['emergency_contact']) ? $user['emergency_contact'] : 'Not Added'; ?></div>
</div>

<div class="profile-actions">

<a href="edit_profile.php" class="report-btn">
<i class="fa-solid fa-pen"></i>
Edit Profile
</a>

<a href="change_password.php" class="complete-btn">
<i class="fa-solid fa-key"></i>
Change Password
</a>

</div>

</div>

</div>

</body>
</html>