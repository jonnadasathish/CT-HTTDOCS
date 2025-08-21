<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "trains_task"; // change this to your DB name

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die(json_encode(["error" => "Database connection failed: " . mysqli_connect_error()]));
}
?>
