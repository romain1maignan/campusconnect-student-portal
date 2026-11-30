<?php
include 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch upcoming events
$events_query = "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date LIMIT 4";
$events_result = $conn->query($events_query);

// Fetch resources - using 'category' column
$resources_query = "SELECT * FROM resources WHERE status = 'active' LIMIT 4";
$resources_result = $conn->query($resources_query);

include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="hero-section" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 60px; border-radius: 10px; text-align: center; margin-bottom: 30px;">
    <h1 style="font-size: 48px; margin-bottom: 20px;">Welcome to Campus Connect!</h1>
    <p style="font-size: 18px; margin-bottom: 30px;">Your centralized platform for all campus resources, events, and services.</p>
    <a href="resources.php" class="btn btn-light btn-lg">Get Started</a>
</div>

<!-- Quick Links -->
<div class="row mb-5">
    <div class="col-md-3">
        <div class="card text-center p-3">
            <i class="fas fa-book fa-3x" style="color: #667eea;"></i>
            <h5 class="mt-3">Library</h5>
            <a href="resources.php?category=library" class="btn btn-outline-primary btn-sm">Browse</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <i class="fas fa-chalkboard-teacher fa-3x" style="color: #48bb78;"></i>
            <h5 class="mt-3">Tutoring</h5>
            <a href="resources.php?category=tutoring" class="btn btn-outline-success btn-sm">Find Tutors</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <i class="fas fa-heart fa-3x" style="color: #ed8936;"></i>
            <h5 class="mt-3">Counseling</h5>
            <a href="resources.php?category=counseling" class="btn btn-outline-warning btn-sm">Get Support</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <i class="fas fa-calendar-alt fa-3x" style="color: #f56565;"></i>
            <h5 class="mt-3">Events</h5>
            <a href="events.php" class="btn btn-outline-danger btn-sm">View Events</a>
        </div>
    </div>
</div>

<!-- Upcoming Events -->
<h2 class="mb-4">Upcoming Events</h2>
<div class="row mb-5">
    <?php if ($events_result && $events_result->num_rows > 0): ?>
        <?php while($event = $events_result->fetch_assoc()): ?>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars(substr($event['description'], 0, 80)); ?>...</p>
                        <a href="event_details.php?id=<?php echo $event['event_id']; ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12"><p>No upcoming events.</p></div>
    <?php endif; ?>
</div>

<!-- Campus Resources -->
<h2 class="mb-4">Campus Resources</h2>
<div class="row">
    <?php if ($resources_result && $resources_result->num_rows > 0): ?>
        <?php while($resource = $resources_result->fetch_assoc()): ?>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($resource['title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars(substr($resource['description'], 0, 80)); ?>...</p>
                        <a href="resource_details.php?id=<?php echo $resource['resource_id']; ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12"><p>No resources available.</p></div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>