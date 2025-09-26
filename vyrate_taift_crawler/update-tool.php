<?php
include('./db.php');
$data = json_decode(file_get_contents('php://input'), true);

// Extracting and validating data
$id = isset($data['id']) ? $data['id'] : null;
$tool_image = isset($data['tool_image']) ? $data['tool_image'] : null;
$description = isset($data['description']) ? $data['description'] : null;
$launch_status = isset($data['launch_status']) ? $data['launch_status'] : null;
$platform = isset($data['platform']) ? $data['platform'] : null;
$faq = isset($data['faq']) ? $data['faq'] : null;
$launch_date = isset($data['launch_date']) ? $data['launch_date'] : null;
$pricing = isset($data['pricing']) ? $data['pricing'] : null;
$tiaft_crawl = 1;

if ($id === null) {
    $res = ['status' => false, 'message' => 'Invalid input', 'data' => []];
    echo json_encode($res);
    die();
}

// Correct SQL syntax for UPDATE
$sql = "UPDATE tool_tiaft SET tool_image = ? , description = ? ,launch_status = ?, platform = ?, faq = ?, launch_date = ?, pricing = ?,   tiaft_crawl = ? WHERE id = ?";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    $res = ['status' => false, 'message' => 'Failed to prepare the statement', 'data' => []];
    echo json_encode($res);
    die();
}

// Bind parameters
$stmt->bind_param("sssssssss", $tool_image, $description, $launch_status, $platform, $faq, $launch_date, $pricing, $tiaft_crawl, $id);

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
