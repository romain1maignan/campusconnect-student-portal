<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    exit();
}

$post_id = (int)$_GET['post_id'];

$comments = $conn->query("
    SELECT c.*, u.full_name, u.profile_pic
    FROM social_comments c
    JOIN users u ON c.user_id = u.user_id
    WHERE c.post_id = $post_id
    ORDER BY c.created_at ASC
");

if($comments->num_rows == 0) {
    echo '<div style="text-align: center; padding: 20px; color: #666;">No comments yet. Be the first to comment!</div>';
}

while($comment = $comments->fetch_assoc()):
?>
    <div class="comment">
        <div class="comment-avatar">
            <?php echo strtoupper(substr($comment['full_name'], 0, 1)); ?>
        </div>
        <div class="comment-content">
            <div class="comment-user"><?php echo htmlspecialchars($comment['full_name']); ?></div>
            <div class="comment-text"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></div>
            <div style="font-size: 11px; color: #999; margin-top: 4px;">
                <?php echo date('M d, g:i A', strtotime($comment['created_at'])); ?>
            </div>
        </div>
    </div>
<?php endwhile; ?>