<?php
include('./db.php');
$data = json_decode(file_get_contents('php://input'), true);
$id = (isset($data['id'])) ? $data['id'] : null;
$about_me = (isset($data['about_me'])) ? $data['about_me'] : null;
$business_type = (isset($data['business_type'])) ? $data['business_type'] : null;
$industry_type = (isset($data['industry_type'])) ? $data['industry_type'] : null;
$region_of_operation = (isset($data['region_of_operation'])) ? $data['region_of_operation'] : null;
$next_target_region = (isset($data['next_target_region'])) ? $data['next_target_region'] : null;
$job_function = (isset($data['job_function'])) ? $data['job_function'] : null;
$service_looking_for = (isset($data['service_looking_for'])) ? $data['service_looking_for'] : null;
$service_duration = (isset($data['service_duration'])) ? $data['service_duration'] : null;
$secondary_goal_of_visiting = (isset($data['secondary_goal_of_visiting'])) ? $data['secondary_goal_of_visiting'] : null;
$primary_goal_of_visiting = (isset($data['primary_goal_of_visiting'])) ? $data['primary_goal_of_visiting'] : null;
$company_size = (isset($data['company_size'])) ? $data['company_size'] : null;
$role = (isset($data['role'])) ? $data['role'] : null;
$first_time_attandant = (isset($data['first_time_attandant'])) ? $data['first_time_attandant'] : null;
$social_links = (isset($data['social_links'])) ? $data['social_links'] : null;
$website_url = (isset($data['website_url'])) ? $data['website_url'] : null;
$service_offered = (isset($data['service_offered'])) ? $data['service_offered'] : null;
$profile_crawl = "1";

$sql = "UPDATE ice_attandees SET 
biography = ? , 
business_type = ?, 
industry_type = ?, 
region_of_operation = ?, 
next_target_region = ?, 
job_function = ?, 
service_looking_for = ?, 
service_duration = ?, 
secondary_goal_of_visiting = ?, 
primary_goal_of_visiting = ?, 
company_size = ?, 
role = ?, 
first_time_attandant = ?, 
social_links = ?,
profile_crawl = ?,
webiste_url = ?,
service_offered = ?
WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssssssssssss", 
$about_me, 
$business_type, 
$industry_type,
$region_of_operation,
$next_target_region,
$job_function,
$service_looking_for,
$service_duration,
$secondary_goal_of_visiting,
$primary_goal_of_visiting,
$company_size,
$role,
$first_time_attandant,
$social_links, 
$profile_crawl,
$webiste_url,
$service_offered,
$id
);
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