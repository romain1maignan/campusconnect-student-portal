<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$filter = isset($_GET['filter']) ? $conn->real_escape_string($_GET['filter']) : 'upcoming';
$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';

$sql = "SELECT * FROM events WHERE 1=1";

if($filter == 'upcoming') {
    $sql .= " AND event_date >= CURDATE() AND status = 'upcoming'";
} elseif($filter == 'past') {
    $sql .= " AND event_date < CURDATE()";
}

if($category) {
    $sql .= " AND category = '$category'";
}

$sql .= " ORDER BY event_date ASC";
$events = $conn->query($sql);

$categories = $conn->query("SELECT DISTINCT category FROM events WHERE category IS NOT NULL");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Connect - Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f5f5f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .event-card { transition: transform 0.3s; margin-bottom: 20px; }
        .event-card:hover { transform: translateY(-5px); }
        .event-date { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 10px; padding: 15px; text-align: center; }
        .event-date h2 { font-size: 2rem; margin: 0; }
        .btn-create { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 10px 25px; border-radius: 25px; }
        .btn-create:hover { transform: translateY(-2px); color: white; }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-calendar-alt"></i> Campus Events</h2>
            <a href="create_event.php" class="btn btn-create"><i class="fas fa-plus-circle"></i> Create New Event</a>
        </div>

        <?php if(isset($_GET['deleted'])): ?>
            <div class="alert alert-success">Event deleted successfully!</div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-3">
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Filters</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="?filter=upcoming" class="list-group-item list-group-item-action <?php echo $filter == 'upcoming' ? 'active' : ''; ?>">
                            <i class="fas fa-clock"></i> Upcoming Events
                        </a>
                        <a href="?filter=past" class="list-group-item list-group-item-action <?php echo $filter == 'past' ? 'active' : ''; ?>">
                            <i class="fas fa-history"></i> Past Events
                        </a>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Categories</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="?filter=<?php echo $filter; ?>" class="list-group-item list-group-item-action <?php echo !$category ? 'active' : ''; ?>">
                            All Categories
                        </a>
                        <?php while($cat = $categories->fetch_assoc()): ?>
                            <a href="?filter=<?php echo $filter; ?>&category=<?php echo urlencode($cat['category']); ?>" 
                               class="list-group-item list-group-item-action <?php echo $category == $cat['category'] ? 'active' : ''; ?>">
                                <?php echo $cat['category']; ?>
                            </a>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-9">
                <?php if($events->num_rows > 0): ?>
                    <?php while($event = $events->fetch_assoc()): ?>
                        <div class="card event-card">
                            <div class="row g-0">
                                <div class="col-md-3">
                                    <div class="event-date">
                                        <h2><?php echo date('d', strtotime($event['event_date'])); ?></h2>
                                        <h5><?php echo date('M', strtotime($event['event_date'])); ?></h5>
                                        <span><?php echo date('Y', strtotime($event['event_date'])); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                                        <p class="card-text">
                                            <i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($event['event_time'])); ?><br>
                                            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?><br>
                                            <i class="fas fa-users"></i> <?php echo $event['current_participants']; ?>/<?php echo $event['max_participants']; ?> registered
                                        </p>
                                        <p class="card-text"><?php echo htmlspecialchars(substr($event['description'], 0, 100)); ?>...</p>
                                        <a href="event_details.php?id=<?php echo $event['event_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="alert alert-info">No events found. <a href="create_event.php">Create one now!</a></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>