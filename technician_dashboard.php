<?php

session_start();

include 'includes/db.php';
include 'includes/send_email.php';

if($_SESSION['role'] != "Technician"){
    header("Location: login.php");
}

$technician = $_SESSION['user'];
$totalAssigned = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM tickets WHERE assigned_to='$technician'")
);

$pendingTickets = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM tickets WHERE assigned_to='$technician' AND status='Assigned'")
);

$completedTickets = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM tickets WHERE assigned_to='$technician' AND status='Completed'")
);

$avgRatingQuery = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT AVG(rating) AS average_rating
         FROM tickets
         WHERE assigned_to='$technician'
         AND rating IS NOT NULL
         AND rating > 0"
    )
);

$averageRating = round($avgRatingQuery['average_rating'], 1);

if($averageRating == 0){
    $averageRating = "No Rating";
}

if(isset($_POST['complete'])){

    $ticket_id = $_POST['ticket_id'];

    mysqli_query(
        $conn,
        "UPDATE tickets SET status='Completed' WHERE id='$ticket_id'"
    );
    mysqli_query(
    $conn,
    "INSERT INTO activity_logs(activity,user_name)
     VALUES('Completed ticket ID $ticket_id','".$_SESSION['user']."')"
);

    $ticketQuery = mysqli_query(
        $conn,
        "SELECT created_by FROM tickets WHERE id='$ticket_id'"
    );

    $ticketData = mysqli_fetch_assoc($ticketQuery);

    $clientName = $ticketData['created_by'];

    $userQuery = mysqli_query(
        $conn,
        "SELECT email FROM users WHERE name='$clientName'"
    );

    $userData = mysqli_fetch_assoc($userQuery);

    if($userData){

        sendEmail(
            $userData['email'],
            "Ticket Completed",
            "Hello ".$clientName.",<br><br>Your maintenance request has been completed.<br><br>Ticket ID: ".$ticket_id
        );

    }

    echo "Ticket marked as completed.";
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM tickets WHERE assigned_to='$technician'"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Technician Dashboard</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Technician Panel</h2>

<a href="technician_dashboard.php">
<i class="fa-solid fa-user-gear"></i>
Dashboard
</a>

<a href="logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>Technician Dashboard</h2>

<div class="header-center">
Welcome back, <?php echo $_SESSION['user']; ?> 👋
</div>

<div class="header-right">
    <a href="profile.php" class="profile-link">
    <i class="fa-solid fa-user"></i>
    My Profile
</a>

<a href="logout.php" class="logout-btn">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

</div>

<div class="cards">

<div class="dashboard-card blue">

<div class="card-icon">
<i class="fa-solid fa-ticket"></i>
</div>

<div>
<h3>Total Assigned</h3>
<p><?php echo $totalAssigned; ?></p>
</div>

</div>

<div class="dashboard-card yellow">

<div class="card-icon">
<i class="fa-solid fa-clock"></i>
</div>

<div>
<h3>Pending Jobs</h3>
<p><?php echo $pendingTickets; ?></p>
</div>

</div>

<div class="dashboard-card green">

<div class="card-icon">
<i class="fa-solid fa-circle-check"></i>
</div>

<div>
<h3>Completed Jobs</h3>
<p><?php echo $completedTickets; ?></p>
</div>

</div>

<div class="dashboard-card purple">

<div class="card-icon">
<i class="fa-solid fa-star"></i>
</div>

<div>
<h3>Average Rating</h3>

<p>
<?php echo $averageRating; ?>
<?php if($averageRating != "No Rating"){ echo "/5"; } ?>
</p>

<a href="technician_reviews.php" class="view-review-btn">
View Reviews →
</a>

</div>

</div>

</div>



<div class="card chart-card">

<h3>
<i class="fa-solid fa-list-check"></i>
Assigned Ticket List
</h3>

<table>

<tr>
<th>ID</th>
<th>Title</th>
<th>Category</th>
<th>Priority</th>
<th>Status</th>
<th>Image</th>
<th>Rating</th>
<th>Feedback</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<a href="technician_ticket_details.php?id=<?php echo $row['id']; ?>">
<?php echo $row['title']; ?>
</a>
</td>

<td><?php echo $row['category']; ?></td>

<td>
<span class="priority-badge priority-<?php echo strtolower($row['priority']); ?>">
    <?php echo $row['priority']; ?>
</span>
</td>

<td>
<span class="status <?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</span>
</td>

<td>
<img src="uploads/<?php echo $row['image']; ?>" width="70" style="border-radius:8px;">
</td>
<td>

<?php
if(!empty($row['rating'])){
    echo $row['rating']."/5 ⭐";
}else{
    echo "No Rating";
}
?>

</td>

<td>

<?php
if(!empty($row['feedback'])){
    echo $row['feedback'];
}else{
    echo "No Feedback";
}
?>

</td>
<td>

<?php if($row['status'] != "Completed"){ ?>

<form method="POST">

<input type="hidden" name="ticket_id" value="<?php echo $row['id']; ?>">

<button name="complete" class="complete-btn">
<i class="fa-solid fa-check"></i>
Complete
</button>

</form>

<?php } else { ?>

<span class="done-text">
Completed
</span>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>

</html>