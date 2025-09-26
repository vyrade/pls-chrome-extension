<?php
include('./db.php');
$data = json_decode(file_get_contents('php://input'), true);
$query = (isset($data['query'])) ? $data['query'] : "";
$product_hunt_id = (isset($data['product_hunt_id'])) ? $data['product_hunt_id'] : "";
$name = (isset($data['name'])) ? $data['name'] : "";
$user_name = (isset($data['user_name'])) ? $data['user_name'] : "";
$headline = (isset($data['headline'])) ? $data['headline'] : "";
$profile_url = (isset($data['profile_url'])) ? $data['profile_url'] : "";
$user_type = (isset($data['user_type'])) ? $data['user_type'] : "";
$follower_count = (isset($data['follower_count'])) ? $data['follower_count'] : "";
$following_count = (isset($data['following_count'])) ? $data['following_count'] : "";
$page_no = (isset($data['page_no'])) ? $data['page_no'] : "";



$sql = "INSERT INTO product_hunt_user (query, product_hunt_id, name, user_name, headline, profile_url, user_type, follower_count, following_count, page_no)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssss", $query, $product_hunt_id, $name, $user_name, $headline, $profile_url, $user_type, $follower_count, $following_count ,$page_no);
if ($stmt->execute()) {
    $res = ['status' => true, 'message' => 'successfully Stored', 'data' => []];
} else {
    $res = ['status' => false, 'message' => $stmt->error, 'data' => []];
}
$stmt->close();
$conn->close();

echo json_encode($res);
die();
?>