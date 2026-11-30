<?php
// profile.php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE user_id = $user_id")->fetch_assoc();

// Get user's event registrations
$registrations = $conn->query("
    SELECT e.*, er.registration_date, er.status
    FROM events e
    JOIN event_registrations er ON e.event_id = er.event_id
    WHERE er.user_id = $user_id
    ORDER BY e.event_date DESC
");

// Get registered events count
$events_count = $conn->query("
    SELECT COUNT(*) as total FROM event_registrations WHERE user_id = $user_id
")->fetch_assoc()['total'];
?>
<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <img src="assets/images/profiles/<?php echo $user['profile_pic']; ?>" 
                     class="rounded-circle img-fluid mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                <h4><?php echo $user['full_name']; ?></h4>
                <p class="text-muted">
                    <i class="fas fa-id-card"></i> <?php echo $user['student_id']; ?><br>
                    <i class="fas fa-envelope"></i> <?php echo $user['email']; ?><br>
                    <i class="fas fa-phone"></i> <?php echo $user['phone'] ?: 'Not provided'; ?>
                </p>
                <a href="edit_profile.php" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit Profile
                </a>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-body">
                <h5>Statistics</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Events Registered
                        <span class="badge bg-primary rounded-pill"><?php echo $events_count; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Department
                        <span><?php echo $user['department'] ?: 'Not set'; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Year of Study
                        <span><?php echo $user['year_of_study'] ?: 'Not set'; ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-calendar-check"></i> My Registered Events</h5>
            </div>
            <div class="card-body">
                <?php if($registrations->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($reg = $registrations->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo $reg['title']; ?></strong><br>
                                        <small class="text-muted"><?php echo $reg['location']; ?></small>
                                    </td>
                                    <td>
                                        <?php echo date('M d, Y', strtotime($reg['event_date'])); ?><br>
                                        <small><?php echo date('h:i A', strtotime($reg['event_time'])); ?></small>
                                    </td>
                                    <td>
                                        <?php
                                        $status_class = '';
                                        $today = date('Y-m-d');
                                        if($reg['event_date'] < $today) {
                                            echo '<span class="badge bg-secondary">Completed</span>';
                                        } elseif($reg['event_date'] == $today) {
                                            echo '<span class="badge bg-success">Today</span>';
                                        } else {
                                            echo '<span class="badge bg-primary">Upcoming</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="event_details.php?id=<?php echo $reg['event_id']; ?>" 
                                           class="btn btn-sm btn-outline-primary">View</a>
                                        <?php if($reg['event_date'] > date('Y-m-d')): ?>
                                            <button onclick="cancelRegistration(<?php echo $reg['event_id']; ?>)" 
                                                    class="btn btn-sm btn-outline-danger">Cancel</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-center">You haven't registered for any events yet.</p>
                    <div class="text-center">
                        <a href="events.php" class="btn btn-primary">Browse Events</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function cancelRegistration(eventId) {
    if(confirm('Are you sure you want to cancel this registration?')) {
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
            if(xhr.readyState == 4 && xhr.status == 200) {
                if(xhr.responseText == 'success') {
                    location.reload();
                } else {
                    alert('Failed to cancel registration');
                }
            }
        };
        xhr.open('GET', 'ajax/cancel_registration.php?event_id=' + eventId, true);
        xhr.send();
    }
}
</script>

<?php include 'includes/footer.php'; ?>