<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM activity_logs ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Activity Logs</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Maintenance</h2>

<a href="admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
<a href="view_tickets.php"><i class="fa-solid fa-ticket"></i> View Tickets</a>
<a href="assign_ticket.php"><i class="fa-solid fa-user-gear"></i> Assign Ticket</a>
<a href="bills.php"><i class="fa-solid fa-file-invoice-dollar"></i> Bills</a>
<a href="publish_notice.php"><i class="fa-solid fa-bullhorn"></i> Publish Notice</a>
<a href="activity_logs.php"><i class="fa-solid fa-clock-rotate-left"></i> Activity Logs</a>
<a href="generate_report.php"><i class="fa-solid fa-file-pdf"></i> Generate Report</a>
<a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>Activity Logs</h2>

<div class="header-center">
Track system activities
</div>

<div class="header-right">

<a href="logout.php" class="logout-btn">
Logout
</a>

</div>

</div>

<div class="card chart-card">

<h3>
<i class="fa-solid fa-clock-rotate-left"></i>
Recent Activities
</h3>

<table>

<tr>
<th>ID</th>
<th>Activity</th>
<th>User</th>
<th>Date & Time</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['activity']; ?></td>

<td><?php echo $row['user_name']; ?></td>

<td>
<?php echo date('d M Y h:i A', strtotime($row['created_at'])); ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>