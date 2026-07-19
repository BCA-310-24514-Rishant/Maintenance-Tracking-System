<?php

include 'includes/db.php';

$totalTickets = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tickets"));
$newTickets = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tickets WHERE status='New'"));
$assignedTickets = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tickets WHERE status='Assigned'"));
$completedTickets = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM tickets WHERE status='Completed'"));

?>

<!DOCTYPE html>
<html>
<head>

<title>Generate Report</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Maintenance</h2>

<a href="admin_dashboard.php">
<i class="fa-solid fa-chart-line"></i>
Dashboard
</a>

<a href="view_tickets.php">
<i class="fa-solid fa-ticket"></i>
View Tickets
</a>

<a href="assign_ticket.php">
<i class="fa-solid fa-user-gear"></i>
Assign Ticket
</a>

<a href="generate_report.php">
<i class="fa-solid fa-file-pdf"></i>
Generate Report
</a>

<a href="logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>Generate Report</h2>

<div class="header-center">
Download maintenance ticket report
</div>

<div class="header-right">

<a href="logout.php" class="logout-btn">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

</div>

<div class="cards">

<div class="dashboard-card blue">
<div class="card-icon"><i class="fa-solid fa-ticket"></i></div>
<div>
<h3>Total Tickets</h3>
<p><?php echo $totalTickets; ?></p>
</div>
</div>

<div class="dashboard-card yellow">
<div class="card-icon"><i class="fa-solid fa-clock"></i></div>
<div>
<h3>New Tickets</h3>
<p><?php echo $newTickets; ?></p>
</div>
</div>

<div class="dashboard-card purple">
<div class="card-icon"><i class="fa-solid fa-user-gear"></i></div>
<div>
<h3>Assigned</h3>
<p><?php echo $assignedTickets; ?></p>
</div>
</div>

<div class="dashboard-card green">
<div class="card-icon"><i class="fa-solid fa-circle-check"></i></div>
<div>
<h3>Completed</h3>
<p><?php echo $completedTickets; ?></p>
</div>
</div>

</div>

<div class="card chart-card">

<h3>
<i class="fa-solid fa-file-pdf"></i>
PDF Report
</h3>

<p style="font-size:14px; color:#6b7280; margin-bottom:20px;">
Click the button below to generate and download the complete maintenance tickets report.
</p>

<a href="download_report.php" class="report-btn">
<i class="fa-solid fa-download"></i>
Download PDF Report
</a>

</div>

</div>

</body>
</html>