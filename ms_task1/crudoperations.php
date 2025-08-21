<?php
header('Content-Type: application/json');
 
$con = mysqli_connect("localhost", "root", "", "training");
if (mysqli_connect_error()) {
    echo json_encode(["error" => "DB Connection Error: " . mysqli_connect_error()]);
    exit;
}
 
$action = $_POST['action'] ?? $_GET['action'] ?? '';
 
function esc($str) {
    global $con;
    return mysqli_real_escape_string($con, $str);
}
 
if ($action === 'add') {
    $name = esc($_POST["name"]);
    $email = esc($_POST["email"]);
    $mobile = esc($_POST["mobile"]);
    $address = esc($_POST["address"]);
    $password = $_POST["password"];
    $status = (int)$_POST["status"];
    $query = "INSERT INTO users (name, email, mobile, address, password, status)
              VALUES ('$name', '$email', '$mobile', '$address', '$password', '$status')";
    $result = mysqli_query($con, $query);
    echo json_encode(["success" => $result]);
    exit;
}
if ($action === 'update') {
    $id = (int)$_POST['id'];
    $name = esc($_POST["name"]);
    $email = esc($_POST["email"]);
    $mobile = esc($_POST["mobile"]);
    $address = esc($_POST["address"]);
    $status = (int)$_POST["status"];
 
    $query = "UPDATE users SET name='$name', email='$email', mobile='$mobile', address='$address',
              status='$status' WHERE id=$id";
    $result = mysqli_query($con, $query);
    echo json_encode(["success" => $result]);
    exit;
}
if ($action === 'delete') {
    $id = (int)$_POST['id'];
    $result = mysqli_query($con, "DELETE FROM users WHERE id=$id");
    echo json_encode(["success" => $result]);
    exit;
}
if ($action === 'list') {
    $res = mysqli_query($con, "SELECT id, name, email, mobile, address, status, created_date, modifie_date FROM users ORDER BY id ASC");
    $users = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $users[] = $row;
    }
    echo json_encode(["users" => $users]);
    exit;
}
?>