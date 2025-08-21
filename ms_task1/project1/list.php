<?php
$conn = mysqli_connect("localhost", "root", "", "training");

if (!$conn) {
    echo json_encode(['error' => 'DB not connected']);
    exit;
}

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);

$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

echo json_encode(['users' => $users]);
?>