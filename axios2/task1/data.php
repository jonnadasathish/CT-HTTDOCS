<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "training");
if (mysqli_connect_error()) {
    echo json_encode(["error" => "DB Connection Error: " . mysqli_connect_error()]);
    exit;
}
// header('Content-Type: application/json');

// Connect to database (assumed $conn is your mysqli connection)
$result = mysqli_query($conn, "SELECT id, state_name, capital, cm FROM states");

// Fetch all rows into an array
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

// Output JSON
echo json_encode($data);