
<?php
$conn = mysqli_connect("localhost", "root", "", "training");
if($conn){
    echo "db connected";
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    die("File upload failed");
}

$tmpPath = $_FILES['file']['tmp_name'];


$file = fopen($tmpPath, 'r');
if (!$file) {
    die("Could not open uploaded file");
}

$table_rows = [];
while (($data = fgetcsv($file, 1000, ",")) !== FALSE) {
    $table_rows[] = $data;
    foreach($table_rows as $k => $val){
    if($table_rows){
    $query="INSERT INTO users (id, name, email, mobile, address,password, status) VALUES ('$val[0]', '$val[1]', '$val[2]', '$val[3]', '$val[4]', '$val[5]', '$val[6]')";
    $result = mysqli_query($conn, $query);
    }
    else{
        exit;
    }
}
}


?>
