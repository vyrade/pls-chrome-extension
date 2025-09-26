<?php
include('./db.php');
$sql = "SELECT * FROM product_hunt_user where profile_crawled = 0";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

$final_data = [];
while ($row = $result->fetch_assoc()) {
    $final_data[] = $row;
}
echo json_encode($final_data);
?>