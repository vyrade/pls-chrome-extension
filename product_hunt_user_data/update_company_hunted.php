<?php
include('./db.php');
$data = json_decode(file_get_contents('php://input'), true);
$id = (isset($data['id'])) ? $data['id'] : null;
$hunted = (isset($data['hunted'])) ? $data['hunted'] : null;
$hunted_crawled = '1';


$sql = "UPDATE product_hunt_user SET hunted = ? , hunted_crawled = ?  WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $hunted, $hunted_crawled, $id);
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