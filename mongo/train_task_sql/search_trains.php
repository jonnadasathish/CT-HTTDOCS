<?php
header("Content-Type: application/json");
require "db.php";
$action = $_GET['action'] ?? '';
if ($action === 'trains') {
    $fromStation = mysqli_real_escape_string($conn, trim($_GET['fromStation'] ?? ''));
    $toStation   = mysqli_real_escape_string($conn, trim($_GET['toStation'] ?? ''));

    if ($fromStation === '' || $toStation === '') {
        echo json_encode(["trains" => []]);
        exit;
    }

$query = "SELECT ts.*, t.train_no, t.train_name, s.station_code, s.station_name
FROM trains t
JOIN train_stations ts1 
    ON t.train_id = ts1.train_id
JOIN train_stations ts2 
    ON t.train_id = ts2.train_id
JOIN train_stations ts 
    ON t.train_id = ts.train_id
JOIN stations s 
    ON ts.station_id = s.station_id
WHERE ts1.station_id = (SELECT station_id FROM stations WHERE station_code = '$fromStation')
  AND ts2.station_id = (SELECT station_id FROM stations WHERE station_code = '$toStation')
  AND ts1.seq < ts2.seq
ORDER BY t.train_no, ts.seq
";

$result = mysqli_query($conn, $query);
$allStations = [];
while ($row = mysqli_fetch_assoc($result)) {
    $allStations[] = $row;
}

echo json_encode($allStations);
}

?>