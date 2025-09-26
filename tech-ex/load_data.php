<?php
include('./db.php');
$content = file_get_contents('./merged_json_final.json');
$jsonData = json_decode($content,true);


$stmt = $conn->prepare("INSERT INTO techex_company (name, url, linkedin_url, linkedin_person_url, position, company, ActionsId, page_no) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssssi", $name, $url, $linkedin_url, $linkedin_person_url, $position, $company, $ActionsId, $page_no);

// echo "<pre/>".print_r($jsonData,1);


foreach ($jsonData as $profile) {
    $name = trim($profile['name']);
    $url = (isset($profile['url'])) ? $profile['url'] : null; 
    $linkedin_url = (isset($profile['linkedin_url'])) ? $profile['linkedin_url'] : null;
    $linkedin_person_url = (isset($profile['linkedin_person_url'])) ? $profile['linkedin_person_url'] : null;
    $position = (isset($profile['position'])) ? $profile['position'] : null;
    $company = (isset($profile['company'])) ? $profile['company'] : null;
    $ActionsId = (isset($profile['ActionsId'])) ? $profile['ActionsId'] : null; 
    $page_no = (int)$profile['page_no'];
    $stmt->execute();
}

if ($stmt->error) {
    echo "Error: " . $stmt->error;
} else {
    echo "Data inserted successfully.";
}

$stmt->close();
$conn->close();
?>