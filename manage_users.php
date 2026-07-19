<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
}
if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    $checkUser = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE id='$id'"
    );

    $userData = mysqli_fetch_assoc($checkUser);

    if($userData['email'] == $_SESSION['email']){

        echo "<script>
        alert('You cannot delete your own account');
        window.location='manage_users.php';
        </script>";

        exit();
    }

    mysqli_query(
        $conn,
        "DELETE FROM users WHERE id='$id'"
    );

    echo "<script>
    alert('User deleted successfully');
    window.location='manage_users.php';
    </script>";
}

$search = "";

if(isset($_GET['search'])){

    $search = $_GET['search'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM users
WHERE role != 'Admin'
AND (
    name LIKE '%$search%'
    OR email LIKE '%$search%'
)
         ORDER BY id DESC"
    );

}else{

    $result = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE role != 'Admin'
     ORDER BY id DESC"
);

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Users</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Maintenance</h2>

<a href="admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
<a href="manage_users.php"><i class="fa-solid fa-users"></i> Manage Users</a>
<a href="view_tickets.php"><i class="fa-solid fa-ticket"></i> View Tickets</a>
<a href="assign_ticket.php"><i class="fa-solid fa-user-gear"></i> Assign Ticket</a>
<a href="bills.php"><i class="fa-solid fa-file-invoice-dollar"></i> Bills</a>
<a href="generate_report.php"><i class="fa-solid fa-file-pdf"></i> Generate Report</a>
<a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>Manage Users</h2>

<div class="header-center">
View all registered users
</div>

<div class="header-right">

<a href="logout.php" class="logout-btn">
Logout
</a>

</div>

</div>

<div class="card chart-card">

<h3>
<i class="fa-solid fa-users"></i>
All Users
</h3>

<form method="GET">

<input
type="text"
name="search"
placeholder="Search user by name or email"
value="<?php echo $search; ?>">

<button type="submit">
Search
</button>

</form>

<br>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Joined</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<a href="admin_user_profile.php?id=<?php echo $row['id']; ?>">
<?php echo $row['name']; ?>
</a>
</td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['role']; ?></td>

<td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
<td>

<a
href="manage_users.php?delete=<?php echo $row['id']; ?>"
class="logout-btn"
onclick="return confirm('Are you sure you want to delete this user?');">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>