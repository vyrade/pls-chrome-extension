<?php
include('./db.php');
$id = (isset($_POST['id'])) ? $_POST['id'] : "";
$links = (isset($_POST['links'])) ? $_POST['links'] : "";

/* $sql = "UPDATE tbl_tools (contact_us_link, about_us_link, pricing_link)
        VALUES (?, ?, ?) WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $id, $url, $linkedin_url, $linkedin_person_url, $linkedin_person_about, $position, $company, $ActionsId, $page_no);
if ($stmt->execute()) {
    $res = ['status' => true, 'message' => 'successfully Stored', 'data' => []];
} else {
    $res = ['status' => false, 'message' => $stmt->error, 'data' => []];
}
$stmt->close();
$conn->close(); */

echo json_encode($links);
die();
?>