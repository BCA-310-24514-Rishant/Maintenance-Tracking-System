<?php

session_start();

include 'includes/db.php';

if($_SESSION['role'] != "Client"){
    header("Location: login.php");
}

$client = $_SESSION['user'];

$totalTickets = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM tickets WHERE created_by='$client'")
);

$newTickets = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM tickets WHERE created_by='$client' AND status='New'")
);

$completedTickets = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM tickets WHERE created_by='$client' AND status='Completed'")
);
$assignedTickets = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM tickets WHERE created_by='$client' AND status='Assigned'")
);

$pendingBills = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM bills WHERE client_name='$client' AND status='Due'")
);

$noticeCount = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM notices WHERE is_read=0"
    )
);

$eventCount = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM events
         WHERE event_date >= CURDATE()
         AND is_read=0"
    )
);

$totalNotifications = $noticeCount + $eventCount;
$setting = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM maintenance_settings ORDER BY id DESC LIMIT 1"
    )
);

$today = date('d');

$showMaintenanceReminder = false;

if($setting){

    $dueDay = $setting['due_day'];
    $reminderDays = $setting['reminder_days'];

    if(
        $today >= ($dueDay - $reminderDays)
        &&
        $today < $dueDay
    ){
        $showMaintenanceReminder = true;
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Client Dashboard</title>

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

<a href="client_notification_center.php">
<i class="fa-brands fa-whatsapp"></i>
Notifications
</a>

<a href="create_ticket.php">
<i class="fa-solid fa-plus"></i>
Create Ticket
</a>

<a href="client_tickets.php">
<i class="fa-solid fa-ticket"></i>
View Tickets
</a>

<a href="maintenance_charge.php">
<i class="fa-solid fa-qrcode"></i>
Maintenance Charge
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

<h2>Client Dashboard</h2>

<div class="header-center">
Welcome back, <?php echo $_SESSION['user']; ?> 👋
</div>


<div class="header-right">

<a href="client_notifications.php" class="notification">

<i class="fa-solid fa-bell"></i>

<span class="badge">
<?php echo $totalNotifications; ?>
</span>

</a>

<a href="logout.php" class="logout-btn">
Logout
</a>

</div>



</div>
<?php if($showMaintenanceReminder){ ?>

<div class="maintenance-reminder">

<i class="fa-solid fa-triangle-exclamation"></i>

<strong>
Maintenance Charge Reminder
</strong>

<p>
Your monthly maintenance payment is due on
<?php echo $setting['due_day']; ?>
.
Please complete the payment before the due date.
</p>

<a href="maintenance_charge.php">
Pay Now
</a>

</div>

<?php } ?>
<div class="hero-grid">

<div class="hero-banner">
<h2>👋 Hello <?php echo $_SESSION['user']; ?>,</h2>
<p>Track your maintenance tickets, maintenance payments, notices and society events from one place.</p>

<a href="create_ticket.php">
Create Ticket
</a>
</div>

<div class="quick-actions">
<h3>Quick Actions</h3>

<div class="quick-action-grid">

<a href="create_ticket.php">
<i class="fa-solid fa-plus"></i>
<span>Create</span>
</a>

<a href="client_tickets.php">
<i class="fa-solid fa-ticket"></i>
<span>Tickets</span>
</a>

<a href="maintenance_charge.php">
<i class="fa-solid fa-indian-rupee-sign"></i>
<span>Maintenance</span>
</a>

<a href="client_notifications.php">
<i class="fa-solid fa-bell"></i>
<span>Alerts</span>
</a>

</div>
</div>

</div>







<h3 style="margin:25px 0 15px;">
<i class="fa-solid fa-chart-simple"></i>
Ticket Overview
</h3>

<div class="cards">

<div class="dashboard-card blue">
<div class="card-icon">
<i class="fa-solid fa-ticket"></i>
</div>

<div>
<h3>My Tickets</h3>
<p><?php echo $totalTickets; ?></p>
</div>
</div>

<div class="dashboard-card yellow">
<div class="card-icon">
<i class="fa-solid fa-clock"></i>
</div>

<div>
<h3>New Tickets</h3>
<p><?php echo $newTickets; ?></p>
</div>
</div>

<div class="dashboard-card purple">
<div class="card-icon">
<i class="fa-solid fa-user-gear"></i>
</div>

<div>
<h3>Assigned</h3>
<p><?php echo $assignedTickets; ?></p>
</div>
</div>

<div class="dashboard-card green">
<div class="card-icon">
<i class="fa-solid fa-circle-check"></i>
</div>

<div>
<h3>Completed</h3>
<p><?php echo $completedTickets; ?></p>
</div>
</div>

</div>


<div class="card chart-card event-section">

<h3>
<i class="fa-solid fa-calendar-days"></i>
Upcoming Society Events
</h3>

<?php

$events = mysqli_query(
    $conn,
    "SELECT * FROM events
     WHERE event_date >= CURDATE()
     ORDER BY event_date ASC
     LIMIT 5"
);

while($event = mysqli_fetch_assoc($events)){
?>

<div class="event-card">

<div class="event-date-box">

<span>
<?php echo date('d', strtotime($event['event_date'])); ?>
</span>

<small>
<?php echo date('M', strtotime($event['event_date'])); ?>
</small>

</div>

<div class="event-content">

<h4>
<?php echo $event['title']; ?>
</h4>

<p>
<?php echo $event['description']; ?>
</p>

<div class="event-meta">

<i class="fa-solid fa-calendar"></i>
<?php echo date('d M Y', strtotime($event['event_date'])); ?>

<span>|</span>

<i class="fa-solid fa-clock"></i>
<?php echo date('h:i A', strtotime($event['event_time'])); ?>

</div>

</div>

</div>

<?php } ?>

</div>
</div>

</body>
</html>