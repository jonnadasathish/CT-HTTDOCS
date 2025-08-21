<?php
require 'vendor/autoload.php';

$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->testdb->users;


echo '<h2>Aggregate</h2>';
$cursor = $collection->aggregate([
    ['$group' => ['_id' => '$name', 'count' => ['$sum' => 1]]],
    ['$sort' => ['count' => -1]],
    ['$limit' => 5]
]);

foreach ($cursor as $doc) {
    echo "Name: {$doc->_id}, Count: {$doc->count}<br>";
}

echo '<h2>Count total users per department</h2>';
$cursor = $collection->aggregate([
    ['$group' => ['_id' => '$department', 'total' => ['$sum' => 1]]],
    ['$sort' => ['total' => -1]],
]);

foreach ($cursor as $doc) {
    echo "Department: {$doc->_id}, Total: {$doc->total}<br>";
}


echo '<h2>Count users per gender</h2>';
$cursor = $collection->aggregate([
    ['$group' => ['_id' => '$gender', 'count' => ['$sum' => 1]]],
]);

foreach ($cursor as $doc) {
    echo "Gender: {$doc->_id}, Count: {$doc->count}<br>";
}


echo '<h2>Group users by college</h2>';
$cursor = $collection->aggregate([
    ['$group' => ['_id' => '$college', 'count' => ['$sum' => 1]]],
    ['$sort' => ['count' => -1]],
]);

foreach ($cursor as $doc) {
    echo "College: {$doc->_id}, Count: {$doc->count}<br>";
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

