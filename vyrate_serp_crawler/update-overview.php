<?php
include('./db.php');
$data = json_decode(file_get_contents('php://input'), true);
$id = isset($data['id']) && is_numeric($data['id']) ? intval($data['id']) : null;
$overview = isset($data['overview']) ? $data['overview'] : "";

if ($id === null) {
    $res = ['status' => false, 'message' => 'Invalid ID provided', 'data' => []];
    echo json_encode($_POST);
    die();
}

$sql = "UPDATE tbl_tools SET overview = ? WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $overview, $id); // Note: "si" indicates a string and integer binding

if ($stmt->execute()) {
    $response = ['id' => $id, 'overview' => $overview];
    $res = ['status' => true, 'message' => 'Successfully stored', 'data' => $response];
} else {
    $res = ['status' => false, 'message' => $stmt->error, 'data' => []];
}

$stmt->close();
$conn->close();

echo json_encode($res);
die();

?>