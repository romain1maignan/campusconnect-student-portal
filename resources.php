<?php
// resources.php
require_once 'config/database.php';

$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$sql = "SELECT * FROM resources WHERE status = 'active'";
if($category) {
    $sql .= " AND category = '$category'";
}
if($search) {
    $sql .= " AND (title LIKE '%$search%' OR description LIKE '%$search%')";
}
$sql .= " ORDER BY title";

$resources = $conn->query($sql);
?>
<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Categories</h5>
            </div>
            <div class="list-group list-group-flush">
                <a href="resources.php" class="list-group-item list-group-item-action <?php echo !$category ? 'active' : ''; ?>">
                    All Resources
                </a>
                <a href="resources.php?category=library" class="list-group-item list-group-item-action <?php echo $category == 'library' ? 'active' : ''; ?>">
                    <i class="fas fa-book"></i> Library
                </a>
                <a href="resources.php?category=tutoring" class="list-group-item list-group-item-action <?php echo $category == 'tutoring' ? 'active' : ''; ?>">
                    <i class="fas fa-chalkboard-teacher"></i> Tutoring
                </a>
                <a href="resources.php?category=counseling" class="list-group-item list-group-item-action <?php echo $category == 'counseling' ? 'active' : ''; ?>">
                    <i class="fas fa-heart"></i> Counseling
                </a>
                <a href="resources.php?category=academic" class="list-group-item list-group-item-action <?php echo $category == 'academic' ? 'active' : ''; ?>">
                    <i class="fas fa-graduation-cap"></i> Academic
                </a>
                <a href="resources.php?category=career" class="list-group-item list-group-item-action <?php echo $category == 'career' ? 'active' : ''; ?>">
                    <i class="fas fa-briefcase"></i> Career
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-10">
                        <input type="text" class="form-control" name="search" placeholder="Search resources..." value="<?php echo $search; ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="row">
            <?php if($resources && $resources->num_rows > 0): ?>
                <?php while($resource = $resources->fetch_assoc()): ?>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <?php 
                                    $icon = '';
                                    switch($resource['category']) {
                                        case 'library': $icon = 'fa-book'; break;
                                        case 'tutoring': $icon = 'fa-chalkboard-teacher'; break;
                                        case 'counseling': $icon = 'fa-heart'; break;
                                        case 'academic': $icon = 'fa-graduation-cap'; break;
                                        case 'career': $icon = 'fa-briefcase'; break;
                                        default: $icon = 'fa-question-circle';
                                    }
                                    ?>
                                    <i class="fas <?php echo $icon; ?> text-primary"></i>
                                    <?php echo htmlspecialchars($resource['title']); ?>
                                </h5>
                                <p class="card-text"><?php echo htmlspecialchars(substr($resource['description'], 0, 150)); ?>...</p>
                                <p class="card-text">
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($resource['location']); ?><br>
                                        <i class="fas fa-clock"></i> <?php echo htmlspecialchars($resource['opening_hours']); ?>
                                    </small>
                                </p>
                                <a href="resource_details.php?id=<?php echo $resource['resource_id']; ?>" 
                                   class="btn btn-outline-primary btn-sm">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        No resources found.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>