<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];
$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_event'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $event_date = $conn->real_escape_string($_POST['event_date']);
    $event_time = $conn->real_escape_string($_POST['event_time']);
    $location = $conn->real_escape_string($_POST['location']);
    $category = $conn->real_escape_string($_POST['category']);
    $max_participants = (int)$_POST['max_participants'];
    $organizer = $conn->real_escape_string($_POST['organizer']);
    
    $image = '';
    if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['event_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = 'event_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            $upload_path = 'assets/images/events/' . $new_filename;
            
            if (!file_exists('assets/images/events/')) {
                mkdir('assets/images/events/', 0777, true);
            }
            
            if (move_uploaded_file($_FILES['event_image']['tmp_name'], $upload_path)) {
                $image = $new_filename;
            }
        }
    }
    
    $sql = "INSERT INTO events (title, description, event_date, event_time, location, category, max_participants, current_participants, organizer, image, status, created_at)
            VALUES ('$title', '$description', '$event_date', '$event_time', '$location', '$category', $max_participants, 0, '$organizer', '$image', 'upcoming', NOW())";
    
    if ($conn->query($sql)) {
        $success = "Event created successfully!";
        echo "<script>setTimeout(function(){ window.location.href = 'events.php'; }, 2000);</script>";
    } else {
        $error = "Failed to create event: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Event | Campus Connect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f5f5f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .form-container { max-width: 800px; margin: 50px auto; }
        .form-card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .form-card h2 { color: #333; margin-bottom: 10px; }
        .form-card .subtitle { color: #666; margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid #f0f0f0; }
        .form-label { font-weight: 600; color: #555; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #ddd; padding: 10px 15px; }
        .form-control:focus, .form-select:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25); }
        .btn-submit { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 30px; border: none; border-radius: 8px; font-weight: 600; width: 100%; margin-top: 20px; }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .btn-back { background: #6c757d; color: white; padding: 10px 25px; border-radius: 8px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        .btn-back:hover { background: #5a6268; color: white; }
        .required:after { content: " *"; color: red; }
        .image-preview { margin-top: 10px; max-width: 200px; display: none; }
        .image-preview img { width: 100%; border-radius: 8px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="form-container">
            <a href="events.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Events</a>
            
            <div class="form-card">
                <h2><i class="fas fa-calendar-plus"></i> Create New Event</h2>
                <p class="subtitle">Share your event with the campus community</p>
                
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?> Redirecting...</div>
                <?php endif; ?>
                
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label required">Event Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label required">Description</label>
                        <textarea name="description" class="form-control" rows="5" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Event Date</label>
                            <input type="date" name="event_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Event Time</label>
                            <input type="time" name="event_time" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Location</label>
                            <input type="text" name="location" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Category</label>
                            <select name="category" class="form-select" required>
                                <option value="">Select Category</option>
                                <option value="Academic">📚 Academic</option>
                                <option value="Career">💼 Career</option>
                                <option value="Social">🎉 Social</option>
                                <option value="Wellness">🧘 Wellness</option>
                                <option value="Technology">💻 Technology</option>
                                <option value="Networking">🤝 Networking</option>
                                <option value="Sports">⚽ Sports</option>
                                <option value="Arts">🎨 Arts</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Maximum Participants (0 = unlimited)</label>
                            <input type="number" name="max_participants" class="form-control" value="100">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Organizer</label>
                            <input type="text" name="organizer" class="form-control" required value="<?php echo htmlspecialchars($_SESSION['full_name']); ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Event Image (optional)</label>
                        <input type="file" name="event_image" class="form-control" accept="image/*" onchange="previewImage(this)">
                        <div class="image-preview" id="imagePreview"><img src="" alt="Preview"></div>
                        <small class="text-muted">Supported formats: JPG, PNG, GIF (max 5MB)</small>
                    </div>
                    
                    <button type="submit" name="create_event" class="btn-submit"><i class="fas fa-check-circle"></i> Create Event</button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.style.display = 'block';
                    preview.querySelector('img').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }
    </script>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>