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

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_event'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $event_date = $conn->real_escape_string($_POST['event_date']);
    $event_time = $conn->real_escape_string($_POST['event_time']);
    $location = $conn->real_escape_string($_POST['location']);
    $category = $conn->real_escape_string($_POST['category']);
    $max_participants = (int)$_POST['max_participants'];
    $organizer = $conn->real_escape_string($_POST['organizer']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $sql = "UPDATE events SET
            title = '$title',
            description = '$description',
            event_date = '$event_date',
            event_time = '$event_time',
            location = '$location',
            category = '$category',
            max_participants = $max_participants,
            organizer = '$organizer',
            status = '$status'
            WHERE event_id = $event_id";
    
    if ($conn->query($sql)) {
        $success = "Event updated successfully!";
        $event = $conn->query("SELECT * FROM events WHERE event_id = $event_id")->fetch_assoc();
        echo "<script>setTimeout(function(){ window.location.href = 'event_details.php?id=$event_id'; }, 1500);</script>";
    } else {
        $error = "Failed to update event: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event | Campus Connect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f5f5f5; }
        .form-container { max-width: 800px; margin: 50px auto; }
        .form-card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .btn-submit { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 30px; border: none; border-radius: 8px; font-weight: 600; width: 100%; margin-top: 20px; }
        .btn-back { background: #6c757d; color: white; padding: 10px 25px; border-radius: 8px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="form-container">
            <a href="event_details.php?id=<?php echo $event_id; ?>" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Event</a>
            
            <div class="form-card">
                <h2><i class="fas fa-edit"></i> Edit Event</h2>
                
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?> Redirecting...</div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label>Event Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($event['title']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="5" required><?php echo htmlspecialchars($event['description']); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Event Date</label>
                            <input type="date" name="event_date" class="form-control" value="<?php echo $event['event_date']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Event Time</label>
                            <input type="time" name="event_time" class="form-control" value="<?php echo $event['event_time']; ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Location</label>
                            <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($event['location']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Category</label>
                            <select name="category" class="form-select">
                                <option value="Academic" <?php echo $event['category'] == 'Academic' ? 'selected' : ''; ?>>Academic</option>
                                <option value="Career" <?php echo $event['category'] == 'Career' ? 'selected' : ''; ?>>Career</option>
                                <option value="Social" <?php echo $event['category'] == 'Social' ? 'selected' : ''; ?>>Social</option>
                                <option value="Wellness" <?php echo $event['category'] == 'Wellness' ? 'selected' : ''; ?>>Wellness</option>
                                <option value="Technology" <?php echo $event['category'] == 'Technology' ? 'selected' : ''; ?>>Technology</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Max Participants</label>
                            <input type="number" name="max_participants" class="form-control" value="<?php echo $event['max_participants']; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Organizer</label>
                            <input type="text" name="organizer" class="form-control" value="<?php echo htmlspecialchars($event['organizer']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="upcoming" <?php echo $event['status'] == 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                            <option value="ongoing" <?php echo $event['status'] == 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                            <option value="completed" <?php echo $event['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo $event['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="update_event" class="btn-submit">Update Event</button>
                </form>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
