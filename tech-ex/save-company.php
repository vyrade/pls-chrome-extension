<?php
include('./db.php');
$name = (isset($_POST['name'])) ? $_POST['name'] : "";
$url = (isset($_POST['url'])) ? $_POST['url'] : "";
$linkedin_url = (isset($_POST['linkedin_url'])) ? $_POST['linkedin_url'] : "";
$linkedin_person_url = (isset($_POST['linkedin_person_url'])) ? $_POST['linkedin_person_url'] : "";
$linkedin_person_about = (isset($_POST['linkedin_person_about'])) ? $_POST['linkedin_person_about'] : "";
$position = (isset($_POST['position'])) ? $_POST['position'] : "";
$company = (isset($_POST['company'])) ? $_POST['company'] : "";
$ActionsId = (isset($_POST['ActionsId'])) ? $_POST['ActionsId'] : "";
$page_no = (isset($_POST['page_no'])) ? $_POST['page_no'] : "";



$sql = "INSERT INTO techex_company (name, url, linkedin_url, linkedin_person_url, linkedin_person_about, position, company, ActionsId, page_no)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssi", $name, $url, $linkedin_url, $linkedin_person_url, $linkedin_person_about, $position, $company, $ActionsId, $page_no);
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