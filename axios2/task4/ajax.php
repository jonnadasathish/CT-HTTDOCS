<?php
$conn = mysqli_connect("localhost", "root", "", "training");
header('Content-Type: application/json');

if (isset($_GET['fetch']) && $_GET['fetch'] === 'states') {
    $result = mysqli_query($conn, "SELECT * FROM states");
    echo json_encode(mysqli_fetch_all($result, MYSQLI_ASSOC));
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);
if (!$input) $input = $_POST;

// Cities by state_id
if (isset($input['state_id'])) {
    $stmt = $conn->prepare("SELECT * FROM cities WHERE state_id = ?");
    $stmt->bind_param("i", $input['state_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));
    exit;
}

// Areas by city_id
if (isset($input['city_id'])) {
    $stmt = $conn->prepare("SELECT * FROM areas WHERE city_id = ?");
    $stmt->bind_param("i", $input['city_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));
    exit;
}
?>
