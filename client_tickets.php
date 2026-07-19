<?php

session_start();

include 'includes/db.php';

if($_SESSION['role'] != "Client"){
    header("Location: login.php");
}

$client = $_SESSION['user'];

if(isset($_POST['submit_feedback'])){

    $ticket_id = $_POST['ticket_id'];
    $rating = $_POST['rating'];
    $feedback = $_POST['feedback'];

    mysqli_query(
        $conn,
        "UPDATE tickets
         SET rating='$rating',
             feedback='$feedback'
         WHERE id='$ticket_id'
         AND created_by='$client'"
    );

    echo "<script>
    alert('Feedback submitted successfully');
    window.location='client_tickets.php';
    </script>";
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM tickets
     WHERE created_by='$client'
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>My Tickets</title>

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

<a href="my_bills.php">
<i class="fa-solid fa-file-invoice-dollar"></i>
My Bills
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

<h2>My Tickets</h2>

<div class="header-center">
View your tickets and submit feedback
</div>

<div class="header-right">

<a href="logout.php" class="logout-btn">
Logout
</a>

</div>

</div>

<div class="card chart-card">

<table>

<tr>
<th>ID</th>
<th>Title</th>
<th>Category</th>
<th>Priority</th>
<th>Status</th>
<th>Assigned To</th>
<th>Image</th>
<th>Work Notes</th>
<th>Feedback</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['priority']; ?></td>

<td>
<span class="status <?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</span>
</td>

<td><?php echo $row['assigned_to']; ?></td>

<td>

<img
src="uploads/<?php echo $row['image']; ?>"
width="80"
class="ticket-thumb"
onclick="openImage(this.src)">

</td>

<td>

<?php
if(!empty($row['work_notes'])){
    echo "
<div class='work-notes-box'>
<i class='fa-solid fa-screwdriver-wrench'></i>
<br><br>
".nl2br($row['work_notes'])."
</div>";
}else{
    echo "<span style='color:#9ca3af;'>Not Added</span>";
}
?>

</td>

<td>

<?php if($row['status'] == "Completed" && empty($row['feedback'])){ ?>

<form method="POST">

<input type="hidden" name="ticket_id" value="<?php echo $row['id']; ?>">

<select name="rating" required>
<option value="">Select Rating</option>
<option value="5">⭐⭐⭐⭐⭐ Excellent</option>
<option value="4">⭐⭐⭐⭐ Good</option>
<option value="3">⭐⭐⭐ Average</option>
<option value="2">⭐⭐ Poor</option>
<option value="1">⭐ Very Poor</option>
</select>

<textarea name="feedback" placeholder="Write feedback" required></textarea>

<button name="submit_feedback" class="complete-btn">
Submit Feedback
</button>

</form>

<?php } elseif(!empty($row['feedback'])) { ?>

⭐ <?php echo $row['rating']; ?>/5<br>
<?php echo $row['feedback']; ?>

<?php } else { ?>

Feedback available after completion

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>
<div id="imageModal" class="image-modal">

<span class="close-modal" onclick="closeImage()">
&times;
</span>

<img id="modalImage" class="modal-content">

</div>
<script>

function openImage(src){

    document.getElementById("imageModal").style.display = "block";

    document.getElementById("modalImage").src = src;

}

function closeImage(){

    document.getElementById("imageModal").style.display = "none";

}

</script>
</body>
</html>