<?php

session_start();
include 'includes/db.php';

$result = mysqli_query(
$conn,
"SELECT * FROM tickets
WHERE status='New'
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>
<title>Notifications</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<h2>New Ticket Notifications</h2>

<table border="1" cellpadding="10">

<tr>

<th>ID</th>
<th>Title</th>
<th>Category</th>
<th>Priority</th>

</tr>

<?php
while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['priority']; ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>