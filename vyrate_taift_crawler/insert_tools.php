<?php
include('./db.php');
$data = json_decode(file_get_contents('php://input'), true);
$tools = isset($data['tools']) ? $data['tools'] : [];
$insert_Tool_Row = 0;
$insert_Task_Row = 0;
$error_Row = 0;

foreach ($tools as $tool) {
    $toolId = null;

    // Step 1: Check if tool exists by tool_link
    $checkToolSql = "SELECT taift_id FROM tool_tiaft WHERE tool_link = ?";
    $checkStmt = $conn->prepare($checkToolSql);
    $checkStmt->bind_param("s", $tool['tool_link']);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        $checkStmt->bind_result($toolId);
        $checkStmt->fetch();
    } else {
        // Tool not found, insert new tool
        $insertToolSql = "INSERT INTO tool_tiaft (taift_id, tool_name, tool_website, tool_link) VALUES (?, ?, ?, ?)";
        $insertStmt = $conn->prepare($insertToolSql);
        $insertStmt->bind_param("ssss", $tool['id'], $tool['name'], $tool['webiste'], $tool['tool_link']);
        if ($insertStmt->execute()) {
            $toolId = $tool['id'];
            $insert_Tool_Row++;
        } else {
            $error_Row++;
            continue;
        }
        $insertStmt->close();
    }
    $checkStmt->close();

    // Step 2: Check if task already exists for this tool
    $checkTaskSql = "SELECT id FROM tool_task WHERE tool_id = ? AND task_id = ?";
    $checkTaskStmt = $conn->prepare($checkTaskSql);
    $checkTaskStmt->bind_param("ss", $toolId, $tool['task_id']);
    $checkTaskStmt->execute();
    $checkTaskStmt->store_result();

    if ($checkTaskStmt->num_rows == 0) {
        // Task not found, insert into tool_task
        $insertTaskSql = "INSERT INTO tool_task (tool_id, task_id) VALUES (?, ?)";
        $insertTaskStmt = $conn->prepare($insertTaskSql);
        $insertTaskStmt->bind_param("ss", $toolId, $tool['task_id']);
        if ($insertTaskStmt->execute()) {
            $insert_Task_Row++;
        } else {
            $error_Row++;
        }
        $insertTaskStmt->close();
    }
    $checkTaskStmt->close();
}

$conn->close();

$resp = array(
    'success' => true,
    'message' => 'Saved Successfully',
    'data' => array(
        'tool_inserted' => $insert_Tool_Row,
        'task_inserted' => $insert_Task_Row,
        'error' => $error_Row
    )
);
echo json_encode($resp);
die();
?>
