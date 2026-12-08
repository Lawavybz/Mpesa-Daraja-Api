<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "mpesa";

$db = mysqli_connect($host, $user, $password, $dbname);

if (!$db) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($db, "utf8mb4");