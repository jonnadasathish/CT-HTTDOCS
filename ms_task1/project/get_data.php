<?php

$conn = mysqli_connect("localhost", "root", "", "training");

if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

if ($_FILES['file']['error'] !== 0) {
    echo json_encode(['error' => 'File upload failed']);
    exit;
}

$file = fopen($_FILES['file']['tmp_name'], 'r');
$header = fgetcsv($file); // skip or use the header

while (($data = fgetcsv($file, 1000, ",")) !== FALSE) {
    print_r($data);
    // Example assuming 9 columns in your CSV: id, name, email, mobile, address, password, status, created_date, modifie_date
    $id = $data[0];
    $name = $data[1];
    $email = $data[2];
    $mobile = $data[3];
    $address = $data[4];
    $password = $data[5];
    $status = $data[6];
    $created = $data[7];
    $modified = $data[8];

    $query = "INSERT INTO users (id, name, email, mobile, address, password, status, created_date, modifie_date) 
              VALUES ('$id', '$name', '$email', '$mobile', '$address', '$password', '$status', '$created', '$modified')";

    // mysqli_query($conn, $query);
}

fclose($file);

echo json_encode(['success' => true]);


// $con = mysqli_connect("localhost", "root", "", "training");
// $sql = "SELECT id,name,email,mobile,address,status FROM users";
// $result = mysqli_query($con, $sql);

// header('Content-Type: text/csv');
// header('Content-Disposition: attachment; filename="users.csv"');

// $handle = fopen('php://output', 'w');


// $headers = array('id','name','email', 'mobile','address','status');

// fputcsv($handle, $headers);

// while ($row = mysqli_fetch_assoc($result)) {
//     fputcsv($handle, $row);
// }

// fclose($handle);


// mysqli_close($con);

?>