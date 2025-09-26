<?php
include('./db.php');
$data = json_decode(file_get_contents('php://input'), true);
$id = (isset($data['id'])) ? $data['id'] : null;
$linkedin_url = (isset($data['linkedin_url'])) ? $data['linkedin_url'] : null;
$status = (isset($data['status'])) ? $data['status'] : null;


$sql = "UPDATE attandees SET Linkdin = ? , is_linkedin_exist = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $linkedin_url, $status, $id);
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