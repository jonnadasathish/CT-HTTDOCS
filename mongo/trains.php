<?php
require 'vendor/autoload.php';

header('Content-Type: application/json');
$client = new MongoDB\Client("mongodb://localhost:27017");
 $timetableCollection=$client->training->timetable;
 $action = $_GET['action'] ?? '';


 if ($action === 'trains') {
        $fromStation = trim($_GET['input1']);
        $toStation = trim($_GET['input2']);
        if ($fromStation === '') {
            echo json_encode(["trains" => []]);
            exit;
        }
        $pipeline = [
            ['$match' => ['station_name' => ['$regex' => '^' . preg_quote($fromStation) . '$', '$options' => 'i']]],
            ['$lookup' => [
                'from' => 'timetable',
                'let' => ['fromTrainNo' => '$train_no', 'fromSeq' => '$seq', 'fromDistance' => '$distance', 'fromDeptTime' => '$dept_time'],
                'pipeline' => [
                    ['$match' => ['station_name' => ['$regex' => '^' . preg_quote($toStation) . '$', '$options' => 'i']]],
                    ['$match' => ['$expr' => ['$eq' => ['$train_no', '$$fromTrainNo']]]],
                    ['$match' => ['$expr' => ['$gt' => ['$seq', '$$fromSeq']]]],
                    ['$project' => [
                        'train_no' => 1,
                        'arrival_time' => 1,
                        'distance' => ['$subtract' => ['$distance', '$$fromDistance']]
                    ]]
                ],
                'as' => 'toStationDetails'
            ]],
            ['$unwind' => ['$path' => '$toStationDetails', 'preserveNullAndEmptyArrays' => true]],
            ['$lookup' => [
                'from' => 'trains',
                'localField' => 'train_no',
                'foreignField' => '_id',
                'as' => 'trainDetails'
            ]],
            ['$unwind' => ['$path' => '$trainDetails', 'preserveNullAndEmptyArrays' => true]],
            ['$project' => [
                'train_no' => 1,
                'departure' => '$dept_time',
                'arrival' => '$toStationDetails.arrival_time',
                'distance' => '$toStationDetails.distance',
                'train_name' => '$trainDetails.train_name',
                'source' => '$trainDetails.source_station_name',
                'destination' => '$trainDetails.dest_station_name'
            ]],
            ['$sort' => ['departure' => 1]],
            ['$limit' => 10]
        ];
        // debugLog("Executing pipeline: " . json_encode($pipeline));
        $trains = $timetableCollection->aggregate($pipeline)->toArray();
        echo json_encode(["trains" => $trains]);
        exit;
    }

    echo json_encode(["trains" => []]);