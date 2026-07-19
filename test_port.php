<?php

echo "START<br>";

$conn = @mysqli_connect(
    "127.0.0.1",
    "root",
    "",
    "",
    3306
);

echo "AFTER CONNECT<br>";

if($conn){
    echo "CONNECTED";
}else{
    echo mysqli_connect_error();
}

?>