<?php
// ajax/check_studentid.php
require_once '../config/database.php';

$student_id = $conn->real_escape_string($_GET['student_id']);
$result = $conn->query("SELECT user_id FROM users WHERE student_id = '$student_id'");

echo ($result->num_rows > 0) ? 'exists' : 'available';
?>