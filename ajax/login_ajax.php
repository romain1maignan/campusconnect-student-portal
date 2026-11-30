<?php
// ajax/login_ajax.php
require_once '../config/database.php';

$email = $conn->real_escape_string($_POST['email']);
$password = md5($_POST['password']);

$result = $conn->query("SELECT * FROM users WHERE email = '$email' AND password = '$password'");

if($result->num_rows == 1) {
    $user = $result->fetch_assoc();
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    echo 'success';
} else {
    echo 'error';
}
?>