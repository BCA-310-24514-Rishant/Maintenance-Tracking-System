<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
}

if(isset($_POST['save_charge'])){

    $amount = $_POST['amount'];
    $due_day = $_POST['due_day'];
$reminder_days = $_POST['reminder_days'];
    $qr_code = $_FILES['qr_code']['name'];
    $tmp = $_FILES['qr_code']['tmp_name'];

    move_uploaded_file($tmp, "uploads/".$qr_code);

    mysqli_query($conn, "DELETE FROM maintenance_settings");

    mysqli_query(
    $conn,
    "INSERT INTO maintenance_settings(amount, qr_code, due_day, reminder_days)
     VALUES('$amount','$qr_code','$due_day','$reminder_days')"
);

    echo "<script>
    alert('Maintenance charge updated successfully');
    window.location='set_maintenance_charge.php';
    </script>";
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Set Maintenance Charge</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="main">

<div class="card chart-card">

<h2>Set Maintenance Charge</h2>

<form method="POST" enctype="multipart/form-data">

<label>Maintenance Amount</label>
<input type="number" name="amount" placeholder="Enter amount" required>

<label>Upload Admin QR Code</label>
<input type="file" name="qr_code" accept="image/*" required>

<label>Monthly Due Day</label>
<input
type="number"
name="due_day"
min="1"
max="28"
placeholder="Example: 10"
required>

<label>Reminder Before Due Date</label>
<input
type="number"
name="reminder_days"
min="1"
max="10"
placeholder="Example: 3"
required>

<button name="save_charge" class="complete-btn">
Save Charge
</button>

</form>

</div>

</div>

</body>
</html>