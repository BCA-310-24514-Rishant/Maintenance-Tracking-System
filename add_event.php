<?php

session_start();
include 'includes/db.php';
include 'includes/send_email.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
}

if(isset($_POST['add_event'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    if($event_date < date('Y-m-d')){

    echo "<script>
    alert('Past dates are not allowed for events');
    </script>";

    exit();
}
    $event_time = $_POST['event_time'];

    mysqli_query(
        $conn,
        "INSERT INTO events(title,description,event_date,event_time,is_read)
VALUES('$title','$description','$event_date','$event_time',0)"
    );
    $clients = mysqli_query(
    $conn,
    "SELECT name,email FROM users
     WHERE role='Client'
     AND approval_status='Approved'"
);

while($client = mysqli_fetch_assoc($clients)){

    sendEmail(
        $client['email'],
        "New Upcoming Event",
        "A new event has been scheduled:<br><br>
        <b>Event:</b> ".$title."<br>
        <b>Description:</b> ".$description."<br>
        <b>Date:</b> ".$event_date."<br>
        <b>Time:</b> ".$event_time."<br><br>
        Please login to the system for more details."
    );
    mysqli_query(
    $conn,
    "INSERT INTO user_notifications
    (user_name, title, message, type)
    VALUES
    (
    '".$client['name']."',
    'New Society Event',
    'Event: ".$title." on ".$event_date." at ".$event_time.". ".$description."',
    'event'
    )"
);

}

    echo "<script>alert('Event added successfully');</script>";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Add Event</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Maintenance</h2>

<a href="admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
<a href="add_event.php"><i class="fa-solid fa-calendar-plus"></i> Add Event</a>
<a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>Add Event</h2>

<div class="header-center">
Create upcoming maintenance events
</div>

<div class="header-right">
<a href="logout.php" class="logout-btn">Logout</a>
</div>

</div>

<div class="card chart-card">

<h3>
<i class="fa-solid fa-calendar-plus"></i>
Event Details
</h3>

<form method="POST">

<label>Event Title</label>
<input type="text" name="title" placeholder="Example: Water supply maintenance" required>

<label>Description</label>
<textarea name="description" placeholder="Write event details" required></textarea>

<label>Event Date</label>
<input
type="date"
name="event_date"
min="<?php echo date('Y-m-d'); ?>"
required>

<label>Event Time</label>
<input type="time" name="event_time" required>

<button name="add_event" class="complete-btn">
<i class="fa-solid fa-plus"></i>
Add Event
</button>

</form>

</div>

</div>

</body>
</html>