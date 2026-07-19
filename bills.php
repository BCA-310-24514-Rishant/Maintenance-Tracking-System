<?php

session_start();

include 'includes/db.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
}

$result = mysqli_query(
$conn,
"SELECT * FROM bills ORDER BY id DESC"
);
$totalRevenue = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT SUM(paid_amount) as total FROM bills"
    )
);

$totalDue = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT SUM(due_amount) as total FROM bills"
    )
);

$paidBills = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM bills WHERE status='Paid'"
    )
);

$dueBills = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM bills WHERE status='Due'"
    )
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Bills Management</title>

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

<h2>Bills Management</h2>

<div class="header-center">
Track payments and pending dues
</div>

<div class="header-right">

<a href="logout.php" class="logout-btn">
Logout
</a>

</div>

</div>
<div class="cards">

<div class="dashboard-card green">
<div class="card-icon">💰</div>
<div>
<h3>Total Revenue</h3>
<p>₹<?php echo $totalRevenue['total'] ?? 0; ?></p>
</div>
</div>

<div class="dashboard-card blue">
<div class="card-icon">🟢</div>
<div>
<h3>Paid Bills</h3>
<p><?php echo $paidBills; ?></p>
</div>
</div>

<div class="dashboard-card yellow">
<div class="card-icon">🔴</div>
<div>
<h3>Due Bills</h3>
<p><?php echo $dueBills; ?></p>
</div>
</div>

<div class="dashboard-card purple">
<div class="card-icon">⚠️</div>
<div>
<h3>Pending Amount</h3>
<p>₹<?php echo $totalDue['total'] ?? 0; ?></p>
</div>
</div>

</div>
<div class="card chart-card">

<h3>
<i class="fa-solid fa-file-invoice-dollar"></i>
Payment Records
</h3>

<table>

<tr>
<th>ID</th>
<th>Client</th>
<th>Total Amount</th>
<th>Paid</th>
<th>Due</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['client_name']; ?></td>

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
<td>

<a
href="edit_bill.php?id=<?php echo $row['id']; ?>"
class="report-btn">

Edit

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>

</html>