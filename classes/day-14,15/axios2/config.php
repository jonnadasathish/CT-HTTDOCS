<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "training");
if (mysqli_connect_error()) {
    echo json_encode(["error" => "DB Connection Error: " . mysqli_connect_error()]);
    exit;
}