<?php
$conn = mysqli_connect("localhost", "root", "", "training");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['state_id'])) {
    $state_id = intval($_POST['state_id']);
    $result = mysqli_query($conn, "SELECT id, city FROM cities WHERE state_id = $state_id");
    $cities = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $cities[] = $row;
    }
    echo json_encode($cities);
    exit();
}

if (isset($_POST['city_id'])) {
    $city_id = intval($_POST['city_id']);
    $result = mysqli_query($conn, "SELECT area, corporator, population FROM areas WHERE city_id = $city_id");
    $areas = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $areas[] = $row;
    }
    echo json_encode($areas);
    exit();
}

echo json_encode([]);
