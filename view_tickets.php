<?php

session_start();

include 'includes/db.php';
include 'includes/send_email.php';
if(isset($_POST['complete_ticket'])){

    $ticket_id = $_POST['ticket_id'];

    mysqli_query(
    $conn,
    "UPDATE tickets
     SET status='Completed',
         completed_at=NOW()
     WHERE id='$ticket_id'"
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
            "Hello ".$clientName.",<br><br>Your maintenance request has been completed successfully.<br><br>Ticket ID: ".$ticket_id
        );

    }

    echo "<script>
    alert('Ticket marked as completed and email sent to client');
    window.location='view_tickets.php';
    </script>";
}


$sql = "SELECT * FROM tickets";

if(isset($_GET['search']) && $_GET['search']!=""){

$search = $_GET['search'];

$sql =
"SELECT * FROM tickets
WHERE title LIKE '%$search%'";

}

if(isset($_GET['status']) && $_GET['status']!=""){

$status = $_GET['status'];

$sql =
"SELECT * FROM tickets
WHERE status='$status'";

}

if(isset($_GET['category']) && $_GET['category']!=""){

$category = $_GET['category'];

$sql =
"SELECT * FROM tickets
WHERE category='$category'";

}

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>View Tickets</title>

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

<a href="bills.php">
<i class="fa-solid fa-file-invoice-dollar"></i>
Bills
</a>

<a href="publish_notice.php">
<i class="fa-solid fa-bullhorn"></i>
Publish Notice
</a>

<a href="logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>All Tickets</h2>


<br><br>

<div class="header-center">
Search and filter maintenance tickets
</div>

<div class="header-right">
    <a href="export_tickets.php" class="report-btn">
<i class="fa-solid fa-file-csv"></i>
Export Tickets
</a>

<a href="logout.php" class="logout-btn">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

</div>
<div class="card">

<form method="GET">

<input
type="text"
name="search"
placeholder="Search Ticket Title">

<button type="submit">

Search

</button>

</form>

<br>

<form method="GET">

<select name="status">

<option value="">
All Status
</option>

<option value="New">
New
</option>

<option value="Assigned">
Assigned
</option>

<option value="Completed">
Completed
</option>

</select>

<button type="submit">

Filter Status

</button>

</form>

<br>

<form method="GET">

<select name="category">

<option value="">
All Categories
</option>

<option value="Electrical">
Electrical
</option>

<option value="Plumbing">
Plumbing
</option>

<option value="HVAC">
HVAC
</option>

<option value="Cleaning">
Cleaning
</option>

</select>

<button type="submit">

Filter Category

</button>

</form>

</div>

<br>

<table>

<tr>

<th>ID</th>
<th>Title</th>
<th>Resident</th>
<th>Category</th>
<th>Priority</th>
<th>Status</th>
<th>Assigned</th>
<th>Image</th>
<th>Action</th>
<th>Details</th>
<th>Feedback</th>

</tr>

<?php
while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>
<td>

<a href="admin_user_profile.php?name=<?php echo urlencode($row['created_by']); ?>">

<?php echo $row['created_by']; ?>

</a>

</td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['priority']; ?></td>

<td>

<span class="status <?php echo strtolower($row['status']); ?>">

<?php echo $row['status']; ?>

</span>

</td>

<td><?php echo $row['assigned_to']; ?></td>
<td>

<?php if(!empty($row['image'])){ ?>

<img
src="uploads/<?php echo $row['image']; ?>"
width="80"
class="ticket-thumb"
onclick="openImage(this.src)">

<?php } else { ?>

No Image

<?php } ?>

</td>
<td>

<?php if($row['status'] != "Completed"){ ?>

<form method="POST">

<input
type="hidden"
name="ticket_id"
value="<?php echo $row['id']; ?>">

<button
name="complete_ticket"
class="complete-btn">

Mark Completed

</button>

</form>

<?php } else { ?>

<span class="done-text">
Completed
</span>

<?php } ?>

</td>
<td>

<a
href="ticket_details.php?id=<?php echo $row['id']; ?>"
class="report-btn">

View

</a>

</td>
<td>

<?php if(!empty($row['feedback'])) { ?>

<div style="
background:#f0fdf4;
padding:10px;
border-radius:10px;
border-left:4px solid #16a34a;">

⭐ <strong><?php echo $row['rating']; ?>/5</strong>

<br><br>

<?php echo $row['feedback']; ?>

</div>

<?php } else { ?>

<span style="color:#9ca3af;">
No Feedback Yet
</span>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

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