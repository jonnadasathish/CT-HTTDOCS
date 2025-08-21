
<?php

header('Content-Type: application/json');

require 'vendor/autoload.php'; 

$uri = "mongodb://localhost:27017";
$client = new MongoDB\Client($uri);


$db = $client->users;
$collection = $db->users1;

$input = json_decode(file_get_contents("php://input"), true);
$action = $input['action'] ?? $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'list'){
    $result = $collection->find();
    $doc=[];
    foreach($result as $res){
        $doc[]=$res;
    }

    echo json_encode(["users" => $doc]);
    exit;
}
if($action==='delete'){
    $id = $_GET['user_id'] ?? '';
    if ($id) {
    $result = $collection->deleteOne(['id' => (int)$id]);
    echo json_encode(["success" => $result]);
    exit;
    }
}
if ($action==='add') {
    $input = json_decode(file_get_contents("php://input"), true);

    if ($input['action'] === 'add') {
        $id       = (int)$input['id'];
        $name     = $input['name'];
        $email    = $input['email'];
        $password = $input['password'];
        $mobile   = $input['mobile'];
        $address  = $input['address'];

        $insertResult = $collection->insertOne([
            'id'       => $id,
            'name'     => $name,
            'email'    => $email,
            'password' => $password,
            'mobile'   => $mobile,
            'address'  => $address
        ]);

        echo json_encode([
            'success' => $insertResult->getInsertedCount() > 0
        ]);
        exit;
    }
}
if ($action === 'edit') {
   $input = json_decode(file_get_contents("php://input"), true);

    if ($input['action'] === 'edit') {
        $id       = (int)$input['id'];
        $name     = $input['name'];
        $email    = $input['email'];
        $password = $input['password'];
        $mobile   = $input['mobile'];
        $address  = $input['address'];
    }

    $updateResult = $collection->updateOne(
        ['id' => $id],
        ['$set' => [
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'mobile' => $mobile,
            'address' => $address
        ]]
    );

    echo json_encode(['success' => $updateResult->getMatchedCount() > 0]);
    exit;
}







?>

