<?php
// ajax/check_email.php
require_once '../config/database.php';

$email = $conn->real_escape_string($_GET['email']);
$result = $conn->query("SELECT user_id FROM users WHERE email = '$email'");

echo ($result->num_rows > 0) ? 'exists' : 'available';
?>