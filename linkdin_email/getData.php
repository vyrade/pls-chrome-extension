<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_blackhat_new";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare the query
$sql = "SELECT * FROM attandees WHERE linkedin_crawler = 0 and Linkdin is not null LIMIT 1";
$stmt = $conn->prepare($sql);

// Execute the query
$stmt->execute();

// Get the result
$result = $stmt->get_result();

// Fetch the row as an associative array
$row = $result->fetch_assoc();

// Output the result as JSON
echo json_encode(
[
	'status' => true,
	'message' => 'Found',
	'data' => $row
]
);

// Close the connection
$stmt->close();
$conn->close();
?>
