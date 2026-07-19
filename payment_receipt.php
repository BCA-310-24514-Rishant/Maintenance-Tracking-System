<?php

session_start();
include 'includes/db.php';

$id = $_GET['id'];

$payment = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM maintenance_payments WHERE id='$id'"
    )
);

if(!$payment){
    echo "Receipt not found";
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Payment Receipt</title>

<link rel="stylesheet" href="css/style.css">

<style>
.receipt-box{
    max-width:650px;
    margin:40px auto;
    background:white;
    color:#111827;
    padding:35px;
    border-radius:18px;
}

@media print{
    .print-btn{
        display:none;
    }
}
</style>

</head>

<body>

<div class="receipt-box">

<h2>Maintenance Payment Receipt</h2>

<hr>

<p><strong>Receipt ID:</strong> <?php echo $payment['id']; ?></p>
<p><strong>Resident:</strong> <?php echo $payment['client_name']; ?></p>
<p><strong>Amount:</strong> ₹<?php echo $payment['amount']; ?></p>
<p><strong>UTR Number:</strong> <?php echo $payment['utr_number']; ?></p>
<p><strong>Status:</strong> <?php echo $payment['status']; ?></p>
<p><strong>Date:</strong> <?php echo date('d M Y h:i A', strtotime($payment['payment_date'])); ?></p>

<br>

<button onclick="window.print()" class="complete-btn print-btn">
Download / Print Receipt
</button>

</div>

</body>
</html>