<?php
// index.php
require_once 'config/database.php';

// Get upcoming events
$events = $conn->query("SELECT * FROM events WHERE status = 'upcoming' AND event_date >= CURDATE() ORDER BY event_date LIMIT 3");

// Get resources
$resources = $conn->query("SELECT * FROM resources WHERE status = 'active' LIMIT 4");

// Get announcements
$announcements = $conn->query("SELECT * FROM announcements WHERE expires_at >= CURDATE() OR expires_at IS NULL ORDER BY created_at DESC LIMIT 3");
?>
<?php include 'includes/header.php'; ?>

<div class="jumbotron bg-light p-5 rounded mb-4">
    <h1 class="display-4">Welcome to Campus Connect!</h1>
    <p class="lead">Your centralized platform for all campus resources, events, and services.</p>
    <hr class="my-4">
    <p>Connect with academic support, discover events, and enhance your campus experience.</p>
    <?php if(!isset($_SESSION['user_id'])): ?>
        <a class="btn btn-primary btn-lg" href="signup.php" role="button">Get Started</a>
    <?php endif; ?>
</div>

<!-- Announcements -->
<?php if($announcements->num_rows > 0): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-info">
            <h5><i class="fas fa-bullhorn"></i> Announcements</h5>
            <div class="announcement-slider">
                <?php while($announcement = $announcements->fetch_assoc()): ?>
                    <div class="mb-2">
                        <strong><?php echo $announcement['title']; ?>:</strong> 
                        <?php echo substr($announcement['content'], 0, 100); ?>...
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Quick Links -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-book fa-3x text-primary mb-3"></i>
                <h5>Library</h5>
                <a href="resources.php?category=library" class="btn btn-sm btn-outline-primary">Browse</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-chalkboard-teacher fa-3x text-success mb-3"></i>
                <h5>Tutoring</h5>
                <a href="resources.php?category=tutoring" class="btn btn-sm btn-outline-success">Find Tutors</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                <h5>Counseling</h5>
                <a href="resources.php?category=counseling" class="btn btn-sm btn-outline-danger">Get Support</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-calendar-alt fa-3x text-warning mb-3"></i>
                <h5>Events</h5>
                <a href="events.php" class="btn btn-sm btn-outline-warning">View Events</a>
            </div>
        </div>
    </div>
</div>

<!-- Upcoming Events -->
<div class="row mb-4">
    <div class="col-12">
        <h3>Upcoming Events</h3>
    </div>
    <?php while($event = $events->fetch_assoc()): ?>
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><?php echo $event['title']; ?></h5>
                <p class="card-text">
                    <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($event['event_date'])); ?><br>
                    <i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($event['event_time'])); ?><br>
                    <i class="fas fa-map-marker-alt"></i> <?php echo $event['location']; ?>
                </p>
                <a href="event_details.php?id=<?php echo $event['event_id']; ?>" class="btn btn-primary btn-sm">Learn More</a>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<!-- Resources -->
<div class="row">
    <div class="col-12">
        <h3>Campus Resources</h3>
    </div>
    <?php while($resource = $resources->fetch_assoc()): ?>
    <div class="col-md-3 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><?php echo $resource['title']; ?></h5>
                <p class="card-text"><?php echo substr($resource['description'], 0, 80); ?>...</p>
                <a href="resource_details.php?id=<?php echo $resource['resource_id']; ?>" class="btn btn-outline-secondary btn-sm">View Details</a>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>