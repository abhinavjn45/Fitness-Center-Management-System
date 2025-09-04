<?php
    date_default_timezone_set('Asia/Kolkata');

    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database = "fitlads";

    $con = mysqli_connect($hostname, $username, $password, $database);

    if (!$con) {
        header('Location: http://localhost/fitlads/error-pages/db-error/');
        exit;
    }
?>