<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h1>Welcome <?php echo $_SESSION['user']; ?></h1>

<a href="create_ticket.php">Create Ticket</a>
<br><br>

<a href="view_tickets.php">View Tickets</a>
<br><br>

<a href="logout.php">Logout</a>

</div>

</body>
</html>