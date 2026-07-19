<?php

session_start();
include 'includes/db.php';
if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query(
        $conn,
        "DELETE FROM notices WHERE id='$id'"
    );

    echo "<script>
    alert('Notice deleted successfully');
    window.location='admin_view_notices.php';
    </script>";
}

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM notices ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Notices</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Maintenance</h2>

<a href="admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
<a href="publish_notice.php"><i class="fa-solid fa-bullhorn"></i> Publish Notice</a>
<a href="admin_view_notices.php"><i class="fa-solid fa-eye"></i> View Notices</a>
<a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>Published Notices</h2>

<div class="header-center">
View and edit notices
</div>

<div class="header-right">
<a href="publish_notice.php" class="complete-btn">
<i class="fa-solid fa-plus"></i>
New Notice
</a>
</div>

</div>

<div class="card chart-card">

<table>

<tr>
<th>ID</th>
<th>Title</th>
<th>Message</th>
<th>Published</th>
<th>Updated</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['message']; ?></td>

<td>
<?php echo date('d M Y h:i A', strtotime($row['created_at'])); ?>
</td>

<td>
<?php
if(!empty($row['updated_at'])){
    echo date('d M Y h:i A', strtotime($row['updated_at']));
}else{
    echo "Not Updated";
}
?>
</td>

<td>

<a href="edit_notice.php?id=<?php echo $row['id']; ?>" class="report-btn">
Edit
</a>

<a
href="admin_view_notices.php?delete=<?php echo $row['id']; ?>"
class="logout-btn"
onclick="return confirm('Are you sure you want to delete this notice?');">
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