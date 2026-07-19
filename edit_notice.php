<?php

session_start();
include 'includes/db.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM notices WHERE id='$id'");
$notice = mysqli_fetch_assoc($result);

if(isset($_POST['update_notice'])){

    $title = $_POST['title'];
    $message = $_POST['message'];

    mysqli_query(
        $conn,
        "UPDATE notices
         SET title='$title',
             message='$message',
             updated_at=NOW()
         WHERE id='$id'"
    );

    echo "<script>
    alert('Notice updated successfully');
    window.location='admin_view_notices.php';
    </script>";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Notice</title>

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="main">

<div class="card chart-card">

<h2>Edit Notice</h2>

<form method="POST">

<label>Notice Title</label>
<input type="text" name="title" value="<?php echo $notice['title']; ?>" required>

<label>Notice Message</label>
<textarea name="message" required><?php echo $notice['message']; ?></textarea>

<button name="update_notice" class="complete-btn">
Update Notice
</button>

</form>

</div>

</div>

</body>
</html>