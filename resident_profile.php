<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
    exit();
}

$name = $_GET['name'];

$user = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM users WHERE name='$name'"
    )
);

if(!$user){
    echo "Resident not found";
    exit();
}

$totalTickets = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM tickets WHERE created_by='$name'"
    )
);

$payments = mysqli_query(
    $conn,
    "SELECT * FROM maintenance_payments
     WHERE client_name='$name'
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Resident Profile</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="main">

<div class="profile-admin-card">

<div class="profile-top">

<div class="profile-avatar">
<i class="fa-solid fa-user"></i>
</div>

<div>
<h1><?php echo $user['name']; ?></h1>
<p>
<i class="fa-solid fa-house"></i>
<?php echo !empty($user['flat_no']) ? $user['flat_no'] : 'Flat Not Added'; ?>
</p>
</div>

<a href="maintenance_collection_report.php" class="logout-btn">
Back
</a>

</div>

<div class="profile-info-grid">

<div class="profile-info-box">
<span>Flat No</span>
<strong><?php echo !empty($user['flat_no']) ? $user['flat_no'] : 'Not Added'; ?></strong>
</div>

<div class="profile-info-box">
<span>Email</span>
<strong><?php echo $user['email']; ?></strong>
</div>

<div class="profile-info-box">
<span>Phone</span>
<strong><?php echo !empty($user['phone']) ? $user['phone'] : 'Not Added'; ?></strong>
</div>

<div class="profile-info-box">
<span>Block</span>
<strong><?php echo !empty($user['block_name']) ? $user['block_name'] : 'Not Added'; ?></strong>
</div>

<div class="profile-info-box">
<span>Total Tickets</span>
<strong><?php echo $totalTickets; ?></strong>
</div>

</div>

</div>

<div class="card chart-card">

<h2>
<i class="fa-solid fa-money-check-dollar"></i>
Maintenance Payment History
</h2>

<table>

<tr>
<th>ID</th>
<th>Amount</th>
<th>UTR</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($payments)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td>₹<?php echo $row['amount']; ?></td>
<td><?php echo $row['utr_number']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo date('d M Y', strtotime($row['payment_date'])); ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>