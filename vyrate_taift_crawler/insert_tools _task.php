<?php
include('./db.php');

$data    = json_decode(file_get_contents('php://input'), true);
$tool_id = isset($data['tool_id']) ? $data['tool_id'] : "";
$task_id = isset($data['task_id']) ? $data['task_id'] : "";
$response = ['success' => false, 'message' => 'No action taken','data'    => []];
$checkSql = "SELECT COUNT(*) AS cnt FROM tool_task WHERE tool_id = ? AND task_id = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param("ss", $tool_id, $task_id);
$checkStmt->execute();
$checkStmt->bind_result($cnt);
$checkStmt->fetch();
$checkStmt->close();

if ($cnt > 0) {
    $response['message'] = 'This tool–task association already exists.';
} else {
    $insertSql = "INSERT INTO tool_task (tool_id, task_id) VALUES (?, ?)";
    $insertStmt = $conn->prepare($insertSql);
    $insertStmt->bind_param("ss", $tool_id, $task_id);
    if ($insertStmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Saved successfully.';
    } else {
        $response['message'] = 'Save failed: ' . $insertStmt->error;
    }
    $insertStmt->close();
}
$conn->close();
header('Content-Type: application/json');
echo json_encode($response);
die();
