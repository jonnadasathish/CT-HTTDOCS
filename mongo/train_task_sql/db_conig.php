<?php

// Connect to MySQL
ini_set('max_execution_time', 0); // Unlimited time

$conn = mysqli_connect("localhost", "root", "");
if (!$conn) {
    die(json_encode(['error' => 'Database connection failed']));
}
echo "DB connected successfully<br>";

// Create database
$db_query = "CREATE DATABASE IF NOT EXISTS trains_task";
if (mysqli_query($conn, $db_query)) {
    echo "Database created or already exists.<br>";
} else {
    die("Error creating database: " . mysqli_error($conn));
}

// Select database
mysqli_select_db($conn, "trains_task");

// Create trains table
$train_table_query = "
CREATE TABLE IF NOT EXISTS trains (
    train_id INT AUTO_INCREMENT PRIMARY KEY,
    train_no VARCHAR(20) NOT NULL UNIQUE,
    train_name VARCHAR(150) NOT NULL
)";
mysqli_query($conn, $train_table_query);

// Create stations table
$station_table_query = "
CREATE TABLE IF NOT EXISTS stations (
    station_id INT AUTO_INCREMENT PRIMARY KEY,
    station_name VARCHAR(100) NOT NULL,
    station_code VARCHAR(20) NOT NULL UNIQUE
)";
mysqli_query($conn, $station_table_query);

// Create train_stations table (with all other columns from CSV)
$mapping_table_query = "
CREATE TABLE IF NOT EXISTS train_stations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    train_id INT NOT NULL,
    station_id INT NOT NULL,
    seq INT NOT NULL,
    arrival_time TIME,
    departure_time TIME,
    distance INT,
    source_station_code VARCHAR(20),
    source_station_name VARCHAR(100),
    destination_station_code VARCHAR(20),
    destination_station_name VARCHAR(100),
    FOREIGN KEY (train_id) REFERENCES trains(train_id),
    FOREIGN KEY (station_id) REFERENCES stations(station_id),
    UNIQUE(train_id, station_id, seq)
)";
mysqli_query($conn, $mapping_table_query);


$file = fopen("Train_details_22122017.csv", 'r');
if (!$file) {
    die("Error: Could not open CSV file.");
}

fgetcsv($file, 1000, ",");

while (($data = fgetcsv($file, 1000, ",")) !== FALSE) {
    $train_no = mysqli_real_escape_string($conn, $data[0]);
    $train_name = mysqli_real_escape_string($conn, $data[1]);
    $seq = (int)$data[2];
    $station_code = mysqli_real_escape_string($conn, $data[3]);
    $station_name = mysqli_real_escape_string($conn, $data[4]);
    $arrival_time = mysqli_real_escape_string($conn, $data[5]);
    $departure_time = mysqli_real_escape_string($conn, $data[6]);
    $distance = (int)$data[7];
    $source_station_code = mysqli_real_escape_string($conn, $data[8]);
    $source_station_name = mysqli_real_escape_string($conn, $data[9]);
    $destination_station_code = mysqli_real_escape_string($conn, $data[10]);
    $destination_station_name = mysqli_real_escape_string($conn, $data[11]);

    // Insert train
    mysqli_query($conn, "INSERT IGNORE INTO trains (train_no, train_name) VALUES ('$train_no', '$train_name')");
    $train_id = mysqli_insert_id($conn);
    if ($train_id == 0) {
        $res = mysqli_query($conn, "SELECT train_id FROM trains WHERE train_no = '$train_no'");
        $train_id = mysqli_fetch_assoc($res)['train_id'];
    }

    // Insert station
    mysqli_query($conn, "INSERT IGNORE INTO stations (station_name, station_code) VALUES ('$station_name', '$station_code')");
    $station_id = mysqli_insert_id($conn);
    if ($station_id == 0) {
        $res = mysqli_query($conn, "SELECT station_id FROM stations WHERE station_code = '$station_code'");
        $station_id = mysqli_fetch_assoc($res)['station_id'];
    }

    // Insert into train_stations
    $insert_mapping = "
    INSERT IGNORE INTO train_stations (
        train_id, station_id, seq, arrival_time, departure_time, distance,
        source_station_code, source_station_name, destination_station_code, destination_station_name
    ) VALUES (
        $train_id, $station_id, $seq, '$arrival_time', '$departure_time', $distance,
        '$source_station_code', '$source_station_name', '$destination_station_code', '$destination_station_name'
    )";
    mysqli_query($conn, $insert_mapping);
}

fclose($file);

echo "CSV import completed: trains, stations, and mappings inserted successfully.";


?>
