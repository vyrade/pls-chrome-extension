<?php
include('./db.php');
$data = json_decode(file_get_contents('php://input'), true);
$id = (isset($data['id'])) ? $data['id'] : null;
$about = (isset($data['about'])) ? $data['about'] : null;
$badge_count = (isset($data['badge_count'])) ? $data['badge_count'] : null;
$badge_unique_count = (isset($data['badge_unique_count'])) ? $data['badge_unique_count'] : null;
$product_counts = (isset($data['product_counts'])) ? $data['product_counts'] : null;
$vote_counts = (isset($data['vote_counts'])) ? $data['vote_counts'] : null;
$links = (isset($data['links'])) ? $data['links'] : null;
$profile_crawled = '1';


$sql = "UPDATE product_hunt_user SET about = ? , badge_count = ?, badge_unique_count = ?, product_counts = ?, vote_counts = ?, links = ? , profile_crawled = ?  WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssss", $about, $badge_count, $badge_unique_count, $product_counts, $vote_counts, $links,$profile_crawled, $id);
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