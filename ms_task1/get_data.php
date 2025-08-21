<?php
$conn = mysqli_connect("localhost", "root", "", "training");
$sql = "SELECT id,name,email,mobile,address,status FROM users";
$result = mysqli_query($conn, $sql);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="users.csv"');

$handle = fopen('php://output', 'w');

// $filename = "data.csv";

$headers = array('id','name','email', 'mobile','address','status');

fputcsv($handle, $headers);

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($handle, $row);
}

fclose($handle);

// echo "CSV file '$filename' created successfully.";

mysqli_close($conn);

?>