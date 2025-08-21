<?php
header('Content-Type: application/json');
require_once 'db_conig.php';

$action = $_GET['action'] ?? '';

if ($action === 'station_search') {
    $station_input = trim($_GET['station_input'] ?? '');
    if ($station_input === '') {
        echo json_encode(["stations" => []]);
        exit;
    }

    $station_input = mysqli_real_escape_string($con, $station_input);

    $stations_query = "
        SELECT station_id, station_name, station_code
        FROM stations
        WHERE station_name LIKE '%$station_input%'
           OR station_code LIKE '%$station_input%'
        ORDER BY station_name
    ";
    $result = mysqli_query($con, $stations_query);
    $stations = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $stations[] = $row;
    }
    echo json_encode(["stations" => $stations]);
    exit;
}
if ($action === 'trains') {
    $fromStation = mysqli_real_escape_string($con, trim($_GET['fromStation'] ?? ''));
    $toStation   = mysqli_real_escape_string($con, trim($_GET['toStation'] ?? ''));

    if ($fromStation === '' || $toStation === '') {
        echo json_encode(["trains" => []]);
        exit;
    }

    $query = "
        SELECT DISTINCT t.train_id, t.train_no, t.train_name
        FROM trains t
        JOIN train_stations ts1 ON t.train_id = ts1.train_id
        JOIN train_stations ts2 ON t.train_id = ts2.train_id
        WHERE ts1.station_id = (SELECT station_id FROM stations WHERE station_code = '$fromStation')
          AND ts2.station_id = (SELECT station_id FROM stations WHERE station_code = '$toStation')
          AND ts1.seq < ts2.seq
        ORDER BY t.train_no
    ";

    $result = mysqli_query($con, $query);
    $trains = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $trains[] = $row;
    }

    echo json_encode(["trains" => $trains]);
    exit;
}

if ($action === 'train_info') {
    $train_no = mysqli_real_escape_string($con, trim($_GET['train_input'] ?? ''));
    if ($train_no === '') {
        echo json_encode(["train_info" => []]);
        exit;
    }

    $query = "
        SELECT 
            s.station_code AS source_station,
            s.station_name AS source_station_name,
            ts.arrival_time,
            ts.departure_time,
            ts.distance
        FROM train_stations ts
        JOIN stations s ON ts.station_id = s.station_id
        JOIN trains t ON ts.train_id = t.train_id
        WHERE t.train_no = '$train_no'
        ORDER BY ts.seq
    ";

    $result = mysqli_query($con, $query);
    $info = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $info[] = $row;
    }
    echo json_encode(["train_info" => $info]);
    exit;
}

echo json_encode(["error" => "Invalid action"]);
?>
