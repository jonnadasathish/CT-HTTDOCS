<?php
require 'vendor/autoload.php';

$client = new MongoDB\Client("mongodb://localhost:27017");

$sourceCollection = $client->users->trains;

$trainCollection = $client->users->grouped_trains;
$stationCollection = $client->users->grouped_stations;

$cursor = $sourceCollection->aggregate([
    [
        '$group' => [
            '_id' => '$Train No',
            'TrainName' => ['$first' => '$Train Name']
        ]
    ],
    ['$sort' => ['_id' => 1]]
]);

$trainData = [];
foreach ($cursor as $doc) {
    $trainData[] = [
        'Train No' => $doc->_id,
        'Train Name' => $doc->TrainName
    ];
}

$cursor1 = $sourceCollection->aggregate([
    [
        '$group' => [
            '_id' => '$Station Code',
            'StationName' => ['$first' => '$Station Name']
        ]
    ],
    ['$sort' => ['_id' => 1]]
]);

$stationData = [];
foreach ($cursor1 as $doc) {
    $stationData[] = [
        'Station Code' => $doc->_id,
        'Station Name' => $doc->StationName
    ];
}

$trainCollection->drop();
if (!empty($trainData)) {
    $trainCollection->insertMany($trainData);
}


$stationCollection->drop();
if (!empty($stationData)) {
    $stationCollection->insertMany($stationData);
}

echo "<div style='display: flex; gap: 30px;'>";

echo "<div>";
echo "<h3>Train List</h3>";
echo "<table border='1' cellpadding='5'><tr><th>Train No</th><th>Train Name</th></tr>";
foreach ($trainCollection->find([], ['sort' => ['Train No' => 1]]) as $doc) {
    echo "<tr><td>{$doc['Train No']}</td><td>{$doc['Train Name']}</td></tr>";
}
echo "</table></div>";

echo "<div>";
echo "<h3>Station List</h3>";
echo "<table border='1' cellpadding='5'><tr><th>Station Code</th><th>Station Name</th></tr>";
foreach ($stationCollection->find([], ['sort' => ['Station Code' => 1]]) as $doc) {
    echo "<tr><td>{$doc['Station Code']}</td><td>{$doc['Station Name']}</td></tr>";
}
echo "</table></div>";

echo "</div>";
?>
