
<?php
$conn = mysqli_connect("localhost", "root", "", "training");

$sql = "SELECT * FROM trains";
$result = mysqli_query($conn, $sql);



$handle = fopen('data1.txt', 'w');

$headers = array("TrainNo", "TrainName", "SEQ", "StationCode", "StationName", "ArrivalTime", "DepartureTime", "Distance", "SourceStation", "SourceStationName", "DestinationStation", "DestinationStationName");

// function write_csv_row($handle, $fields) {
//     $escaped = array_map(function($field) {
//         return '"' . str_replace('"', '""', $field) . '"';
//     }, $fields);

//     $line = implode(",", $escaped) . "\n";
//     fwrite($handle, $line);

// }

// write_csv_row($handle, $headers);

fwrite($handle, implode(",",$headers)."\r\n");

while ($row = mysqli_fetch_assoc($result)) {
    $value = array_values($row);
    $line =  implode(",",$value)."\r\n";
    // echo $line;
    fwrite($handle, $line);
}

// echo $handle;
fclose($handle);
mysqli_close($conn);

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="data1.txt"');
readfile("data1.txt");
exit;
?>