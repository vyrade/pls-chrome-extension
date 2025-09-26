<?php
include('./db.php');
$data = json_decode(file_get_contents('php://input'), true);
$query = (isset($data['query'])) ? $data['query'] : "";
$tools = (isset($data['tools'])) ? $data['tools'] : "";
$insert_Row = 0;
$error_Row = 0;
$sql = "INSERT INTO tools (query, name, title, link) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
foreach($tools as $tool){
	$stmt->bind_param("ssss", $query, $tool['name'], $tool['title'], $tool['href']);
	if ($stmt->execute()) {
		$insert_Row++;
	}else{
		$error_Row++;
	}
}
$stmt->close();
$conn->close();

$resp = array(
'success' => true,
'message' => 'Saved Succesfully',
'data' => array(
	'success' => $insert_Row,
	'error' => $error_Row
)
);
echo json_encode($resp);
die();
?>