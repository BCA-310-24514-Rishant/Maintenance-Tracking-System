<?php

session_start();
include 'includes/db.php';

if(!isset($_SESSION['email'])){
    header("Location: login.php");
}

$email = $_SESSION['email'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($result);

if(isset($_POST['update_profile'])){

    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $birthday = $_POST['birthday'];
    $flat_no = $_POST['flat_no'];
$block_name = $_POST['block_name'];
$emergency_contact = $_POST['emergency_contact'];
    if(!preg_match('/^[0-9]{10}$/', $phone)){

    echo "<script>
    alert('Phone number must contain exactly 10 digits');
    </script>";

    exit();
}

if($birthday > date('Y-m-d')){

    echo "<script>
    alert('Future birth dates are not allowed');
    </script>";

    exit();
}

    $profile_image = $user['profile_image'];

    if(!empty($_FILES['profile_image']['name'])){

        $profile_image = time()."_".$_FILES['profile_image']['name'];

        move_uploaded_file(
            $_FILES['profile_image']['tmp_name'],
            "uploads/profile/".$profile_image
        );
    }

    mysqli_query(
        $conn,
        "UPDATE users
         SET phone='$phone',
    address='$address',
    birthday='$birthday',
    flat_no='$flat_no',
    block_name='$block_name',
    emergency_contact='$emergency_contact',
    profile_image='$profile_image'
         WHERE email='$email'"
    );

    echo "<script>
    alert('Profile updated successfully');
    window.location='profile.php';
    </script>";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Profile</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="main">

<div class="profile-card">

<h1>Edit Profile</h1>

<form method="POST" enctype="multipart/form-data">

<label>Profile Photo</label>

<img
id="previewImage"
src="uploads/profile/<?php echo $user['profile_image']; ?>"
style="
width:120px;
height:120px;
object-fit:cover;
border-radius:12px;
border:2px solid #ddd;
display:block;
margin-bottom:15px;">

<input
type="file"
name="profile_image"
accept="image/png, image/jpg, image/jpeg"
onchange="previewProfileImage(event)">

<label>Phone</label>
<input
type="text"
name="phone"
id="phone"
maxlength="10"
value="<?php echo $user['phone']; ?>"
onkeyup="validatePhone(this)"
required>

<small id="phoneError" style="color:red; font-weight:600;"></small>

<label>Address</label>
<textarea name="address"><?php echo $user['address']; ?></textarea>

<label>Birthday</label>

<input
type="date"
name="birthday"
max="<?php echo date('Y-m-d'); ?>"
value="<?php echo $user['birthday']; ?>"
required>

<label>Flat Number</label>
<input
type="text"
name="flat_no"
placeholder="Example: B-302"
value="<?php echo $user['flat_no']; ?>">

<label>Block Name</label>
<input
type="text"
name="block_name"
placeholder="Example: Block B"
value="<?php echo $user['block_name']; ?>">

<label>Emergency Contact</label>
<input
type="text"
name="emergency_contact"
id="emergency_contact"
maxlength="10"
placeholder="Enter 10 digit number"
value="<?php echo $user['emergency_contact']; ?>"
onkeyup="validateEmergencyContact(this)">
<small id="emergencyError" style="color:red; font-weight:600;"></small>

<button name="update_profile" class="complete-btn">
Update Profile
</button>

</form>

</div>

</div>
<script>

function validatePhone(input){

    if(/[^0-9]/.test(input.value)){

        document.getElementById("phoneError").innerHTML =
        "Only numbers are allowed";

        input.value = input.value.replace(/[^0-9]/g,'');

    }else{

        document.getElementById("phoneError").innerHTML = "";

    }

}

</script>
<script>

function previewProfileImage(event){

    let image =
    document.getElementById("previewImage");

    image.src =
    URL.createObjectURL(event.target.files[0]);

}

</script>
<script>
function validateEmergencyContact(input){
    if(/[^0-9]/.test(input.value)){
        document.getElementById("emergencyError").innerHTML =
        "Only numbers are allowed";
        input.value = input.value.replace(/[^0-9]/g,'');
    }else{
        document.getElementById("emergencyError").innerHTML = "";
    }
}
</script>
</body>
</html>