<?php
include('./db.php');
$data = json_decode(file_get_contents('php://input'), true);
$id = (isset($data['id'])) ? $data['id'] : null;
$message = (isset($data['message'])) ? $data['message'] : null;
$message_response = (isset($data['message_response'])) ? $data['message_response'] : null;
$send_message = (isset($data['send_message'])) ? $data['send_message'] : null;;

$sql = "UPDATE ice_attandees SET 
send_message = ? , 
message = ?,  
message_response = ?
WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss",
$send_message, 
$message, 
$message_response,
$id
);
if ($stmt->execute()) {
    $res = ['status' => true, 'message' => 'Update Successfully', 'data' => []];
} else {
    $res = ['status' => false, 'message' => $stmt->error, 'data' => []];
}
$stmt->close();
$conn->close();
echo json_encode($res);
die();
?>