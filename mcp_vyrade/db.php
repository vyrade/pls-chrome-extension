<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_my_test";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>