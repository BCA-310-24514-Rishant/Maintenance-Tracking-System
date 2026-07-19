<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
}

if(isset($_POST['add_bill'])){

    $client_name = $_POST['client_name'];
    $amount = $_POST['amount'];
    $paid_amount = $_POST['paid_amount'];
    $due_amount = $amount - $paid_amount;
    $payment_date = $_POST['payment_date'];
    if($payment_date > date('Y-m-d')){

    echo "<script>
    alert('Future dates are not allowed');
    </script>";

    exit();
}
    $remarks = $_POST['remarks'];
    $payment_link = $_POST['payment_link'];

    if($due_amount == 0){
        $status = "Paid";
    }else{
        $status = "Due";
    }

    mysqli_query(
    $conn,
    "INSERT INTO bills
    (
        client_name,
        amount,
        paid_amount,
        due_amount,
        status,
        payment_date,
        remarks,
        payment_link
    )
    VALUES
    (
        '$client_name',
        '$amount',
        '$paid_amount',
        '$due_amount',
        '$status',
        '$payment_date',
        '$remarks',
        '$payment_link'
    )"
);
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Add Bill</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Maintenance</h2>

<a href="admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
<a href="view_tickets.php"><i class="fa-solid fa-ticket"></i> View Tickets</a>
<a href="assign_ticket.php"><i class="fa-solid fa-user-gear"></i> Assign Ticket</a>
<a href="bills.php"><i class="fa-solid fa-file-invoice-dollar"></i> Bills</a>
<a href="add_bill.php"><i class="fa-solid fa-plus"></i> Add Bill</a>
<a href="publish_notice.php">
<i class="fa-solid fa-bullhorn"></i>
Publish Notice
</a>
<a href="generate_report.php"><i class="fa-solid fa-file-pdf"></i> Generate Report</a>
<a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>Add Bill</h2>

<div class="header-center">
Create payment record for client
</div>

<div class="header-right">

<a href="logout.php" class="logout-btn">
Logout
</a>

</div>

</div>

<div class="card chart-card">

<h3>
<i class="fa-solid fa-file-invoice-dollar"></i>
Bill Details
</h3>

<form method="POST">

<label>Client Name</label>
<input type="text" name="client_name" placeholder="Enter client name" required>

<label>Total Amount</label>
<input type="number" name="amount" placeholder="Enter total amount" required>

<label>Paid Amount</label>
<input type="number" name="paid_amount" placeholder="Enter paid amount" required>

<label>Payment Date</label>
<input
type="date"
name="payment_date"
max="<?php echo date('Y-m-d'); ?>"
required>

<label>Payment Link</label>

<input
type="url"
name="payment_link"
placeholder="Paste payment link here">

<label>Remarks</label>
<textarea name="remarks" placeholder="Enter remarks"></textarea>

<button name="add_bill" class="complete-btn">
<i class="fa-solid fa-plus"></i>
Add Bill
</button>

</form>

</div>

</div>

</body>
</html>