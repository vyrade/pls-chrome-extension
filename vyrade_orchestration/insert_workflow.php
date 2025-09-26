<?php
include('./db.php');

$data    = json_decode(file_get_contents('php://input'), true);



$response = ['success' => false, 'message' => 'No action taken','data'    => []];
$id = $data['id'];

$success_row = 0;
$duplicate_row = 0;
$error_rows = [];

if(count($data["data"]) == 0){
	$stmt = $conn->prepare("
			UPDATE orchestration SET insert_workflow = ? WHERE id = ?
	"); 
	$status = '2';
	$stmt->bind_param("si", $status, $id);
	$stmt->execute();
	$stmt->close();
	$response['message'] = 'No Workflow Found';
	echo json_encode($response);
	die();
}

$stmt = $conn->prepare("SELECT id FROM orchestration WHERE id = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();
$connectable_row = $result->fetch_assoc();
$stmt->close();
if (!$connectable_row) {
	$response['message'] = 'INvliad ID FOR ORCHESTION';
	echo json_encode($response);
	die();
}

foreach ($data["data"] as $item) {
	$n8nId  = $item["n8nId"] ?? null;
	$link  = $item["link"] ?? null;
	$title  = $item["title"] ?? null;
	
	
	$stmt = $conn->prepare("SELECT id FROM orchestration_workflows WHERE n8n_id = ?");
	$stmt->bind_param("s", $n8nId);
	$stmt->execute();
	$checkResult = $stmt->get_result();
	$exists = $checkResult->num_rows > 0;
	$stmt->close();
	
	if ($exists) {
			$duplicate_row++;
	}else{
		$stmt = $conn->prepare("
					INSERT INTO orchestration_workflows
					(n8n_id, link, title)
					VALUES (?, ?, ?)
			");  
		$stmt->bind_param("sss", $n8nId, $link, $title);
		$stmt->execute();
		$stmt->close();
		$success_row++;
	}
}

$stmt = $conn->prepare("
			UPDATE orchestration SET insert_workflow = ? WHERE id = ?
	"); 
$status_2 = '1';
$stmt->bind_param("ss", $status_2, $id);
$stmt->execute();
$stmt->close();
	
$ppayload = [
    'success_row' => $success_row,
		'duplicate_row' => $duplicate_row,
    'error_row'   => $error_rows,
];


$response = ['success' => true, 'message' => 'Proccessed', 'data' => $ppayload ];
header('Content-Type: application/json');
echo json_encode($response);
die();
