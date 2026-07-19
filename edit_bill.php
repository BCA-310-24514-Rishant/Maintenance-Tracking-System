<?php

session_start();
include 'includes/db.php';

$id = $_GET['id'];

$result = mysqli_query(
$conn,
"SELECT * FROM bills WHERE id='$id'"
);

$bill = mysqli_fetch_assoc($result);

if(isset($_POST['update_bill'])){

    $paid_amount = $_POST['paid_amount'];

    $due_amount = $bill['amount'] - $paid_amount;

    if($due_amount <= 0){
        $status = "Paid";
        $due_amount = 0;
    }else{
        $status = "Due";
    }

    mysqli_query(
        $conn,
        "UPDATE bills
        SET paid_amount='$paid_amount',
            due_amount='$due_amount',
            status='$status'
        WHERE id='$id'"
    );

    echo "<script>
    alert('Bill Updated Successfully');
    window.location='bills.php';
    </script>";
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Bill</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="main">

<div class="card chart-card">

<h2>Update Payment</h2>

<form method="POST">

<label>Total Amount</label>

<input
type="number"
value="<?php echo $bill['amount']; ?>"
readonly>

<label>Paid Amount</label>

<input
type="number"
name="paid_amount"
value="<?php echo $bill['paid_amount']; ?>"
required>

<button
name="update_bill"
class="complete-btn">

Update Bill

</button>

</form>

</div>

</div>

</body>

</html>