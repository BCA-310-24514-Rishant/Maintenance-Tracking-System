<?php

session_start();
include 'includes/db.php';
mysqli_query(
    $conn,
    "UPDATE notices SET is_read=1 WHERE is_read=0"
);

$result = mysqli_query(
$conn,
"SELECT * FROM notices ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Notices</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Client Panel</h2>

<a href="client_dashboard.php">
Dashboard
</a>

<a href="create_ticket.php">
Create Ticket
</a>

<a href="view_tickets.php">
View Tickets
</a>

<a href="my_bills.php">
My Bills
</a>

<a href="view_notices.php">
Notices
</a>

<a href="logout.php">
Logout
</a>

</div>

<div class="main">

<h2>
📢 Notices & Announcements
</h2>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="card chart-card">

<h3>
<?php echo $row['title']; ?>
</h3>

<?php if(!empty($row['updated_at'])){ ?>

<span style="
background:#f59e0b;
color:white;
padding:5px 10px;
border-radius:20px;
font-size:12px;
font-weight:bold;">
Updated
</span>

<?php } ?>

<p>
<?php echo $row['message']; ?>
</p>

<small>

<i class="fa-solid fa-calendar-days"></i>

<?php echo date('d M Y', strtotime($row['created_at'])); ?>

&nbsp;&nbsp;

<i class="fa-solid fa-clock"></i>

<?php echo date('h:i A', strtotime($row['created_at'])); ?>

</small>

</div>

<?php } ?>

<?php if(!empty($row['updated_at'])){ ?>

<br>

<small>
<i class="fa-solid fa-pen-to-square"></i>
Updated:
<?php echo date('d M Y h:i A', strtotime($row['updated_at'])); ?>
</small>

<?php } ?>

</div>

</body>

</html>