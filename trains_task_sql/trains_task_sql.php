<?php


header('Content-Type: application/json');

$conn = mysqli_connect("localhost", "root", "", "training");
if (!$conn) {
    echo json_encode(["message" => "Database connection failed: " . mysqli_connect_error()]);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'reload') {
    $header = null;
    $timetable = [];
    $stations = [];
    $trains = [];

    if (($handle = fopen("Train_details_22122017.csv", 'r')) !== false) {
        while (($row = fgetcsv($handle, 1000, ",")) !== false) {
            if (!$header) {
                $header = $row;
            } else {
                $record = array_combine($header, $row);
                if ($record) {
                    $timetable[] = $record;
                    $stations[$record['Station Code']] = [
                        'Station_Code' => $record['Station Code'],
                        'Station_Name' => $record['Station Name']
                    ];
                    $trains[$record['Train No']] = [
                        'Train_No' => $record['Train No'],
                        'Train_Name' => $record['Train Name'],
                        'Source_Station_Name' => $record['Source Station Name'] ?? '',
                        'Destination_Station_Name' => $record['Destination Station Name'] ?? ''
                    ];
                }
            }
        }
        fclose($handle);
    }

    // Drop and recreate tables
    mysqli_query($conn, "DROP TABLE IF EXISTS timetable");
    mysqli_query($conn, "DROP TABLE IF EXISTS stations");
    mysqli_query($conn, "DROP TABLE IF EXISTS trains");

    mysqli_query($conn, "
        CREATE TABLE timetable (
            Train_No VARCHAR(10),
            Train_Name VARCHAR(255),
            SEQ INT,
            Station_Code VARCHAR(10),
            Station_Name VARCHAR(255),
            Arrival_Time VARCHAR(10),
            Departure_Time VARCHAR(10),
            Distance FLOAT,
            Source_Station_Name VARCHAR(255),
            Destination_Station_Name VARCHAR(255)
        )
    ");
    mysqli_query($conn, "
        CREATE TABLE stations (
            Station_Code VARCHAR(10) PRIMARY KEY,
            Station_Name VARCHAR(255)
        )
    ");
    mysqli_query($conn, "
        CREATE TABLE trains (
            Train_No VARCHAR(10) PRIMARY KEY,
            Train_Name VARCHAR(255),
            Source_Station_Name VARCHAR(255),
            Destination_Station_Name VARCHAR(255)
        )
    ");

    // Insert data
    if ($timetable) {
        $stmt = mysqli_prepare($conn, "
            INSERT INTO timetable (Train_No, Train_Name, SEQ, Station_Code, Station_Name, Arrival_Time, Departure_Time, Distance, Source_Station_Name, Destination_Station_Name)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        foreach ($timetable as $record) {
            $train_no = $record['Train No'];
            $train_name = $record['Train Name'];
            $seq = $record['SEQ'];
            $station_code = $record['Station Code'];
            $station_name = $record['Station Name'];
            $arrival_time = $record['Arrival time'];
            $departure_time = $record['Departure Time'];
            $distance = $record['Distance'];
            $source_station_name = $record['Source Station Name'] ?? '';
            $destination_station_name = $record['Destination Station Name'] ?? '';
            mysqli_stmt_bind_param($stmt, "ssisssssss", $train_no, $train_name, $seq, $station_code, $station_name, $arrival_time, $departure_time, $distance, $source_station_name, $destination_station_name);
            mysqli_stmt_execute($stmt);
        }
        mysqli_stmt_close($stmt);
    }

    if ($stations) {
        $stmt = mysqli_prepare($conn, "INSERT INTO stations (Station_Code, Station_Name) VALUES (?, ?)");
        foreach ($stations as $station) {
            $station_code = $station['Station_Code'];
            $station_name = $station['Station_Name'];
            mysqli_stmt_bind_param($stmt, "ss", $station_code, $station_name);
            mysqli_stmt_execute($stmt);
        }
        mysqli_stmt_close($stmt);
    }

    if ($trains) {
        $stmt = mysqli_prepare($conn, "
            INSERT INTO trains (Train_No, Train_Name, Source_Station_Name, Destination_Station_Name)
            VALUES (?, ?, ?, ?)
        ");
        foreach ($trains as $train) {
            $train_no = $train['Train_No'];
            $train_name = $train['Train_Name'];
            $source_station_name = $train['Source_Station_Name'];
            $destination_station_name = $train['Destination_Station_Name'];
            mysqli_stmt_bind_param($stmt, "ssss", $train_no, $train_name, $source_station_name, $destination_station_name);
            mysqli_stmt_execute($stmt);
        }
        mysqli_stmt_close($stmt);
    }

    echo json_encode([
        "message" => "Data imported successfully",
        "timetable" => count($timetable),
        "stations" => count($stations),
        "trains" => count($trains)
    ]);
    exit;
}

if ($action === 'train_info') {
    $input = $_GET['train_input'] ?? '';
    if (trim($input) === '') {
        echo json_encode(["trains_info" => []]);
        exit;
    }

    $stmt = mysqli_prepare($conn, "
        SELECT Train_No, Train_Name, Departure_Time, Arrival_Time, Distance, Station_Code AS Source_Station, 
               Station_Name AS Source_Station_Name, Destination_Station_Name
        FROM timetable
        WHERE Train_No = ?
        ORDER BY SEQ
    ");
    mysqli_stmt_bind_param($stmt, "s", $input);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $train_info = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    echo json_encode(["train_info" => $train_info]);
    exit;
}

if ($action === 'from_station') {
    $input = $_GET['input'] ?? '';
    if (trim($input) === '') {
        echo json_encode(["users" => []]);
        exit;
    }

    $input = "%$input%";
    $stmt = mysqli_prepare($conn, "
        SELECT Station_Code, Station_Name
        FROM stations
        WHERE Station_Name LIKE ? OR Station_Code LIKE ?
    ");
    mysqli_stmt_bind_param($stmt, "ss", $input, $input);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $stations = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    $unique = [];
    foreach ($stations as $station) {
        $unique[$station['Station_Code']] = [
            'Station Code' => $station['Station_Code'],
            'Station Name' => $station['Station_Name']
        ];
    }

    echo json_encode(["users" => array_values($unique)]);
    exit;
}

if ($action === 'trains') {
    $fromStation = trim($_GET['fromStation']);
    $toStation = trim($_GET['toStation']);
    if ($fromStation === '' || $toStation === '') {
        echo json_encode(["trains" => []]);
        exit;
    }

    $stmt = mysqli_prepare($conn, "
        SELECT t1.Train_No, t1.Train_Name, t1.Departure_Time, t2.Arrival_Time,
               (t2.Distance - t1.Distance) AS Distance,
               t1.Source_Station_Name AS Source_Station,
               t1.Destination_Station_Name AS Destination_Station
        FROM timetable t1
        JOIN timetable t2 ON t1.Train_No = t2.Train_No
        WHERE t1.Station_Code = ? AND t2.Station_Code = ? AND t2.SEQ > t1.SEQ
    ");
    mysqli_stmt_bind_param($stmt, "ss", $fromStation, $toStation);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $results = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    echo json_encode(["trains" => $results]);
    exit;
}

mysqli_close($conn);
echo json_encode(["message" => "No valid action"]);
?>