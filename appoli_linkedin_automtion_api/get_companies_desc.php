<?php
include('./db.php');

$sql = "SELECT * FROM attandees WHERE lnkd_linkedin_url is null and is_linkedin_exist = 0  order by id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

$row = $result->fetch_assoc(); // Fetch only one row
echo json_encode($row);
?>