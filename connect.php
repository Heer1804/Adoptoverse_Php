<?php
$host = "127.0.0.1";   
$user = "root";
$pass = "";
$db   = "project";
$port = 3307;
$con = mysqli_connect($host, $user, $pass, $db, $port);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
