<?php
include('./db.php');
$id = (isset($_POST['id'])) ? $_POST['id'] : null;
$message = (isset($_POST['message'])) ? $_POST['message'] : null;
$status = (isset($_POST['status'])) ? $_POST['status'] : null;
$response = (isset($_POST['response'])) ? $_POST['response'] : null;


$sql = "UPDATE techex_company SET meeting_msg = ? , is_meeting_sch = ?, meeting_response = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $message, $status, $response, $id);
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