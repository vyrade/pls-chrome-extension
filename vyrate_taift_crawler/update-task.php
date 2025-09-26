<?php
include('./db.php');
$data = json_decode(file_get_contents('php://input'), true);

// Extracting and validating data
$id = isset($data['id']) ? $data['id'] : null;

if ($id === null) {
    $res = ['status' => false, 'message' => 'Invalid input', 'data' => []];
    echo json_encode($res);
    die();
}

// Correct SQL syntax for UPDATE
$sql = "UPDATE tasks SET is_tools_extract = 1 WHERE id = ?";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    $res = ['status' => false, 'message' => 'Failed to prepare the statement', 'data' => []];
    echo json_encode($res);
    die();
}

// Bind parameters
$stmt->bind_param("s", $id);

// Execute the statement
if ($stmt->execute()) {
    $res = ['status' => true, 'message' => 'Successfully updated', 'data' => []];
} else {
    $res = ['status' => false, 'message' => $stmt->error, 'data' => []];
}

// Close the statement and connection
$stmt->close();
$conn->close();

// Return the response
echo json_encode($res);
die();
?>
