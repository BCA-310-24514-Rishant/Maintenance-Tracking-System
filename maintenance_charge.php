<?php

session_start();
include 'includes/db.php';

$setting = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM maintenance_settings LIMIT 1"
    )
    
);
$payment = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM maintenance_payments
         WHERE client_name='".$_SESSION['user']."'
         ORDER BY id DESC
         LIMIT 1"
    )
);

if(isset($_POST['submit_payment'])){

    $utr = $_POST['utr_number'];

    $screenshot = $_FILES['payment_screenshot']['name'];
    $tmp = $_FILES['payment_screenshot']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "uploads/".$screenshot
    );

    mysqli_query(
        $conn,
        "INSERT INTO maintenance_payments
        (
        client_name,
        amount,
        utr_number,
        payment_screenshot,
        status
        )
        VALUES
        (
        '".$_SESSION['user']."',
        '".$setting['amount']."',
        '$utr',
        '$screenshot',
        'Pending'
        )"
    );

    echo "<script>
    alert('Payment submitted successfully');
    window.location='maintenance_charge.php';
    </script>";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Maintenance Charge</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="main">

<div class="card chart-card">

<h2>Maintenance Charge</h2>

<div class="payment-card">

<div class="payment-left">

<img
src="uploads/<?php echo $setting['qr_code']; ?>"
class="payment-qr">

</div>

<div class="payment-right">

<h2>
<i class="fa-solid fa-qrcode"></i>
Scan QR & Pay
</h2>

<p>
Use any UPI app to scan the QR code and pay your monthly maintenance charge.
</p>

<div class="payment-info">

<div>
<span>Amount</span>
<strong>₹<?php echo $setting['amount']; ?></strong>
</div>

<div>
<span>Last Status</span>

<?php if($payment){ ?>

<?php if($payment['status']=="Approved"){ ?>
<strong class="pay-approved">Approved ✅</strong>

<?php } elseif($payment['status']=="Rejected"){ ?>
<strong class="pay-rejected">Rejected ❌</strong>

<?php } else { ?>
<strong class="pay-pending">Pending ⏳</strong>
<?php } ?>

<?php } else { ?>

<strong class="pay-pending">Not Paid</strong>

<?php } ?>

</div>

</div>

</div>

</div>

<form method="POST" enctype="multipart/form-data" class="payment-form">

<h3>Submit Payment Proof</h3>

<label>UTR Number</label>
<input
type="text"
name="utr_number"
placeholder="Enter UTR / Transaction ID"
required>

<label>Payment Screenshot</label>
<input
type="file"
name="payment_screenshot"
accept="image/*"
required>

<button
name="submit_payment"
class="complete-btn">
Submit Payment
</button>

</form>
<div class="card chart-card">

<h2>My Payment History</h2>

<table>

<tr>
<th>ID</th>
<th>Amount</th>
<th>UTR</th>
<th>Screenshot</th>
<th>Status</th>
<th>Date</th>
<th>Receipt</th>
</tr>

<?php

$history = mysqli_query(
    $conn,
    "SELECT * FROM maintenance_payments
     WHERE client_name='".$_SESSION['user']."'
     ORDER BY id DESC"
);

while($row = mysqli_fetch_assoc($history)){
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td>₹<?php echo $row['amount']; ?></td>
<td><?php echo $row['utr_number']; ?></td>

<td>
<img
src="uploads/<?php echo $row['payment_screenshot']; ?>"
width="80">
</td>

<td><?php echo $row['status']; ?></td>

<td>
<?php echo date('d M Y h:i A', strtotime($row['payment_date'])); ?>
</td>

<td>

<?php if($row['status'] == "Approved"){ ?>

<a
href="payment_receipt.php?id=<?php echo $row['id']; ?>"
class="report-btn">
Download
</a>

<?php } else { ?>

Not Available

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>
</div>

</div>
</body>
</html>