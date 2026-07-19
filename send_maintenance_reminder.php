<?php

session_start();

include 'includes/db.php';
include 'includes/send_email.php';

if($_SESSION['role'] != "Admin"){
    header("Location: login.php");
}

$setting = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM maintenance_settings
         ORDER BY id DESC
         LIMIT 1"
    )
);

$currentMonth = date('m');
$currentYear = date('Y');

$clients = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE role='Client'
     AND approval_status='Approved'"
);

$sentCount = 0;

while($client = mysqli_fetch_assoc($clients)){

    $clientName = $client['name'];

    $paid = mysqli_num_rows(
        mysqli_query(
            $conn,
            "SELECT * FROM maintenance_payments
             WHERE client_name='$clientName'
             AND status='Approved'
             AND MONTH(payment_date)='$currentMonth'
             AND YEAR(payment_date)='$currentYear'"
        )
    );

    if($paid == 0){

        sendEmail(
            $client['email'],
            "Maintenance Charge Reminder",
            "Hello ".$clientName.",<br><br>
            This is a reminder to pay your monthly maintenance charge.<br><br>
            <b>Amount:</b> ₹".$setting['amount']."<br>
            <b>Due Day:</b> ".$setting['due_day']." of this month<br><br>
            Please login to the Maintenance Tracker and complete your payment.<br><br>
            Thank you."
        );

        $sentCount++;
    }
}

echo "<script>
alert('Reminder email sent to $sentCount unpaid residents');
window.location='admin_dashboard.php';
</script>";

?>