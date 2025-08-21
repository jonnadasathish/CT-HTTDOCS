<?php
require 'vendor/autoload.php';
use MongoDB\Client;

header('Content-Type: application/json');

$client = new Client("mongodb://localhost:27017");
$db = $client->training;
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
                        'Station Code' => $record['Station Code'],
                        'Station Name' => $record['Station Name']
                    ];
                    $trains[$record['Train No']] = [
                        'Train No' => $record['Train No'],
                        'Train Name' => $record['Train Name'],
                        'Source Station Name' => $record['Source Station Name'] ?? '',
                        'Destination Station Name' => $record['Destination Station Name'] ?? ''
                    ];
                }
            }
        }
        fclose($handle);
    }   
    $db->timetable->drop();
    $db->stations->drop();
    $db->trains->drop();

    if ($timetable) $db->timetable->insertMany($timetable);
    if ($stations) $db->stations->insertMany(array_values($stations));
    if ($trains) $db->trains->insertMany(array_values($trains));

    echo json_encode([
        "message" => "Data imported successfully",
        "timetable" => count($timetable),
        "stations" => count($stations),
        "trains" => count($trains)
    ]);
    exit;
}

if($action==='train_info'){
    $input=$_GET['train_input'] ?? '';
    if (trim($input) === '') {
        echo json_encode(["trains_info" => []]);
        exit;
    }
    $cursor = $db->timetable->find([
        'Train No' => $input,
        ]
    );
    $train_info=[];
    foreach ($cursor as $info){
        $train_info[$info['SEQ']]=[
                'Train No' => $info['Train No'],
                'Train Name' => $info['Train Name'],
                'Departure Time' => $info['Departure Time'],
                'Arrival Time' => $info['Arrival time'],
                'Distance' => $info['Distance'],
                'Source Station' => $info['Station Code'] ,
                'Source Station Name' => $info['Station Name'] ,
                'Destination Station' => $info['Destination Station Name'],
        ];
    }
    echo json_encode(["train_info" => array_values($train_info)]);
    exit;
}

if ($action === 'from_station') {
    $input = $_GET['input'] ?? '';
    if (trim($input) === '') {
        echo json_encode(["users" => []]);
        exit;
    }

    $cursor = $db->stations->find(
        [
            '$or' => [
                ['Station Name' => ['$regex' => $input, '$options' => 'i']],
                ['Station Code' => ['$regex' => $input, '$options' => 'i']]
            ]
        ],
        [
            'projection' => [
                'Station Code' => 1,
                'Station Name' => 1,
                '_id' => 0
            ]
        ]
    );

    $unique = [];
    foreach ($cursor as $station) {
        $unique[$station['Station Code']] = $station;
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

    $fromDocs = $db->timetable->find([
        'Station Code' => $fromStation
    ])->toArray();

    $results = [];
    foreach ($fromDocs as $from) {
        $toDoc = $db->timetable->findOne([
            'Train No' => $from['Train No'],
            'Station Code' => $toStation,
            '$expr' => [
                '$gt' => [
                    ['$toInt' => '$SEQ'],
                    (int)$from['SEQ']
                ]
            ]
        ]);

        if ($toDoc) {
            $train = $db->timetable->findOne(['Train No' => $from['Train No']]);

            $results[] = [
                'Train No' => $from['Train No'],
                'Train Name' => $train['Train Name'] ?? '',
                'Departure Time' => $from['Departure Time'],
                'Arrival Time' => $toDoc['Arrival time'],
                'Distance' => (float)$toDoc['Distance'] - (float)$from['Distance'],
                'Source Station' => $train['Source Station Name'] ?? '',
                'Destination Station' => $train['Destination Station Name'] ?? ''
            ];
        }
    }

    echo json_encode(["trains" => $results]);
    exit;
}

echo json_encode(["message" => "No valid action"]);

