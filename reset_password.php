<?php

include 'includes/db.php';

if(isset($_POST['reset'])){

    $token = $_POST['token'];

    $password = $_POST['password'];

    // Encrypt the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "UPDATE users
            SET password='$hashedPassword',
                reset_token=NULL
            WHERE reset_token='$token'";

    if(mysqli_query($conn,$sql)){
        echo "<script>
        alert('Password Updated Successfully');
        window.location='login.php';
        </script>";
    }

}

$token = $_GET['token'];

?>

<!DOCTYPE html>
<html>

<head>
<title>Reset Password</title>
</head>

<body>

<h2>Reset Password</h2>

<form method="POST">

<input
type="hidden"
name="token"
value="<?php echo $token; ?>">

<input
type="password"
name="password"
placeholder="Enter New Password"
required>

<br><br>

<button name="reset">
Reset Password
</button>

</form>

</body>

</html>