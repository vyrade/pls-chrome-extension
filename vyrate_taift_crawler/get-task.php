<?php
include('./db.php');

// Prepare and execute the SQL statement
$sql = "SELECT * FROM tasks WHERE is_tools_extract = 0 ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->execute();

// Fetch the result
$result = $stmt->get_result()->fetch_assoc();

// Check if a result is found
if ($result) {
    echo json_encode($result);
} else {
    echo json_encode(['message' => 'No results found']);
}
?>