<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Technician"){
    header("Location: login.php");
    exit();
}

$technician = $_SESSION['user'];

$reviews = mysqli_query(
    $conn,
    "SELECT * FROM tickets
     WHERE assigned_to='$technician'
     AND rating IS NOT NULL
     AND rating > 0
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>My Reviews</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="main">

<div class="card chart-card">

<h2>
<i class="fa-solid fa-star"></i>
My Ratings & Reviews
</h2>

<?php if(mysqli_num_rows($reviews)>0){ ?>

<?php while($row = mysqli_fetch_assoc($reviews)){ ?>

<div class="feedback-card">

<h3><?php echo $row['created_by']; ?></h3>

<p>
⭐ <?php echo $row['rating']; ?>/5
</p>

<p>
<?php echo $row['feedback']; ?>
</p>

<small>
Ticket #<?php echo $row['id']; ?> |
<?php echo $row['title']; ?>
</small>

</div>

<?php } ?>

<?php } else { ?>

<p>No reviews yet.</p>

<?php } ?>

</div>

</div>

</body>
</html>