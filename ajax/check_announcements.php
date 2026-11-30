<?php
include'config/database.php';

header('Content-Type: application/json');

if (isset($_GET['lastCheck'])) {
    $lastCheck = date('Y-m-d H:i:s', $_GET['lastCheck']);
    
    $query = "SELECT COUNT(*) as new_count FROM announcements WHERE created_at > ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $lastCheck);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    echo json_encode(['hasNew' => $row['new_count'] > 0]);
    
    $stmt->close();
}

$conn->close();
?>