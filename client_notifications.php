<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Client"){
    header("Location: login.php");
}

$user = $_SESSION['user'];

$notifications = mysqli_query(
    $conn,
    "SELECT * FROM user_notifications
     WHERE user_name='$user'
     ORDER BY id DESC"
);

mysqli_query(
    $conn,
    "UPDATE user_notifications
     SET is_read=1
     WHERE user_name='$user'"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Notifications</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Client Panel</h2>

<a href="client_dashboard.php">
<i class="fa-solid fa-house"></i>
Dashboard
</a>

<a href="create_ticket.php">
<i class="fa-solid fa-plus"></i>
Create Ticket
</a>

<a href="client_tickets.php">
<i class="fa-solid fa-ticket"></i>
My Tickets
</a>

<a href="maintenance_charge.php">
<i class="fa-solid fa-indian-rupee-sign"></i>
Maintenance
</a>

<a href="profile.php">
<i class="fa-solid fa-user"></i>
My Profile
</a>

<a href="logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>
<i class="fa-solid fa-comments"></i>
Notification Center
</h2>

<div class="header-center">
Your latest society updates
</div>

<div class="header-right">
<a href="logout.php" class="logout-btn">
Logout
</a>
</div>

</div>

<div class="chat-box">

<?php if(mysqli_num_rows($notifications)>0){ ?>

<?php while($row = mysqli_fetch_assoc($notifications)){ ?>

<div class="notification-chat-card">

<div class="notification-icon">

<?php if($row['type']=="payment"){ ?>
<i class="fa-solid fa-money-check-dollar"></i>

<?php } elseif($row['type']=="notice"){ ?>
<i class="fa-solid fa-bullhorn"></i>

<?php } elseif($row['type']=="event"){ ?>
<i class="fa-solid fa-calendar-days"></i>

<?php } elseif($row['type']=="ticket"){ ?>
<i class="fa-solid fa-ticket"></i>

<?php } else { ?>
<i class="fa-solid fa-bell"></i>
<?php } ?>

</div>

<div class="notification-content">

<h4><?php echo $row['title']; ?></h4>

<p><?php echo $row['message']; ?></p>

<small>
<?php echo date('d M Y h:i A', strtotime($row['created_at'])); ?>
</small>

</div>

</div>

<?php } ?>

<?php } else { ?>

<div class="empty-notification">
<i class="fa-solid fa-inbox"></i>
<h3>No notifications yet</h3>
<p>Your updates will appear here.</p>
</div>

<?php } ?>

</div>

</div>

</body>
</html>