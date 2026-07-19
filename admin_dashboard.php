<?php

session_start();

include 'includes/db.php';

if($_SESSION['role'] != "Admin"){

    header("Location: login.php");

}
$totalTickets = mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM tickets"
)
);
$assignedTickets = mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM tickets
WHERE status='Assigned'"
)
);
$completedTickets = mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM tickets
WHERE status='Completed'"
)
);

$newTickets = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM tickets WHERE status='New'")
);
$pendingUsers = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE approval_status='Pending'
         AND role!='Admin'"
    )
);
$totalUsers = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users")
);

$totalClients = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users WHERE role='Client'")
);

$totalTechnicians = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users WHERE role='Technician'")
);

$todayDate = date('d M Y');

$upcomingEventsCount = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM events WHERE event_date >= CURDATE()"
    )
);

$nextEventQuery = mysqli_query(
    $conn,
    "SELECT * FROM events
     WHERE event_date >= CURDATE()
     ORDER BY event_date ASC, event_time ASC
     LIMIT 1"
);

$nextEvent = mysqli_fetch_assoc($nextEventQuery);
$daysLeft = 0;

if($nextEvent){

    $today = new DateTime();
    $eventDate = new DateTime($nextEvent['event_date']);

    $daysLeft = $today->diff($eventDate)->days;
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Maintenance</h2>

<a href="admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
<a href="manage_users.php">
<i class="fa-solid fa-users"></i>
Manage Users
</a>
<a href="pending_users.php" style="position:relative;">
<i class="fa-solid fa-user-clock"></i>
Pending Users

<?php if($pendingUsers > 0){ ?>
<span class="sidebar-badge">
<?php echo $pendingUsers; ?>
</span>
<?php } ?>

</a>
<a href="view_tickets.php"><i class="fa-solid fa-ticket"></i> View Tickets</a>
<a href="assign_ticket.php"><i class="fa-solid fa-user-gear"></i> Assign Ticket</a>
<a href="maintenance_payments.php">
<i class="fa-solid fa-money-check-dollar"></i>
Maintenance Payments
</a>

<a href="set_maintenance_charge.php">
<i class="fa-solid fa-qrcode"></i>
Set Maintenance Charge
</a>

<a href="maintenance_collection_report.php">
<i class="fa-solid fa-chart-column"></i>
Collection Report
</a>

<a href="add_event.php">
<i class="fa-solid fa-calendar-plus"></i>
Add Event
</a>
<a href="manage_events.php">
<i class="fa-solid fa-calendar-days"></i>
Manage Events
</a>
<a href="publish_notice.php">
<i class="fa-solid fa-bullhorn"></i>
Publish Notice
</a>
<a href="admin_view_notices.php">
<i class="fa-solid fa-eye"></i> View Notices
</a>

<a href="search_resident.php">
<i class="fa-solid fa-magnifying-glass"></i>
Search Resident
</a>

<a href="activity_logs.php">
<i class="fa-solid fa-clock-rotate-left"></i> Activity Logs
</a>
<a href="generate_report.php"><i class="fa-solid fa-file-pdf"></i> Generate Report</a>
<a href="profile.php">
<i class="fa-solid fa-user"></i>
My Profile
</a>
<a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>Admin Dashboard</h2>

<div class="header-center">
Welcome back, <?php echo $_SESSION['user']; ?> 👋
</div>


<div class="header-right">

<a href="notifications.php" class="notification">
<i class="fa-solid fa-bell"></i>
<span class="badge"><?php echo $newTickets; ?></span>
</a>

<a href="logout.php" class="logout-btn">
<i class="fa-solid fa-right-from-bracket"></i> Logout
</a>

</div>

</div>

<div class="hero-grid">

<div class="hero-banner">
<h2>👋 Hello <?php echo $_SESSION['user']; ?>,</h2>
<p>Welcome to your Maintenance System Dashboard. Monitor tickets, residents, maintenance payments and events from one place.</p>

<a href="generate_report.php">View Reports</a>
</div>

<div class="quick-actions">
<h3>Quick Actions</h3>

<div class="quick-action-grid">



<a href="assign_ticket.php">
<i class="fa-solid fa-user-gear"></i>
<span>Assign</span>
</a>

<a href="view_tickets.php">
<i class="fa-solid fa-ticket"></i>
<span>Tickets</span>
</a>

<a href="pending_users.php">
<i class="fa-solid fa-user-clock"></i>
<span>Approvals</span>
</a>

<a href="send_maintenance_reminder.php">
<i class="fa-solid fa-envelope"></i>
<span>Reminder</span>
</a>

<a href="search_resident.php">

<i class="fa-solid fa-magnifying-glass"></i>

<span>Search Resident</span>

</a>

</div>
</div>

</div>

<div class="calendar-widget">

<div class="calendar-box">

<i class="fa-solid fa-calendar-day"></i>

<div>
<h3>Today</h3>
<p><?php echo $todayDate; ?></p>
</div>

</div>

<div class="calendar-box">

<i class="fa-solid fa-calendar-check"></i>

<div>
<h3>Upcoming Events</h3>
<p><?php echo $upcomingEventsCount; ?></p>
</div>

</div>

<div class="calendar-box">

<i class="fa-solid fa-bell"></i>

<div>
<h3>Next Event</h3>

<p>

<?php

if($nextEvent){

    if($daysLeft == 0){
        echo "Today";
    }
    elseif($daysLeft == 1){
        echo "Tomorrow";
    }
    else{
        echo $daysLeft . " Days";
    }

}else{

    echo "No Event";

}

?>

</p>

</div>

</div>

</div>
<h3 style="margin-bottom:15px;">
<i class="fa-solid fa-users"></i>
System Overview
</h3>

<div class="cards">

<div class="dashboard-card blue">
<div class="card-icon"><i class="fa-solid fa-users"></i></div>
<div><h3>Total Users</h3><p><?php echo $totalUsers; ?></p></div>
</div>

<div class="dashboard-card purple">
<div class="card-icon"><i class="fa-solid fa-user"></i></div>
<div><h3>Clients</h3><p><?php echo $totalClients; ?></p></div>
</div>

<div class="dashboard-card green">
<div class="card-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
<div><h3>Technicians</h3><p><?php echo $totalTechnicians; ?></p></div>
</div>

</div>

<h3 style="margin:25px 0 15px;">
<i class="fa-solid fa-ticket"></i>
Ticket Overview
</h3>
<div class="cards">

<div class="dashboard-card blue">
<div class="card-icon"><i class="fa-solid fa-ticket"></i></div>
<div><h3>Total Tickets</h3><p><?php echo $totalTickets; ?></p></div>
</div>

<div class="dashboard-card yellow">
<div class="card-icon"><i class="fa-solid fa-clock"></i></div>
<div><h3>New Tickets</h3><p><?php echo $newTickets; ?></p></div>
</div>

<div class="dashboard-card purple">
<div class="card-icon"><i class="fa-solid fa-user-gear"></i></div>
<div><h3>Assigned Jobs</h3><p><?php echo $assignedTickets; ?></p></div>
</div>

<div class="dashboard-card green">
<div class="card-icon"><i class="fa-solid fa-circle-check"></i></div>
<div><h3>Completed Jobs</h3><p><?php echo $completedTickets; ?></p></div>
</div>

</div>

<div class="card chart-card">

<h3><i class="fa-solid fa-chart-pie"></i> Ticket Analytics</h3>

<p style="font-size:14px; color:#6b7280; margin-bottom:20px;">
Overview of New, Assigned and Completed tickets
</p>

<canvas id="ticketChart"></canvas>

</div>

<div class="card chart-card">

<h3>
<i class="fa-solid fa-star"></i>
Recent Customer Feedback
</h3>

<?php
$feedbackQuery = mysqli_query(
$conn,
"SELECT * FROM tickets
 WHERE feedback IS NOT NULL
 AND feedback != ''
 ORDER BY id DESC
 LIMIT 5"
);

while($feedbackRow = mysqli_fetch_assoc($feedbackQuery)){
?>

<div class="feedback-mini-card">

<strong>
<?php echo $feedbackRow['created_by']; ?>
</strong>

<br>

⭐ <?php echo $feedbackRow['rating']; ?>/5

<br>

<?php echo $feedbackRow['feedback']; ?>

</div>

<?php } ?>

</div>

<div class="card chart-card">

<h3>
<i class="fa-solid fa-ranking-star"></i>
Technician Average Rating
</h3>

<?php

$ratingQuery = mysqli_query(
$conn,
"SELECT assigned_to,
AVG(rating) AS avg_rating,
COUNT(rating) AS total_reviews
FROM tickets
WHERE rating IS NOT NULL
AND assigned_to IS NOT NULL
AND assigned_to != ''
GROUP BY assigned_to"
);

while($ratingRow = mysqli_fetch_assoc($ratingQuery)){
?>


<div class="dark-list-box rating-box">

<strong>
<?php echo $ratingRow['assigned_to']; ?>
</strong>

<br>

⭐ <?php echo round($ratingRow['avg_rating'],1); ?>/5

<br>

<small>
Total Reviews:
<?php echo $ratingRow['total_reviews']; ?>
</small>

</div>

<?php } ?>

</div>

<div class="card chart-card">

<h3>
<i class="fa-solid fa-calendar-days"></i>
Upcoming Events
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('ticketChart');

new Chart(ctx, {
type: 'bar',
data: {
labels: ['New', 'Assigned', 'Completed'],
datasets: [{
label: 'Tickets',
backgroundColor: ['#2563eb','#f59e0b','#16a34a'],
data: [
<?php echo $newTickets; ?>,
<?php echo $assignedTickets; ?>,
<?php echo $completedTickets; ?>
],
borderWidth: 1
}]
},
options: {
responsive: true,
scales: {
y: { beginAtZero: true }
}
}
});
</script>

</body>

</html>