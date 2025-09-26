<?php
include('./db.php');

// Prepare and execute the SQL statement
$sql = "SELECT * FROM wp_tools WHERE cgpt_execute = 0 ORDER BY id DESC LIMIT 1";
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