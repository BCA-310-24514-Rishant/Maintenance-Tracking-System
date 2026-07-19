<?php

session_start();
include 'includes/db.php';
include 'includes/send_email.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
}

if(isset($_POST['publish'])){

    $title = $_POST['title'];
    $message = $_POST['message'];

    mysqli_query(
        $conn,
        "INSERT INTO notices(title,message)
        VALUES('$title','$message')"
    );

$clients = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE role='Client'
     AND approval_status='Approved'"
);

while($client = mysqli_fetch_assoc($clients)){

    mysqli_query(
        $conn,
        "INSERT INTO user_notifications
        (
        user_name,
        title,
        message,
        type
        )
        VALUES
        (
        '".$client['name']."',
        'New Notice',
        '".$title."',
        'notice'
        )"
    );
}

    $clients = mysqli_query(
    $conn,
    "SELECT email FROM users WHERE role='Client'"
);

while($client = mysqli_fetch_assoc($clients)){

    sendEmail(
        $client['email'],
        "New Notice Published",
        "A new notice has been published:<br><br>
        <b>Title:</b> ".$title."<br>
        <b>Message:</b> ".$message."<br><br>
        Please login to the system for more details."
    );

}

    echo "<script>alert('Notice published successfully');</script>";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Publish Notice</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Maintenance</h2>

<a href="admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
<a href="view_tickets.php"><i class="fa-solid fa-ticket"></i> View Tickets</a>
<a href="assign_ticket.php"><i class="fa-solid fa-user-gear"></i> Assign Ticket</a>
<a href="bills.php"><i class="fa-solid fa-file-invoice-dollar"></i> Bills</a>
<a href="add_bill.php"><i class="fa-solid fa-plus"></i> Add Bill</a>
<a href="publish_notice.php"><i class="fa-solid fa-bullhorn"></i> Publish Notice</a>
<a href="generate_report.php"><i class="fa-solid fa-file-pdf"></i> Generate Report</a>
<a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>Publish Notice</h2>

<div class="header-center">
Share important information with clients
</div>

<div class="header-right">

<a href="logout.php" class="logout-btn">
Logout
</a>

</div>

</div>

<div class="card chart-card">

<h3>
<i class="fa-solid fa-bullhorn"></i>
Notice Details
</h3>

<form method="POST">

<label>Notice Title</label>
<input type="text" name="title" placeholder="Enter notice title" required>

<label>Notice Message</label>
<textarea name="message" placeholder="Write important notice here" required></textarea>

<button name="publish" class="complete-btn">
<i class="fa-solid fa-paper-plane"></i>
Publish Notice
</button>

</form>

</div>

</div>

</body>
</html>