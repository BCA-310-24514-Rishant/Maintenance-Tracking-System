<?php
session_start();
include 'includes/db.php';
include 'includes/send_email.php';
$email = $_SESSION['email'];

$userQuery = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE email='$email'"
);

$user = mysqli_fetch_assoc($userQuery);

if(isset($_POST['submit'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $priority = $_POST['priority'];
    $flat_no = $_POST['flat_no'];
    $image = $_FILES['image']['name'];

$temp_name = $_FILES['image']['tmp_name'];

move_uploaded_file(
$temp_name,
"uploads/".$image
);

    $sql = "INSERT INTO tickets
(
title,
description,
category,
priority,
flat_no,
status,
created_by,
image
)

VALUES
(
'$title',
'$description',
'$category',
'$priority',
'$flat_no',
'New',
'".$_SESSION['user']."',
'$image'
)";

    if(mysqli_query($conn,$sql))
{
    mysqli_query(
    $conn,
    "INSERT INTO activity_logs(activity,user_name)
     VALUES('Created a new ticket: $title','".$_SESSION['user']."')"
);
    echo "<script>alert('Ticket created successfully. Email sent.');</script>";

sendEmail(

$_SESSION['email'],

"Ticket Created",

"Your maintenance ticket has been created successfully."

);



}
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Create Ticket</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>Client Panel</h2>

<a href="client_dashboard.php">
<i class="fa-solid fa-house"></i>
Dashboard
</a>

<a href="create_ticket.php">
<i class="fa-solid fa-plus"></i>
Create Ticket
</a>

<a href="view_tickets.php">
<i class="fa-solid fa-ticket"></i>
View Tickets
</a>

<a href="my_bills.php">
<i class="fa-solid fa-file-invoice-dollar"></i>
My Bills
</a>

<a href="logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

<div class="main">

<div class="dashboard-header">

<h2>Create Ticket</h2>

<div class="header-center">
Report your maintenance issue easily
</div>

<div class="header-right">

<a href="logout.php" class="logout-btn">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

</div>

<div class="card chart-card">

<h3>
<i class="fa-solid fa-clipboard-list"></i>
Ticket Details
</h3>

<p style="font-size:14px; color:#6b7280; margin-bottom:20px;">
Please fill the form below to raise a new maintenance request.
</p>

<form method="POST" enctype="multipart/form-data">

<label>Ticket Title</label>
<input type="text" name="title" placeholder="Example: Fan not working" required>

<label>Description</label>
<textarea name="description" placeholder="Describe your issue in detail" required></textarea>

<label>Category</label>
<select name="category" required>
<option>Electrical</option>
<option>Plumbing</option>
<option>HVAC</option>
<option>Cleaning</option>
</select>

<label>Priority</label>
<select name="priority" required>
<option>Low</option>
<option>Medium</option>
<option>High</option>
</select>

<label>Flat Number</label>

<input
type="text"
name="flat_no"
value="<?php echo !empty($user['flat_no']) ? $user['flat_no'] : 'Please update your profile first'; ?>"
readonly>

<?php if(empty($user['flat_no'])){ ?>
<p style="color:#f59e0b;">
Please update your profile and add flat number before creating ticket.
</p>
<?php } ?>

<label>Upload Image</label>
<input type="file" name="image">

<button name="submit" class="complete-btn">
<i class="fa-solid fa-paper-plane"></i>
Submit Ticket
</button>

</form>

</div>

</div>

</body>

</html>