<?php
$data = json_decode(file_get_contents('php://input'), true);
$city = (isset($data['city'])) ? $data['city'] : null;
$email = (isset($data['email'])) ? $data['email'] : null;
$headline = (isset($data['headline'])) ? $data['headline'] : null;
$linkedin_url = (isset($data['linkedin_url'])) ? $data['linkedin_url'] : null;
$organization_name = (isset($data['organization_name'])) ? $data['organization_name'] : null;
$phone_numbers = (isset($data['phone_numbers'])) ? $data['phone_numbers'] : null;
$sanitized_phone = (isset($data['sanitized_phone'])) ? $data['sanitized_phone'] : null;
$present_raw_address = (isset($data['present_raw_address'])) ? $data['present_raw_address'] : null;
$time_zone = (isset($data['time_zone'])) ? $data['time_zone'] : null;
$title = (isset($data['title'])) ? $data['title'] : null;
$primary_id = (isset($data['primary_id'])) ? $data['primary_id'] : null;
$status = (isset($data['status'])) ? $data['status'] : '2';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_blackhat_new";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$sql = "UPDATE attandees SET email = ? , lnkd_city = ?, lnkd_headline = ?, lnkd_linkedin_url = ?, lnkd_organization_name = ?, lnkd_phone_numbers = ?, lnkd_sanitized_phone = ?, lnkd_present_raw_address = ?, lnkd_time_zone = ?, lnkd_title = ?, linkedin_crawler = ? WHERE id = ?";

$stmt = $conn->prepare($sql);

$phone_numbers = json_encode($phone_numbers);
$stmt->bind_param("ssssssssssss", $email, $city, $headline, $linkedin_url, $organization_name, $phone_numbers, $sanitized_phone, $present_raw_address, $time_zone , $title, $status , $primary_id);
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