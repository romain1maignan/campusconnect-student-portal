<?php
require_once 'config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$event = $conn->query("SELECT * FROM events WHERE event_id = $id")->fetch_assoc();

if(!$event) {
    header("Location: events.php");
    exit();
}

$is_registered = false;
$registration_status = '';
$is_creator = false;

if(isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $check = $conn->query("SELECT status FROM event_registrations WHERE event_id = $id AND user_id = $user_id");
    if($check->num_rows > 0) {
        $is_registered = true;
        $registration_status = $check->fetch_assoc()['status'];
    }
    
    if($_SESSION['role'] == 'admin' || $_SESSION['full_name'] == $event['organizer']) {
        $is_creator = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['title']); ?> | Campus Connect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f5f5f5; }
        .event-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 40px; border-radius: 15px; margin-bottom: 30px; }
        .info-card { background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn-register { background: #28a745; color: white; padding: 12px 30px; border-radius: 25px; border: none; font-weight: 600; }
        .btn-cancel { background: #dc3545; color: white; padding: 12px 30px; border-radius: 25px; border: none; font-weight: 600; }
        .btn-edit { background: #ffc107; color: #333; padding: 10px 25px; border-radius: 25px; border: none; font-weight: 600; }
        .btn-delete { background: #dc3545; color: white; padding: 10px 25px; border-radius: 25px; border: none; font-weight: 600; }
        .progress-bar-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="event-header text-center">
            <h1><?php echo htmlspecialchars($event['title']); ?></h1>
            <p class="mb-0">
                <i class="fas fa-calendar"></i> <?php echo date('F d, Y', strtotime($event['event_date'])); ?> | 
                <i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($event['event_time'])); ?> | 
                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?>
            </p>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <div class="info-card">
                    <h4><i class="fas fa-info-circle"></i> About This Event</h4>
                    <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                </div>
                
                <div class="info-card">
                    <h4><i class="fas fa-users"></i> Registration Status</h4>
                    <div class="progress mb-2" style="height: 20px;">
                        <?php 
                        $percentage = ($event['current_participants'] / max($event['max_participants'], 1)) * 100;
                        ?>
                        <div class="progress-bar progress-bar-custom" style="width: <?php echo $percentage; ?>%">
                            <?php echo $event['current_participants']; ?>/<?php echo $event['max_participants']; ?>
                        </div>
                    </div>
                    <?php if($event['current_participants'] >= $event['max_participants'] && $event['max_participants'] > 0): ?>
                        <div class="alert alert-warning">This event is full!</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="info-card">
                    <h4><i class="fas fa-info-circle"></i> Event Details</h4>
                    <p><strong>Organizer:</strong> <?php echo htmlspecialchars($event['organizer']); ?></p>
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($event['category']); ?></p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-<?php echo $event['status'] == 'upcoming' ? 'success' : ($event['status'] == 'ongoing' ? 'warning' : 'secondary'); ?>">
                            <?php echo ucfirst($event['status']); ?>
                        </span>
                    </p>
                </div>
                
                <div class="info-card text-center">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if($is_registered): ?>
                            <button class="btn-cancel" onclick="cancelRegistration(<?php echo $event['event_id']; ?>)">
                                <i class="fas fa-times"></i> Cancel Registration
                            </button>
                        <?php else: ?>
                            <?php if($event['current_participants'] < $event['max_participants'] || $event['max_participants'] == 0): ?>
                                <button class="btn-register" onclick="registerForEvent(<?php echo $event['event_id']; ?>)">
                                    <i class="fas fa-calendar-check"></i> Register for Event
                                </button>
                            <?php else: ?>
                                <button class="btn-register" disabled style="opacity: 0.5;">Event Full</button>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php if($is_creator): ?>
                            <div class="mt-3">
                                <a href="edit_event.php?id=<?php echo $event['event_id']; ?>" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit Event
                                </a>
                                <button onclick="deleteEvent(<?php echo $event['event_id']; ?>)" class="btn-delete">
                                    <i class="fas fa-trash"></i> Delete Event
                                </button>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-info">Please <a href="login.php">login</a> to register for this event.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function registerForEvent(eventId) {
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function() {
                if(xhr.readyState == 4 && xhr.status == 200) {
                    if(xhr.responseText == 'success') {
                        alert('Successfully registered for the event!');
                        location.reload();
                    } else if(xhr.responseText == 'full') {
                        alert('Sorry, the event is now full.');
                        location.reload();
                    } else {
                        alert('Registration failed. Please try again.');
                    }
                }
            };
            xhr.open('GET', 'ajax/register_event.php?event_id=' + eventId, true);
            xhr.send();
        }

        function cancelRegistration(eventId) {
            if(confirm('Are you sure you want to cancel your registration?')) {
                var xhr = new XMLHttpRequest();
                xhr.onreadystatechange = function() {
                    if(xhr.readyState == 4 && xhr.status == 200) {
                        if(xhr.responseText == 'success') {
                            alert('Registration cancelled successfully!');
                            location.reload();
                        } else {
                            alert('Failed to cancel registration.');
                        }
                    }
                };
                xhr.open('GET', 'ajax/cancel_registration.php?event_id=' + eventId, true);
                xhr.send();
            }
        }
        
        function deleteEvent(eventId) {
            if(confirm('Are you sure you want to delete this event? This action cannot be undone.')) {
                window.location.href = 'delete_event.php?id=' + eventId;
            }
        }
    </script>

    <?php include 'includes/footer.php'; ?>
</body>
</html>