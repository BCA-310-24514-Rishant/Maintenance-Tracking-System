<?php
session_start();

include 'includes/db.php';
include 'includes/send_email.php';
$techniciansList = mysqli_query(
    $conn,
    "SELECT name FROM users WHERE role='Technician'"
);
$unassignedTickets = mysqli_query(
    $conn,
    "SELECT id, title FROM tickets
     WHERE status='New'
     AND (assigned_to IS NULL OR assigned_to='')
     ORDER BY id DESC"
);

if(isset($_POST['assign'])){

    $ticket_id = $_POST['ticket_id'];
$technician = trim($_POST['technician']);

if(empty($technician)){

    echo "<script>
    alert('Please enter technician name');
    </script>";

    exit();
}

if(!preg_match('/^[a-zA-Z ]+$/', $technician)){

    echo "<script>
    alert('Technician name can contain only alphabets');
    </script>";

    exit();
}

$checkTech = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE name='$technician'
     AND role='Technician'"
);

if(mysqli_num_rows($checkTech)==0){

    echo "<script>
    alert('Technician not found');
    </script>";

    exit();
}

    $sql = "UPDATE tickets 
        SET assigned_to='$technician',
            status='Assigned',
            assigned_at=NOW()
        WHERE id='$ticket_id'";

    mysqli_query($conn,$sql);
    $user = $_SESSION['user'];

mysqli_query(
    $conn,
    "INSERT INTO activity_logs(activity,user_name)
     VALUES('Assigned ticket ID $ticket_id to $technician','$user')"
);

    $techQuery = mysqli_query(
$conn,
"SELECT email
FROM users
WHERE name='$technician'
AND role='Technician'"
);

$techData = mysqli_fetch_assoc($techQuery);

    if($techData){

sendEmail(

$techData['email'],

"New Ticket Assigned",

"Hello ".$technician.",

A new maintenance ticket has been assigned to you.

Ticket ID: ".$ticket_id."

Please login to the system and check the details."

);

}

echo "Ticket Assigned";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Assign Ticket</title>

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

<a href="publish_notice.php">
<i class="fa-solid fa-bullhorn"></i>
Publish Notice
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

<h2>Assign Ticket</h2>

<div class="header-center">
Assign tickets to technicians or mark tickets completed
</div>

<div class="header-right">

<a href="logout.php" class="logout-btn">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

</div>

<div class="card chart-card">

<h3>
<i class="fa-solid fa-user-gear"></i>
Ticket Assignment Form
</h3>

<p style="font-size:14px; color:#6b7280; margin-bottom:20px;">
Enter ticket ID and technician name exactly as saved in users table.
</p>

<form method="POST">

<label>Ticket ID</label>

<select name="ticket_id" required>

<option value="">
Select Unassigned Ticket
</option>

<?php while($ticket = mysqli_fetch_assoc($unassignedTickets)){ ?>

<option value="<?php echo $ticket['id']; ?>">
Ticket #<?php echo $ticket['id']; ?> - <?php echo $ticket['title']; ?>
</option>

<?php } ?>

</select>

<label>Technician Name</label>

<select name="technician" required>

<option value="">
Select Technician
</option>

<?php while($tech = mysqli_fetch_assoc($techniciansList)){ ?>

<option value="<?php echo $tech['name']; ?>">
<?php echo $tech['name']; ?>
</option>

<?php } ?>

</select>



<div style="display:flex; gap:15px; flex-wrap:wrap;">

<button name="assign" class="complete-btn" type="submit">
<i class="fa-solid fa-paper-plane"></i>
Assign Ticket
</button>



</div>

</form>

</div>

</div>

</body>
</html>