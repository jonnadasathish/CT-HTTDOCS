<?php
require 'config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Fetch users from DB
$query = "SELECT id, name, email, phone, address, status, created_date, modify_date FROM users ORDER BY created_date DESC";
$result = mysqli_query($con, $query);

if (!$result) {
    echo json_encode(['error' => 'Database query failed']);
    exit;
}

$users = [];

while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

echo json_encode($users);
?>
