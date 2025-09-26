<?php
include('./db.php');

// Decode the incoming JSON payload
$data = json_decode(file_get_contents('php://input'), true);

// Validate incoming data
$page_no = isset($data['page_no']) ? $data['page_no'] : null;
$final_data = isset($data['final_data']) ? $data['final_data'] : null;

// Check for required fields
if ($final_data === null || $page_no === null) {
    $res = ['status' => "ERROR", "message" => "Invalid input data"];
    echo json_encode($res);
    die();
}

// SQL query for insertion
$sql = "INSERT INTO tbl_g2_provider (name, link, review_count, rating, overview, allCategory, is_free_final, is_paid_final, page_no)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$success_Row = 0;
$error_rows = 0;

// Prepare the SQL statement once
$stmt = $conn->prepare($sql);

// Check if statement preparation was successful
if (!$stmt) {
    $res = ['status' => "ERROR", "message" => "Failed to prepare SQL statement", 'error' => $conn->error];
    echo json_encode($res);
    die();
}

// Loop through each item in `final_data` and insert into the database
foreach ($final_data as $fd) {
    $name = isset($fd['name']) ? $fd['name'] : null;
    $link = isset($fd['link']) ? $fd['link'] : null;
    $review_count = isset($fd['review_count']) ? $fd['review_count'] : null;
    $rating = isset($fd['rating']) ? $fd['rating'] : null;
    $overview = isset($fd['overview']) ? $fd['overview'] : null;
    $allCategory = isset($fd['allCategory']) ? json_encode($fd['allCategory']) : null;
    $is_free_final = isset($fd['is_free_final']) && $fd['is_free_final'] == true ? '1' : '0';
    $is_paid_final = isset($fd['is_paid_final']) && $fd['is_paid_final'] == true ? '1' : '0';

    // Bind parameters
    $stmt->bind_param("sssssssss", $name, $link, $review_count, $rating, $overview, $allCategory, $is_free_final, $is_paid_final, $page_no);

    // Execute the query and track success or failure
    if ($stmt->execute()) {
        $success_Row++;
    } else {
        $error_rows++;
    }
}

// Close the prepared statement and database connection
$stmt->close();
$conn->close();

// Respond with the result
$res = [
    'status' => "SUCCESS",
    "message" => "Data insertion completed",
    "data" => [
        'success' => $success_Row,
        'error' => $error_rows
    ]
];
echo json_encode($res);
die();
?>
