<?php
include('./db.php');

$data    = json_decode(file_get_contents('php://input'), true);

$response = ['success' => false, 'message' => 'No action taken','data'    => []];
$stmt = $conn->prepare("SELECT id FROM orchestration WHERE link = ?");
$stmt->bind_param("s", $data["url"]);
$stmt->execute();
$result = $stmt->get_result();
$tool_row = $result->fetch_assoc();
$stmt->close();

$id = $data['id'];

if (!$tool_row) {
	$response['message'] = 'NO Tool Found For URL';
	echo json_encode($response);
	die();
}

$error_tools = 0;
$success_tools = 0;
$error_msg = [];
$instance_id = $tool_row["id"];

if(count($data["data"]) == 0){
	$stmt = $conn->prepare("
			UPDATE orchestration SET insert_connectables = ? WHERE id = ?
	"); 
	$status = '2';
	$stmt->bind_param("si", $status, $id);
	$stmt->execute();
	$stmt->close();
	$response['message'] = 'No Conntable Data Found';
	echo json_encode($response);
	die();
}


foreach ($data["data"] as $item) {
	$tool_name  = $item["title"] ?? null;
	$tool_link  = $item["link"] ?? null;
  $tool_image = $item["image"] ?? null;
	$stmt = $conn->prepare("SELECT id FROM orchestration WHERE title = ?");
	$stmt->bind_param("s", $tool_name);
	$stmt->execute();
	$result = $stmt->get_result();
	$connectable_row = $result->fetch_assoc();
	$stmt->close();
	if (!$connectable_row) {
			$error_tools ++;
			$error_msg[] = $tool_name;
	}else{
		$connectable_instance_id = $connectable_row["id"];
		$stmt = $conn->prepare("
				INSERT INTO orchestration_connectables
				(instance_id, connectable_instance_id, connectable_links)
				VALUES (?, ?, ?)
		"); 
		$stmt->bind_param("iis", $id, $connectable_instance_id, $tool_link);
		$stmt->execute();
		$stmt->close();
		$success_tools ++;
	}
}


$stmt = $conn->prepare("
			UPDATE orchestration SET insert_connectables = ? WHERE id = ?
	"); 
$status_2 = '1';
$stmt->bind_param("ss", $status_2, $id);
$stmt->execute();
$stmt->close();
	
$ppayload = [
    'success_row' => $success_tools,
    'error_row'   => $error_tools,
		'error_msg' => $error_msg
];


$response = ['success' => true, 'message' => 'Proccessed', 'data' => $ppayload ];
header('Content-Type: application/json');
echo json_encode($response);
die();
