<?php

session_start();

include 'includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != "Admin"){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE id='$id'"
    );

}
elseif(isset($_GET['name'])){

    $name = urldecode($_GET['name']);

    $result = mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE TRIM(LOWER(name)) = TRIM(LOWER('$name'))"
    );

}
else{

    echo "User not found";
    exit();
}

$user = mysqli_fetch_assoc($result);

if(!$user){

    echo "User not found";
    exit();
}

$profileImage = "uploads/profile/default.png";

if(!empty($user['profile_image'])){
    $profileImage = "uploads/profile/".$user['profile_image'];
}

?>

<!DOCTYPE html>
<html>
<head>

<title>User Profile</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Maintenance</h2>

<a href="manage_users.php">
<i class="fa-solid fa-users"></i>
Back to Users
</a>

<a href="admin_dashboard.php">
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

<h1>User Profile</h1>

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
<div><?php echo !empty($user['phone']) ? $user['phone'] : 'Not Added'; ?></div>
</div>

<div class="profile-row">
<div class="profile-label">Address</div>
<div><?php echo !empty($user['address']) ? $user['address'] : 'Not Added'; ?></div>
</div>

<div class="profile-row">
<div class="profile-label">Birthday</div>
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
<div class="profile-label">Joined On</div>
<div>
<?php
if(!empty($user['created_at'])){
    echo date('d M Y', strtotime($user['created_at']));
}else{
    echo "Not Available";
}
?>
</div>
</div>

</div>

</div>

</body>
</html>