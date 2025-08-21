<?php
$conn = mysqli_connect("localhost", "root", "", "training");
header('Content-Type: application/json');

$input = json_decode(file_get_contents("php://input"), true);
if (!$input) $input = $_POST;

if (isset($_GET['fetch']) && $_GET['fetch'] === 'states') {
    $res = mysqli_query($conn, "SELECT * FROM states");
    echo json_encode(mysqli_fetch_all($res, MYSQLI_ASSOC));
    exit;
}

// Fetch cities by state
if (isset($input['state_id']) && !isset($input['type'])) {
    $stmt = $conn->prepare("SELECT * FROM cities WHERE state_id = ?");
    $stmt->bind_param("i", $input['state_id']);
    $stmt->execute();
    $res = $stmt->get_result();
    echo json_encode($res->fetch_all(MYSQLI_ASSOC));
    exit;
}

// Fetch areas by city
if (isset($input['city_id']) && !isset($input['type'])) {
    $stmt = $conn->prepare("SELECT * FROM areas WHERE city_id = ?");
    $stmt->bind_param("i", $input['city_id']);
    $stmt->execute();
    $res = $stmt->get_result();
    echo json_encode($res->fetch_all(MYSQLI_ASSOC));
    exit;
}

// Add state
if ($input['type'] === 'state') {
    $stmt = $conn->prepare("INSERT INTO states (state, capital, CMname) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $input['state'], $input['capital'], $input['cm']);
    $stmt->execute();
    echo json_encode(["success" => true]);
    exit;
}

// Add city
if ($input['type'] === 'city') {
    $stmt = $conn->prepare("INSERT INTO cities (state_id, city, pincode, mla) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isis", $input['state_id'], $input['city'], $input['pincode'], $input['mla']);
    $stmt->execute();
    echo json_encode(["success" => true]);
    exit;
}

// Add area
if ($input['type'] === 'area') {
    $stmt = $conn->prepare("INSERT INTO areas (state_id, city_id, area, corporator, population) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iissi", $input['state_id'], $input['city_id'], $input['area'], $input['corporator'], $input['population']);
    $stmt->execute();
    echo json_encode(["success" => true]);
    exit;
}

// DELETE
if (isset($input['delete']) && isset($input['id'])) {
    $map = ['state' => 'states', 'city' => 'cities', 'area' => 'areas'];
    $table = $map[$input['delete']];
    $stmt = $conn->prepare("DELETE FROM $table WHERE id = ?");
    $stmt->bind_param("i", $input['id']);
    $stmt->execute();
    echo json_encode(["success" => true]);
    exit;
}
?>
