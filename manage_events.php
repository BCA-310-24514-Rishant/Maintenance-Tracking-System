<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
}

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query(
        $conn,
        "DELETE FROM events WHERE id='$id'"
    );

    echo "<script>
    alert('Event deleted successfully');
    window.location='manage_events.php';
    </script>";
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM events ORDER BY event_date ASC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Events</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Maintenance</h2>

<a href="admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
<a href="add_event.php"><i class="fa-solid fa-calendar-plus"></i> Add Event</a>
<a href="manage_events.php"><i class="fa-solid fa-calendar-days"></i> Manage Events</a>
<a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>Manage Events</h2>

<div class="header-center">
Edit or delete society events
</div>

<div class="header-right">

<a href="add_event.php" class="complete-btn">
<i class="fa-solid fa-plus"></i>
Add Event
</a>

</div>

</div>

<div class="card chart-card">

<table>

<tr>
<th>ID</th>
<th>Title</th>
<th>Description</th>
<th>Date</th>
<th>Time</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['description']; ?></td>

<td><?php echo date('d M Y', strtotime($row['event_date'])); ?></td>

<td><?php echo date('h:i A', strtotime($row['event_time'])); ?></td>

<td>

<a href="edit_event.php?id=<?php echo $row['id']; ?>" class="report-btn">
Edit
</a>

<a
href="manage_events.php?delete=<?php echo $row['id']; ?>"
class="logout-btn"
onclick="return confirm('Are you sure you want to delete this event?');">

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