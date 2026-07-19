<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Client"){
    header("Location: login.php");
    exit();
}

$client = $_SESSION['user'];

$notices = mysqli_query(
    $conn,
    "SELECT * FROM notices ORDER BY id DESC LIMIT 5"
);

$events = mysqli_query(
    $conn,
    "SELECT * FROM events
     WHERE event_date >= CURDATE()
     ORDER BY event_date ASC
     LIMIT 5"
);

$payments = mysqli_query(
    $conn,
    "SELECT * FROM maintenance_payments
     WHERE client_name='$client'
     ORDER BY id DESC
     LIMIT 5"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Notification Center</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="main">

<div class="card chart-card">

<h2>
<i class="fa-brands fa-whatsapp"></i>
Notification Center
</h2>

<?php while($notice = mysqli_fetch_assoc($notices)){ ?>

<div class="chat-notification admin-msg">
<strong>📢 Notice: <?php echo $notice['title']; ?></strong>
<p><?php echo $notice['message']; ?></p>
<small><?php echo date('d M Y h:i A', strtotime($notice['created_at'])); ?></small>
</div>

<?php } ?>

<?php while($event = mysqli_fetch_assoc($events)){ ?>

<div class="chat-notification event-msg">
<strong>📅 Event: <?php echo $event['title']; ?></strong>
<p><?php echo $event['description']; ?></p>
<small>
<?php echo date('d M Y', strtotime($event['event_date'])); ?>
 at
<?php echo date('h:i A', strtotime($event['event_time'])); ?>
</small>
</div>

<?php } ?>

<?php while($payment = mysqli_fetch_assoc($payments)){ ?>

<div class="chat-notification payment-msg">
<strong>💰 Payment Status</strong>
<p>
Amount: ₹<?php echo $payment['amount']; ?><br>
Status: <?php echo $payment['status']; ?>
</p>
<small><?php echo date('d M Y h:i A', strtotime($payment['payment_date'])); ?></small>
</div>

<?php } ?>

</div>

</div>

</body>
</html>