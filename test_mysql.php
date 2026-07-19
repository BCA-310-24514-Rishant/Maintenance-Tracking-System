<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    $conn = mysqli_connect(
        "127.0.0.1",
        "root",
        "",
        "maintenance_db",
        3306
    );

    echo "DATABASE CONNECTED";

} catch (Exception $e) {

    echo $e->getMessage();

}

?>