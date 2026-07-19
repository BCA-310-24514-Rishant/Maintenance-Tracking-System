<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
}

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM events WHERE id='$id'"
);

$event = mysqli_fetch_assoc($result);

if(isset($_POST['update_event'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];

    if($event_date < date('Y-m-d')){

        echo "<script>
        alert('Past dates are not allowed');
        </script>";

    }else{

        mysqli_query(
            $conn,
            "UPDATE events
             SET title='$title',
                 description='$description',
                 event_date='$event_date',
                 event_time='$event_time'
             WHERE id='$id'"
        );

        echo "<script>
        alert('Event updated successfully');
        window.location='manage_events.php';
        </script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Event</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="main">

<div class="card chart-card">

<h2>Edit Event</h2>

<form method="POST">

<label>Event Title</label>

<input
type="text"
name="title"
value="<?php echo $event['title']; ?>"
required>

<label>Description</label>

<textarea
name="description"
required><?php echo $event['description']; ?></textarea>

<label>Event Date</label>

<input
type="date"
name="event_date"
value="<?php echo $event['event_date']; ?>"
min="<?php echo date('Y-m-d'); ?>"
required>

<label>Event Time</label>

<input
type="time"
name="event_time"
value="<?php echo $event['event_time']; ?>"
required>

<button
name="update_event"
class="complete-btn">

Update Event

</button>

</form>

</div>

</div>

</body>

</html>