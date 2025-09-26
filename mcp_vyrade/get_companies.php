<?php
include('./db.php');
try {
    $sql = "SELECT * FROM ice_attandees WHERE profile_crawl = 0 LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    header('Content-Type: application/json');
    echo json_encode($row);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'An error occurred: ' . $e->getMessage()
    ]);
}
?>