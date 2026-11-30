<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit();
}

$user_id = $_SESSION['user_id'];
$count_only = isset($_GET['count']);

if ($count_only) {
    $result = $conn->query("SELECT COUNT(*) as unread FROM social_notifications WHERE user_id = $user_id AND is_read = 0");
    echo json_encode(['unread_count' => $result->fetch_assoc()['unread']]);
    exit();
}

// Mark notifications as read
$conn->query("UPDATE social_notifications SET is_read = 1 WHERE user_id = $user_id");

$notifications = $conn->query("
    SELECT n.*, u.full_name as from_user_name
    FROM social_notifications n
    LEFT JOIN users u ON n.from_user_id = u.user_id
    WHERE n.user_id = $user_id
    ORDER BY n.created_at DESC
    LIMIT 20
");

$result = [];
while($n = $notifications->fetch_assoc()) {
    $result[] = [
        'message' => $n['message'] . ' - ' . date('M d, g:i A', strtotime($n['created_at']))
    ];
}

echo json_encode($result);
?>