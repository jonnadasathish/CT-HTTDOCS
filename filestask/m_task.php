<?php
$conn = mysqli_connect("localhost", "root", "", "training");
$sql = "SELECT * FROM trains";
$result = mysqli_query($conn, $sql);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="data.csv"');

$handle = fopen('php://output', 'w');

$filename = "data.csv";

$headers = array("TrainNo", "TrainName", "SEQ", "StationCode", "StationName", "ArrivalTime", "DepartureTime", "Distance", "SourceStation", "SourceStationName", "DestinationStation", "DestinationStationName");

fputcsv($handle, $headers);

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($handle, $row);
}

fclose($handle);

echo "CSV file '$filename' created successfully.";

mysqli_close($conn);

?>