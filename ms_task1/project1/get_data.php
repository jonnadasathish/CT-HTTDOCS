<?php
$conn = mysqli_connect("localhost", "root", "", "training");

if (!$conn) {
    die("DB connection failed");
}

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="users.csv"');

$output = fopen("php://output", "w");

fputcsv($output, ['id', 'name', 'email', 'mobile', 'address', 'password', 'status', 'created_date', 'modifie_date']);

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, $row);
}

fclose($output);
?>