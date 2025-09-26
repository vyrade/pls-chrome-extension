<?php
include('./db.php');
$sql = "SELECT * FROM techex_company where is_meeting_sch != 1";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

$final_data = [];
while ($row = $result->fetch_assoc()) {
    $final_data[] = $row;
}
echo json_encode($final_data);
?>