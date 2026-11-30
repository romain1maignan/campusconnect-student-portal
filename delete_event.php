<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$event_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$event = $conn->query("SELECT * FROM events WHERE event_id = $event_id")->fetch_assoc();

if(!$event) {
    header("Location: events.php");
    exit();
}

if($_SESSION['role'] != 'admin' && $_SESSION['full_name'] != $event['organizer']) {
    header("Location: events.php");
    exit();
}

$conn->query("DELETE FROM event_registrations WHERE event_id = $event_id");
$conn->query("DELETE FROM events WHERE event_id = $event_id");

header("Location: events.php?deleted=1");
exit();
?>