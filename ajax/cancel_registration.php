<?php
// ajax/cancel_registration.php
require_once '../config/database.php';
session_start();

if(!isset($_SESSION['user_id'])) {
    echo 'not_logged_in';
    exit();
}

$event_id = (int)$_GET['event_id'];
$user_id = $_SESSION['user_id'];

$conn->query("DELETE FROM event_registrations WHERE event_id = $event_id AND user_id = $user_id");
if($conn->affected_rows > 0) {
    $conn->query("UPDATE events SET current_participants = current_participants - 1 WHERE event_id = $event_id");
    echo 'success';
} else {
    echo 'error';
}
?>