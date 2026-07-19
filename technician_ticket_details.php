<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Technician"){
    header("Location: login.php");
}

$id = $_GET['id'];
$technician = $_SESSION['user'];
if(isset($_POST['save_notes'])){

    $work_notes = $_POST['work_notes'];
    $ticket_id = $_POST['ticket_id'];

    mysqli_query(
        $conn,
        "UPDATE tickets
         SET work_notes='$work_notes'
         WHERE id='$ticket_id'
         AND assigned_to='$technician'"
    );

    echo "<script>
    alert('Work notes saved successfully');
    window.location='technician_ticket_details.php?id=$ticket_id';
    </script>";
}

$result = mysqli_query(
    $conn,
    "SELECT tickets.*, users.phone
     FROM tickets
     LEFT JOIN users
     ON tickets.created_by = users.name
     WHERE tickets.id='$id'
     AND tickets.assigned_to='$technician'"
);

$ticket = mysqli_fetch_assoc($result);

if(!$ticket){
    echo "Ticket not found";
    exit();
}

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

<div class="main">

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
<span>Flat Number</span>
<strong><?php echo !empty($ticket['flat_no']) ? $ticket['flat_no'] : 'Not Added'; ?></strong>
</div>

<div class="ticket-info-box">
<span>Resident Phone</span>
<strong>
<?php echo !empty($ticket['phone']) ? $ticket['phone'] : 'Not Added'; ?>
</strong>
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
Work Notes
</div>

<form method="POST">

<input
type="hidden"
name="ticket_id"
value="<?php echo $ticket['id']; ?>">

<textarea
name="work_notes"
rows="6"
placeholder="Example:
Checked wiring
Replaced damaged switch
Tested power supply"><?php echo $ticket['work_notes']; ?></textarea>

<br><br>

<button
type="submit"
name="save_notes"
class="complete-btn">

<i class="fa-solid fa-floppy-disk"></i>
Save Notes

</button>

</form>

<br>

<?php if(!empty($ticket['image'])){ ?>

<img
src="uploads/<?php echo $ticket['image']; ?>"
class="ticket-detail-image"
onclick="openImage(this.src)">

<?php } ?>

<br><br>

<a href="technician_dashboard.php" class="report-btn">
Back
</a>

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