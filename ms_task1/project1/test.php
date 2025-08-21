<?php
$conn = mysqli_connect("localhost", "root", "", "training");

if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

if ($_FILES['file']['error'] !== 0){
    echo json_encode(['error' => 'File upload failed']);
    exit;
}

$file = fopen($_FILES['file']['tmp_name'], 'r');
$header = fgetcsv($file); 

while (($data = fgetcsv($file, 1000, ",")) !== FALSE) {
    $id = $data[0];
    $name = $data[1];
    $email = $data[2];
    $mobile = $data[3];
    $address = $data[4];
    $password = $data[5];
    $status = $data[6];
    $created = $data[7];
    $modified = $data[8];
    if($name!=='name'){
        $query = "INSERT INTO users (id, name, email, mobile, address, password, status, created_date, modifie_date) 
              VALUES ('$id', '$name', '$email', '$mobile', '$address', '$password', '$status', '$created', '$modified')";
    }
    

    mysqli_query($conn, $query);
}

fclose($file);

echo json_encode(['success' => true]);
?>