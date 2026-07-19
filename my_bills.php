<?php

session_start();

include 'includes/db.php';

if($_SESSION['role'] != "Client"){
    header("Location: login.php");
}

$client = $_SESSION['user'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM bills WHERE client_name='$client' ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>My Bills</title>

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

<a href="view_tickets.php">
<i class="fa-solid fa-ticket"></i>
View Tickets
</a>

<a href="my_bills.php">
<i class="fa-solid fa-file-invoice-dollar"></i>
My Bills
</a>

<a href="logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>My Bills</h2>

<div class="header-center">
View your payment details and pending dues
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
<i class="fa-solid fa-file-invoice-dollar"></i>
Payment Details
</h3>

<table>

<tr>
<th>ID</th>
<th>Total Amount</th>
<th>Paid Amount</th>
<th>Due Amount</th>
<th>Status</th>
<th>Payment Date</th>
<th>Remarks</th>
<th>Payment</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>₹<?php echo $row['amount']; ?></td>

<td>₹<?php echo $row['paid_amount']; ?></td>

<td>₹<?php echo $row['due_amount']; ?></td>

<td>
<?php if($row['status']=="Paid"){ ?>

<span style="color:green;font-weight:bold;">
Paid
</span>

<?php } else { ?>

<span style="color:red;font-weight:bold;">
Due
</span>

<?php } ?>
</td>

<td><?php echo $row['payment_date']; ?></td>

<td><?php echo $row['remarks']; ?></td>
<td>

<?php if($row['status']=="Due" && !empty($row['payment_link'])){ ?>

<a
href="<?php echo $row['payment_link']; ?>"
target="_blank"
class="report-btn">

Pay Now

</a>

<?php } else { ?>

No Payment Link

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>

</html>