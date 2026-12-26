<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "student_mgmt";
$port = 3306; // Change to 3307 if XAMPP MySQL uses port 3307

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database,
    $port
);  

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

?>