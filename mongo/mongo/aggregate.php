<?php
require 'vendor/autoload.php';

$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->users->trains;


echo '<h2>Aggregate</h2>';
$cursor = $collection->aggregate([
    ['$group' => ['_id' => '$name', 'count' => ['$sum' => 1]]],
    ['$sort' => ['count' => -1]],
    ['$limit' => 5]
]);

foreach ($cursor as $doc) {
    echo "Name: {$doc->_id}, Count: {$doc->count}<br>";
}

echo '<h2>Count total users per train name</h2>';
$cursor = $collection->aggregate([
    ['$group' => ['_id' => '$Train Name', 'total' => ['$sum' => 1]]],
    ['$sort' => ['total' => -1]],
    ['$limit' => 5]
]);

foreach ($cursor as $doc) {
    echo "Department: {$doc->_id}, Total: {$doc->total}<br>";
}

// echo '<h2>Count trains</h2>';
// $cursor = $collection->aggregate([
//     ['$group' => ['_id' => '$Train No', 'count' => ['$sum' => 1]]],
//     ['$limit' => 5]
// ]);

// foreach ($cursor as $doc) {
//     echo "Gender: {$doc->_id}, Count: {$doc->count}<br>";
// }


echo '<h2>Group trains by station names</h2>';
$cursor = $collection->aggregate([
    ['$group' => ['_id' => '$Station Name', 'count' => ['$sum' => 1]]],
    ['$sort' => ['count' => -1]],
    ['$limit' => 5]
]);

foreach ($cursor as $doc) {
    echo "station name: {$doc->_id}, Count: {$doc->count}<br>";
}

echo '<h2>Search users by name (case-insensitive)</h2>';
$searchTerm = 'john';

$cursor = $collection->aggregate([
    ['$match' => ['name' => ['$regex' => $searchTerm, '$options' => 'i']]],
    ['$count' => 'total']
]);

foreach ($cursor as $doc) {
    echo "Total found: {$doc->total}<br>";
}



echo '<h2>Group by college and department</h2>';
$cursor = $collection->aggregate([
    [
        '$group' => [
            '_id' => [
                'college' => '$college',
                'department' => '$department'
            ],
            'total' => ['$sum' => 1]
        ]
    ],
    ['$sort' => ['total' => -1]]
]);

foreach ($cursor as $doc) {
    echo "College: {$doc->_id->college}, Dept: {$doc->_id->department}, Total: {$doc->total}<br>";
}

