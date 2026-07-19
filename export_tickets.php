<?php

include 'includes/db.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="tickets.csv"');

$output = fopen('php://output', 'w');

fputcsv($output, array(
    'ID',
    'Title',
    'Category',
    'Priority',
    'Status',
    'Assigned To',
    'Created By'
));

$result = mysqli_query(
    $conn,
    "SELECT * FROM tickets"
);

while($row = mysqli_fetch_assoc($result)){

    fputcsv($output, array(
        $row['id'],
        $row['title'],
        $row['category'],
        $row['priority'],
        $row['status'],
        $row['assigned_to'],
        $row['created_by']
    ));
}

fclose($output);

exit();

?>