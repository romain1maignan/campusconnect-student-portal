<?php
// ajax/register_event.php
require_once '../config/database.php';
session_start();

if(!isset($_SESSION['user_id'])) {
    echo 'not_logged_in';
    exit();
}

$event_id = (int)$_GET['event_id'];
$user_id = $_SESSION['user_id'];

// Check if already registered
$check = $conn->query("SELECT registration_id FROM event_registrations WHERE event_id = $event_id AND user_id = $user_id");
if($check->num_rows > 0) {
    echo 'already_registered';
    exit();
}

// Check event capacity
$event = $conn->query("SELECT max_participants, current_participants FROM events WHERE event_id = $event_id")->fetch_assoc();
if($event['current_participants'] >= $event['max_participants']) {
    echo 'full';
    exit();
}

// Register user
$conn->query("INSERT INTO event_registrations (event_id, user_id) VALUES ($event_id, $user_id)");
if($conn->affected_rows > 0) {
    $conn->query("UPDATE events SET current_participants = current_participants + 1 WHERE event_id = $event_id");
    echo 'success';
} else {
    echo 'error';
}
?>