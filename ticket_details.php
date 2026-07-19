<?php

session_start();

include 'includes/db.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
}

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM tickets WHERE id='$id'"
);

$ticket = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

<title>Ticket Details</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Maintenance</h2>

<a href="view_tickets.php">
<i class="fa-solid fa-arrow-left"></i>
Back to Tickets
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

<div class="dashboard-header">

<h2>Ticket Details</h2>

<div class="header-center">
Full maintenance request information
</div>

</div>

<div class="ticket-details-card">

<h3>
<i class="fa-solid fa-ticket"></i>
<?php echo $ticket['title']; ?>
</h3>

<div class="ticket-info-grid">

<div class="ticket-info-box">
<span>Ticket ID</span>
<strong>#<?php echo $ticket['id']; ?></strong>
</div>

<div class="ticket-info-box">
<span>Resident</span>
<strong><?php echo $ticket['created_by']; ?></strong>
</div>

<div class="ticket-info-box">
<span>Category</span>
<strong><?php echo $ticket['category']; ?></strong>
</div>

<div class="ticket-info-box">
<span>Priority</span>
<strong><?php echo $ticket['priority']; ?></strong>
</div>

<div class="ticket-info-box">
<span>Status</span>
<strong><?php echo $ticket['status']; ?></strong>
</div>

<div class="ticket-info-box">
<span>Technician</span>
<strong><?php echo $ticket['assigned_to']; ?></strong>
</div>

<div class="section-title">
<i class="fa-solid fa-route"></i>
Ticket Status Timeline
</div>

<div class="timeline-box">

<div class="timeline-step active">
<i class="fa-solid fa-check"></i>
<span>Created</span>
<small>
<?php echo date('d M Y h:i A', strtotime($ticket['created_at'])); ?>
</small>
</div>

<div class="timeline-line"></div>

<div class="timeline-step <?php if($ticket['status']=="Assigned" || $ticket['status']=="Completed"){ echo 'active'; } ?>">
<i class="fa-solid fa-user-gear"></i>
<span>Assigned</span>
<small>
<?php
if(!empty($ticket['assigned_at'])){
    echo date('d M Y h:i A', strtotime($ticket['assigned_at']));
}else{
    echo "Not assigned";
}
?>
</small>
</div>

<div class="timeline-line"></div>

<div class="timeline-step <?php if($ticket['status']=="Completed"){ echo 'active'; } ?>">
<i class="fa-solid fa-circle-check"></i>
<span>Completed</span>
<small>
<?php
if(!empty($ticket['completed_at'])){
    echo date('d M Y h:i A', strtotime($ticket['completed_at']));
}else{
    echo "Not completed";
}
?>
</small>
</div>

</div>

</div>

<div class="section-title">
<i class="fa-solid fa-file-lines"></i>
Issue Description
</div>

<div class="description-box">

<?php echo nl2br($ticket['description']); ?>

</div>
<div class="section-title">
<i class="fa-solid fa-screwdriver-wrench"></i>
Technician Work Notes
</div>

<div class="description-box">

<?php
if(!empty($ticket['work_notes'])){
    echo nl2br($ticket['work_notes']);
}else{
    echo "No work notes added yet.";
}
?>

</div>

<br>

<?php if(!empty($ticket['image'])){ ?>

<p><strong>Uploaded Image:</strong></p>

<img
src="uploads/<?php echo $ticket['image']; ?>"
style="
max-width:350px;
border-radius:12px;
border:2px solid #e5e7eb;">

<?php } ?>

<br><br>

<div class="section-title">
<i class="fa-solid fa-star"></i>
Customer Feedback
</div>

<?php if(!empty($ticket['feedback'])){ ?>

<div class="feedback-card">

<div class="feedback-top">

<div>
<h4><?php echo $ticket['created_by']; ?></h4>
<p>Resident Review</p>
</div>

<div class="rating-badge">
⭐ <?php echo $ticket['rating']; ?>/5
</div>

</div>

<div class="star-row">

<?php
for($i=1; $i<=5; $i++){

    if($i <= $ticket['rating']){
        echo "<i class='fa-solid fa-star'></i>";
    }else{
        echo "<i class='fa-regular fa-star'></i>";
    }

}
?>

</div>

<p class="feedback-text">
<?php echo $ticket['feedback']; ?>
</p>

</div>

<?php } else { ?>

<div class="empty-feedback">
No feedback submitted yet.
</div>

<?php } ?>

</div>

</div>

</body>
</html>