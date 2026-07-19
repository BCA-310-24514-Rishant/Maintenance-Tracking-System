<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
    exit();
}

$currentMonth = date('m');
$currentYear = date('Y');

$setting = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM maintenance_settings ORDER BY id DESC LIMIT 1")
);

$totalClients = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users WHERE role='Client' AND approval_status='Approved'")
);

$monthlyAmount = $setting['amount'];

$expectedCollection = $totalClients * $monthlyAmount;

$collectedData = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT SUM(amount) AS collected
         FROM maintenance_payments
         WHERE status='Approved'
         AND MONTH(payment_date)='$currentMonth'
         AND YEAR(payment_date)='$currentYear'"
    )
);

$collectedAmount = $collectedData['collected'] ?? 0;

$pendingAmount = $expectedCollection - $collectedAmount;

$payments = mysqli_query(
    $conn,
    "SELECT 
    users.name AS client_name,
    users.flat_no,
        maintenance_payments.id,
        maintenance_payments.amount,
        maintenance_payments.utr_number,
        maintenance_payments.status,
        maintenance_payments.payment_date
     FROM users
     LEFT JOIN maintenance_payments
     ON users.name = maintenance_payments.client_name
     AND MONTH(maintenance_payments.payment_date)='$currentMonth'
     AND YEAR(maintenance_payments.payment_date)='$currentYear'
     WHERE users.role='Client'
     AND users.approval_status='Approved'
     ORDER BY users.name ASC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Monthly Collection Report</title>

<link rel="stylesheet" href="css/style.css">

<style>
.report-box{
    background:white;
    color:#111827;
    padding:35px;
    margin:30px auto;
    max-width:1000px;
    border-radius:16px;
}

.report-box h1{
    text-align:center;
}

.report-summary{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:15px;
    margin:25px 0;
}

.report-card{
    background:#f3f4f6;
    padding:18px;
    border-radius:12px;
    text-align:center;
}

.report-card h3{
    font-size:15px;
    color:#6b7280;
}

.report-card p{
    font-size:24px;
    font-weight:bold;
}

.report-box table{
    width:100%;
    border-collapse:collapse;
}

.report-box th,
.report-box td{
    border:1px solid #d1d5db;
    padding:10px;
    text-align:center;
}

.print-btn{
    margin-bottom:20px;
}

@media print{
    .print-btn{
        display:none;
    }
}
</style>

</head>

<body>

<div class="report-box">

<button onclick="window.print()" class="complete-btn print-btn">
Download / Print PDF
</button>

<h1>Monthly Maintenance Collection Report</h1>

<p><strong>Month:</strong> <?php echo date('F Y'); ?></p>

<div class="report-summary">

<div class="report-card">
<h3>Total Residents</h3>
<p><?php echo $totalClients; ?></p>
</div>

<div class="report-card">
<h3>Monthly Charge</h3>
<p>₹<?php echo $monthlyAmount; ?></p>
</div>

<div class="report-card">
<h3>Collected</h3>
<p>₹<?php echo $collectedAmount; ?></p>
</div>

<div class="report-card">
<h3>Pending</h3>
<p>₹<?php echo $pendingAmount; ?></p>
</div>

</div>

<table>

<tr>
<th>ID</th>
<th>Resident</th>
<th>Flat No</th>
<th>Amount</th>
<th>UTR</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($payments)){ ?>

<tr>
<td><?php echo $row['id'] ?? '-'; ?></td>
<td>

<a href="resident_profile.php?name=<?php echo urlencode($row['client_name']); ?>">

<?php echo $row['client_name']; ?>

</a>

</td>
<td><?php echo $row['flat_no']; ?></td>
<td><?php echo !empty($row['amount']) ? '₹'.$row['amount'] : '-'; ?></td>
<td><?php echo !empty($row['utr_number']) ? $row['utr_number'] : '-'; ?></td>

<td>
<?php echo !empty($row['status']) ? $row['status'] : 'Not Paid'; ?>
</td>

<td>
<?php
echo !empty($row['payment_date'])
? date('d M Y', strtotime($row['payment_date']))
: '-';
?>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>