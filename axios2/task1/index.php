<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "training");
if (mysqli_connect_error()) {
    echo json_encode(["error" => "DB Connection Error: " . mysqli_connect_error()]);
    exit;
}
else{
    echo "db connected";
}

// $query = "SELECT * FROM states ORDER BY id asc";
// $result = mysqli_query($con, $query);
// // $row= mysqli_fetch_assoc($result);

// ?>

