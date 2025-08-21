<?php
header("Content-Type: application/json");
require "db.php";


$action = $_GET['action'] ?? '';

if ($action === 'station_search') {
    $station_input = trim($_GET['station_input'] ?? '');
    if ($station_input === '') {
        echo json_encode(["stations" => []]);
        exit;
    }

    

    $stations_query = "SELECT station_id, station_name, station_code
        FROM stations
        WHERE station_name LIKE '%$station_input%'
           OR station_code LIKE '%$station_input%'
        ORDER BY station_name
    ";
    $result = mysqli_query($conn, $stations_query);
    $stations = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $stations[] = $row;
    }
    echo json_encode(["stations" => $stations]);
    exit;
}
