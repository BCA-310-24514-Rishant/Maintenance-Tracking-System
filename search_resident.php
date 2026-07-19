<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
    exit();
}

$result = null;

if(isset($_POST['search'])){

    $flat_no = $_POST['flat_no'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE flat_no='$flat_no'
         LIMIT 1"
    );
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Search Resident</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="main">

<div class="card chart-card">

<h2>
<i class="fa-solid fa-magnifying-glass"></i>
Search Resident by Flat Number
</h2>

<form method="POST">

<input
type="text"
name="flat_no"
placeholder="Example: B-302"
required>

<button
name="search"
class="complete-btn">
Search
</button>

</form>

</div>
<?php

if($result && mysqli_num_rows($result)>0){

$user = mysqli_fetch_assoc($result);
$totalTickets = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM tickets
         WHERE created_by='".$user['name']."'"
    )
);
$lastPayment = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM maintenance_payments
         WHERE client_name='".$user['name']."'
         ORDER BY id DESC
         LIMIT 1"
    )
);

?>

<div class="profile-admin-card">

<div class="profile-top">

<div class="profile-avatar">
<i class="fa-solid fa-user"></i>
</div>

<div>
<h1><?php echo $user['name']; ?></h1>
<p>
Flat No:
<?php echo $user['flat_no']; ?>
</p>
</div>

</div>

<div class="profile-info-grid">

<div class="profile-info-box">
<span>Email</span>
<strong><?php echo $user['email']; ?></strong>
</div>

<div class="profile-info-box">
<span>Phone</span>
<strong><?php echo $user['phone']; ?></strong>
</div>

<div class="profile-info-box">
<span>Block</span>
<strong><?php echo $user['block_name']; ?></strong>
</div>

<div class="profile-info-box">
<span>Total Tickets</span>
<strong><?php echo $totalTickets; ?></strong>
</div>

<div class="profile-info-box">
<span>Maintenance Status</span>

<strong>

<?php

if($lastPayment){

    echo $lastPayment['status'];

}else{

    echo "Not Paid";

}

?>

</strong>

</div>

</div>

</div>
<a
href="resident_profile.php?name=<?php echo urlencode($user['name']); ?>"
class="report-btn">

<i class="fa-solid fa-user"></i>
View Full Profile

</a>
<?php } ?>
</div>
</body>
</html>