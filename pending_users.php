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
        "UPDATE users SET approval_status='Approved' WHERE id='$id'"
    );

    echo "<script>
    alert('User approved successfully');
    window.location='pending_users.php';
    </script>";
}

if(isset($_GET['reject'])){

    $id = $_GET['reject'];

    mysqli_query(
        $conn,
        "DELETE FROM users WHERE id='$id'"
    );

    echo "<script>
    alert('User rejected and removed');
    window.location='pending_users.php';
    </script>";
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE approval_status='Pending'
     AND role!='Admin'
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Pending Users</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Maintenance</h2>

<a href="admin_dashboard.php">
<i class="fa-solid fa-house"></i>
Dashboard
</a>

<a href="pending_users.php">
<i class="fa-solid fa-user-clock"></i>
Pending Users
</a>

<a href="manage_users.php">
<i class="fa-solid fa-users"></i>
Manage Users
</a>

<a href="logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>Pending User Approvals</h2>

<div class="header-center">
Approve or reject new registrations
</div>

<div class="header-right">
<a href="logout.php" class="logout-btn">Logout</a>
</div>

</div>

<div class="card chart-card">

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['role']; ?></td>
<td><?php echo $row['approval_status']; ?></td>

<td>

<a
href="pending_users.php?approve=<?php echo $row['id']; ?>"
class="complete-btn">
Approve
</a>

<a
href="pending_users.php?reject=<?php echo $row['id']; ?>"
class="logout-btn"
onclick="return confirm('Are you sure you want to reject this user?');">
Reject
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>