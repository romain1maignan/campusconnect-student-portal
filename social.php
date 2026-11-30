<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * 10;

// Handle post submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_post'])) {
    $content = $conn->real_escape_string($_POST['content']);
    $post_type = $conn->real_escape_string($_POST['post_type']);
    
    // Handle image upload
    $image = '';
    if (isset($_FILES['post_image']) && $_FILES['post_image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['post_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = 'post_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            $upload_path = 'assets/images/posts/' . $new_filename;
            
            if (!file_exists('assets/images/posts/')) {
                mkdir('assets/images/posts/', 0777, true);
            }
            
            if (move_uploaded_file($_FILES['post_image']['tmp_name'], $upload_path)) {
                $image = $new_filename;
            }
        }
    }
    
    $stmt = $conn->prepare("INSERT INTO social_posts (user_id, content, image, post_type) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $content, $image, $post_type);
    
    if ($stmt->execute()) {
        $success = "Post shared successfully!";
    } else {
        $error = "Failed to share post.";
    }
    $stmt->close();
}

// Handle like/unlike (AJAX)
if (isset($_GET['like_post'])) {
    $post_id = (int)$_GET['like_post'];
    
    // Check if already liked
    $check = $conn->query("SELECT like_id FROM social_likes WHERE post_id = $post_id AND user_id = $user_id");
    
    if ($check->num_rows > 0) {
        // Unlike
        $conn->query("DELETE FROM social_likes WHERE post_id = $post_id AND user_id = $user_id");
        $conn->query("UPDATE social_posts SET likes_count = likes_count - 1 WHERE post_id = $post_id");
        echo 'unliked';
    } else {
        // Like
        $conn->query("INSERT INTO social_likes (post_id, user_id) VALUES ($post_id, $user_id)");
        $conn->query("UPDATE social_posts SET likes_count = likes_count + 1 WHERE post_id = $post_id");
        
        // Create notification
        $post_owner = $conn->query("SELECT user_id FROM social_posts WHERE post_id = $post_id")->fetch_assoc();
        if ($post_owner['user_id'] != $user_id) {
            $conn->query("INSERT INTO social_notifications (user_id, type, reference_id, from_user_id, message)
                         VALUES ({$post_owner['user_id']}, 'like', $post_id, $user_id, 'liked your post')");
        }
        echo 'liked';
    }
    exit();
}

// Handle comment submission (AJAX)
if (isset($_POST['submit_comment'])) {
    $post_id = (int)$_POST['post_id'];
    $content = $conn->real_escape_string($_POST['comment_content']);
    
    $stmt = $conn->prepare("INSERT INTO social_comments (post_id, user_id, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $post_id, $user_id, $content);
    
    if ($stmt->execute()) {
        $conn->query("UPDATE social_posts SET comments_count = comments_count + 1 WHERE post_id = $post_id");
        
        // Create notification
        $post_owner = $conn->query("SELECT user_id FROM social_posts WHERE post_id = $post_id")->fetch_assoc();
        if ($post_owner['user_id'] != $user_id) {
            $conn->query("INSERT INTO social_notifications (user_id, type, reference_id, from_user_id, message)
                         VALUES ({$post_owner['user_id']}, 'comment', $post_id, $user_id, 'commented on your post')");
        }
        echo 'success';
    } else {
        echo 'error';
    }
    exit();
}

// Fetch posts
$posts_query = "
    SELECT p.*, u.full_name, u.profile_pic, u.student_id,
           (SELECT COUNT(*) FROM social_likes WHERE post_id = p.post_id AND user_id = $user_id) as user_liked
    FROM social_posts p
    JOIN users u ON p.user_id = u.user_id
    WHERE p.status = 'active'
    ORDER BY p.created_at DESC
    LIMIT $offset, 10
";
$posts = $conn->query($posts_query);

// Get total posts for pagination
$total_posts = $conn->query("SELECT COUNT(*) as total FROM social_posts WHERE status = 'active'")->fetch_assoc()['total'];
$total_pages = ceil($total_posts / 10);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Connect - Social Platform</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: #f0f2f5;
        }
        
        .navbar {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            text-decoration: none;
        }
        
        .nav-links {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }
        
        .nav-links a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-links a:hover, .nav-links a.active {
            color: #667eea;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .notification-icon {
            position: relative;
            cursor: pointer;
            font-size: 20px;
        }
        
        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #f56565;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 50%;
        }
        
        .user-name {
            font-weight: 500;
        }
        
        .logout-btn {
            background: #f56565;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }
        
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .create-post-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .post-input {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #667eea;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
        }
        
        .post-input textarea {
            flex: 1;
            border: none;
            resize: none;
            padding: 10px;
            font-size: 16px;
            font-family: inherit;
            border-radius: 20px;
            background: #f0f2f5;
        }
        
        .post-input textarea:focus {
            outline: none;
            background: #e8eaed;
        }
        
        .post-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 10px;
            border-top: 1px solid #e0e0e0;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .post-type-select {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .post-type-btn {
            padding: 8px 15px;
            border: none;
            background: #f0f2f5;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .post-type-btn:hover {
            background: #e4e6e9;
        }
        
        .post-type-btn.selected {
            background: #667eea;
            color: white;
        }
        
        .image-upload-label {
            cursor: pointer;
            color: #667eea;
        }
        
        .submit-post-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 500;
        }
        
        .post-card {
            background: white;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .post-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
        }
        
        .post-user-info {
            flex: 1;
        }
        
        .post-user-name {
            font-weight: 600;
            color: #333;
        }
        
        .post-time {
            font-size: 12px;
            color: #666;
        }
        
        .post-type-badge {
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 12px;
            background: #f0f2f5;
            margin-left: 8px;
        }
        
        .post-content {
            padding: 0 15px 15px;
            font-size: 15px;
            line-height: 1.5;
            color: #333;
        }
        
        .post-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
        }
        
        .post-stats {
            display: flex;
            gap: 20px;
            padding: 10px 15px;
            border-top: 1px solid #e0e0e0;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
            color: #666;
        }
        
        .post-buttons {
            display: flex;
            padding: 5px 15px;
        }
        
        .post-btn {
            flex: 1;
            padding: 8px;
            border: none;
            background: none;
            cursor: pointer;
            border-radius: 5px;
            font-weight: 500;
            transition: background 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .post-btn:hover {
            background: #f0f2f5;
        }
        
        .post-btn.liked {
            color: #667eea;
        }
        
        .comments-section {
            padding: 15px;
            background: #f8f9fa;
            border-top: 1px solid #e0e0e0;
            display: none;
        }
        
        .comments-section.show {
            display: block;
        }
        
        .comment {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .comment-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #667eea;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }
        
        .comment-content {
            flex: 1;
            background: white;
            padding: 8px 12px;
            border-radius: 18px;
        }
        
        .comment-user {
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 4px;
        }
        
        .comment-text {
            font-size: 14px;
            color: #333;
        }
        
        .comment-input {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .comment-input input {
            flex: 1;
            padding: 10px;
            border: 1px solid #e0e0e0;
            border-radius: 20px;
            font-size: 14px;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .page-link {
            padding: 8px 15px;
            background: white;
            border-radius: 5px;
            text-decoration: none;
            color: #667eea;
        }
        
        .page-link.active {
            background: #667eea;
            color: white;
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                text-align: center;
            }
            
            .nav-links {
                justify-content: center;
            }
            
            .post-actions {
                flex-direction: column;
            }
            
            .post-type-select {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="home.php" class="logo">Campus Connect</a>
        <div class="nav-links">
            <a href="home.php">Home</a>
            <a href="social.php" class="active">Social</a>
            <a href="resources.php">Resources</a>
            <a href="events.php">Events</a>
            <a href="calendar.php">Calendar</a>
            <a href="profile.php">Profile</a>
        </div>
        <div class="user-menu">
            <div class="notification-icon" onclick="loadNotifications()">
                🔔
                <span class="notification-badge" id="notificationCount">0</span>
            </div>
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <?php if(isset($success)): ?>
            <div style="background: #c6f6d5; color: #22543d; padding: 10px; border-radius: 5px; margin-bottom: 20px;"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <div style="background: #fed7d7; color: #742a2a; padding: 10px; border-radius: 5px; margin-bottom: 20px;"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Create Post Card -->
        <div class="create-post-card">
            <div class="post-input">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?>
                </div>
                <textarea id="postContent" placeholder="What's on your mind? Share with the campus community..." rows="3"></textarea>
            </div>
            <div class="post-actions">
                <div class="post-type-select">
                    <button type="button" class="post-type-btn selected" data-type="general">📝 General</button>
                    <button type="button" class="post-type-btn" data-type="question">❓ Question</button>
                    <button type="button" class="post-type-btn" data-type="event">🎉 Event</button>
                    <button type="button" class="post-type-btn" data-type="announcement">📢 Announcement</button>
                </div>
                <div>
                    <label class="image-upload-label">
                        📷 Add Image
                        <input type="file" id="postImage" accept="image/*" style="display: none;">
                    </label>
                    <span id="imageName" style="font-size: 12px; margin-left: 10px;"></span>
                </div>
                <button class="submit-post-btn" onclick="submitPost()">Share Post</button>
            </div>
        </div>
        
        <!-- Posts Feed -->
        <div id="postsFeed">
            <?php if($posts->num_rows > 0): ?>
                <?php while($post = $posts->fetch_assoc()): ?>
                    <div class="post-card" data-post-id="<?php echo $post['post_id']; ?>">
                        <div class="post-header">
                            <div class="user-avatar" style="width: 40px; height: 40px; font-size: 16px;">
                                <?php echo strtoupper(substr($post['full_name'], 0, 1)); ?>
                            </div>
                            <div class="post-user-info">
                                <div class="post-user-name"><?php echo htmlspecialchars($post['full_name']); ?></div>
                                <div class="post-time">
                                    <?php echo date('M d, Y \a\t g:i A', strtotime($post['created_at'])); ?>
                                    <span class="post-type-badge">
                                        <?php 
                                        $type_icons = ['general' => '📝', 'question' => '❓', 'event' => '🎉', 'announcement' => '📢'];
                                        echo $type_icons[$post['post_type']] . ' ' . ucfirst($post['post_type']); 
                                        ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="post-content"><?php echo nl2br(htmlspecialchars($post['content'])); ?></div>
                        
                        <?php if($post['image']): ?>
                            <img src="assets/images/posts/<?php echo $post['image']; ?>" class="post-image" alt="Post image">
                        <?php endif; ?>
                        
                        <div class="post-stats">
                            <span>❤️ <span class="likes-count-<?php echo $post['post_id']; ?>"><?php echo $post['likes_count']; ?></span> likes</span>
                            <span>💬 <span class="comments-count-<?php echo $post['post_id']; ?>"><?php echo $post['comments_count']; ?></span> comments</span>
                        </div>
                        
                        <div class="post-buttons">
                            <button class="post-btn like-btn <?php echo $post['user_liked'] ? 'liked' : ''; ?>" 
                                    onclick="toggleLike(<?php echo $post['post_id']; ?>, this)">
                                ❤️ Like
                            </button>
                            <button class="post-btn" onclick="toggleComments(<?php echo $post['post_id']; ?>)">
                                💬 Comment
                            </button>
                        </div>
                        
                        <div class="comments-section" id="comments-<?php echo $post['post_id']; ?>">
                            <div id="comments-list-<?php echo $post['post_id']; ?>">
                                <div style="text-align: center; padding: 20px;">Loading comments...</div>
                            </div>
                            <div class="comment-input">
                                <input type="text" id="comment-input-<?php echo $post['post_id']; ?>" 
                                       placeholder="Write a comment..." onkeypress="if(event.key==='Enter') submitComment(<?php echo $post['post_id']; ?>)">
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="background: white; border-radius: 10px; padding: 40px; text-align: center;">
                    <p>No posts yet. Be the first to share something!</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Pagination -->
        <?php if($total_pages > 1): ?>
            <div class="pagination">
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        let selectedPostType = 'general';
        let selectedImage = null;
        
        document.querySelectorAll('.post-type-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.post-type-btn').forEach(b => b.classList.remove('selected'));
                this.classList.add('selected');
                selectedPostType = this.dataset.type;
            });
        });
        
        document.getElementById('postImage').addEventListener('change', function(e) {
            if(e.target.files[0]) {
                selectedImage = e.target.files[0];
                document.getElementById('imageName').textContent = e.target.files[0].name;
            }
        });
        
        function submitPost() {
            const content = document.getElementById('postContent').value;
            if(!content.trim()) {
                alert('Please write something to share!');
                return;
            }
            
            const formData = new FormData();
            formData.append('content', content);
            formData.append('post_type', selectedPostType);
            formData.append('submit_post', '1');
            if(selectedImage) {
                formData.append('post_image', selectedImage);
            }
            
            fetch('social.php', {
                method: 'POST',
                body: formData
            }).then(response => response.text()).then(() => {
                location.reload();
            });
        }
        
        function toggleLike(postId, btn) {
            fetch(`social.php?like_post=${postId}`)
                .then(response => response.text())
                .then(result => {
                    const likesSpan = document.querySelector(`.likes-count-${postId}`);
                    let currentLikes = parseInt(likesSpan.textContent);
                    
                    if(result === 'liked') {
                        btn.classList.add('liked');
                        likesSpan.textContent = currentLikes + 1;
                    } else if(result === 'unliked') {
                        btn.classList.remove('liked');
                        likesSpan.textContent = currentLikes - 1;
                    }
                });
        }
        
        function toggleComments(postId) {
            const commentsDiv = document.getElementById(`comments-${postId}`);
            const isVisible = commentsDiv.classList.contains('show');
            
            if(!isVisible) {
                commentsDiv.classList.add('show');
                loadComments(postId);
            } else {
                commentsDiv.classList.remove('show');
            }
        }
        
        function loadComments(postId) {
            fetch(`get_comments.php?post_id=${postId}`)
                .then(response => response.text())
                .then(html => {
                    document.getElementById(`comments-list-${postId}`).innerHTML = html;
                });
        }
        
        function submitComment(postId) {
            const input = document.getElementById(`comment-input-${postId}`);
            const content = input.value.trim();
            
            if(!content) return;
            
            const formData = new FormData();
            formData.append('post_id', postId);
            formData.append('comment_content', content);
            formData.append('submit_comment', '1');
            
            fetch('social.php', {
                method: 'POST',
                body: formData
            }).then(response => response.text()).then(result => {
                if(result === 'success') {
                    input.value = '';
                    loadComments(postId);
                    const commentsSpan = document.querySelector(`.comments-count-${postId}`);
                    commentsSpan.textContent = parseInt(commentsSpan.textContent) + 1;
                }
            });
        }
        
        function loadNotifications() {
            fetch('get_notifications.php')
                .then(response => response.json())
                .then(notifications => {
                    if(notifications.length === 0) {
                        alert('No new notifications');
                    } else {
                        alert(notifications.map(n => n.message).join('\n'));
                    }
                });
        }
        
        function checkNotifications() {
            fetch('get_notifications.php?count=1')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('notificationCount').textContent = data.unread_count;
                });
        }
        
        setInterval(checkNotifications, 30000);
        checkNotifications();
    </script>
</body>
</html>