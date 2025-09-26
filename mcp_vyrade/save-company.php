<?php
include('./db.php');
$name = (isset($_POST['name'])) ? $_POST['name'] : "";
$image = (isset($_POST['image'])) ? $_POST['image'] : "";
$short_overview = (isset($_POST['short_overview'])) ? $_POST['short_overview'] : "";
$creator = (isset($_POST['creator'])) ? $_POST['creator'] : "";
$href = (isset($_POST['href'])) ? $_POST['href'] : "";



$sql = "INSERT INTO mcp_vyrade (icon, name, url, short_overview, creator, )
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $image, $name, $href, $short_overview, $creator);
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