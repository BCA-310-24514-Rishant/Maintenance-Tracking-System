<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
}

if(isset($_GET['approve'])){

    $id = $_GET['approve'];

    mysqli_query(
        $conn,
        "UPDATE maintenance_payments
         SET status='Approved'
         WHERE id='$id'"
    );

    $payment = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM maintenance_payments WHERE id='$id'"
    )
);

mysqli_query(
    $conn,
    "INSERT INTO user_notifications
    (user_name, title, message, type)
    VALUES
    (
    '".$payment['client_name']."',
    'Payment Approved',
    'Your maintenance payment of ₹".$payment['amount']." has been approved by admin.',
    'payment'
    )"
);

    echo "<script>
    alert('Payment approved');
    window.location='maintenance_payments.php';
    </script>";
}

if(isset($_GET['reject'])){

    $id = $_GET['reject'];

    mysqli_query(
        $conn,
        "UPDATE maintenance_payments
         SET status='Rejected'
         WHERE id='$id'"
    );

    $payment = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM maintenance_payments WHERE id='$id'"
    )
);

mysqli_query(
    $conn,
    "INSERT INTO user_notifications
    (user_name, title, message, type)
    VALUES
    (
    '".$payment['client_name']."',
    'Payment Rejected',
    'Your maintenance payment of ₹".$payment['amount']." was rejected. Please check and submit again.',
    'payment'
    )"
);

    echo "<script>
    alert('Payment rejected');
    window.location='maintenance_payments.php';
    </script>";
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM maintenance_payments
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Maintenance Payments</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="main">

<div class="card chart-card">

<h2>Maintenance Payments</h2>

<table>

<tr>
<th>ID</th>
<th>Client</th>
<th>Amount</th>
<th>UTR</th>
<th>Screenshot</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['client_name']; ?></td>
<td>₹<?php echo $row['amount']; ?></td>
<td><?php echo $row['utr_number']; ?></td>

<td>
<img
src="uploads/<?php echo $row['payment_screenshot']; ?>"
width="80"
class="ticket-thumb"
onclick="openImage(this.src)">
</td>

<td><?php echo $row['status']; ?></td>

<td>

<?php if($row['status'] == "Pending"){ ?>

<a
href="maintenance_payments.php?approve=<?php echo $row['id']; ?>"
class="complete-btn">
Approve
</a>

<a
href="maintenance_payments.php?reject=<?php echo $row['id']; ?>"
class="logout-btn">
Reject
</a>

<?php } else { ?>

<?php echo $row['status']; ?>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<div id="imageModal" class="image-modal">

<span class="close-modal" onclick="closeImage()">
&times;
</span>

<img id="modalImage" class="modal-content">

</div>

<script>
function openImage(src){
    document.getElementById("imageModal").style.display = "block";
    document.getElementById("modalImage").src = src;
}

function closeImage(){
    document.getElementById("imageModal").style.display = "none";
}
</script>

</body>
</html>