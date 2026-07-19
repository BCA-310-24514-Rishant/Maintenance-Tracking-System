<?php

$conn = mysqli_connect(
    "127.0.0.1",
    "root",
    "",
    "maintenance_db"
);

if(!$conn){
    die("Connection Failed");
}

?>