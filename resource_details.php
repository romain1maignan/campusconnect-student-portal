<?php
// resource_details.php
require_once 'config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$resource = $conn->query("SELECT * FROM resources WHERE resource_id = $id AND status = 'active'")->fetch_assoc();

if(!$resource) {
    header("Location: resources.php");
    exit();
}
?>
<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><?php echo $resource['title']; ?></h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h5>Description</h5>
                        <p><?php echo nl2br($resource['description']); ?></p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <h5>Location</h5>
                        <p><i class="fas fa-map-marker-alt"></i> <?php echo $resource['location']; ?></p>
                    </div>
                    <div class="col-md-6">
                        <h5>Contact Information</h5>
                        <p><i class="fas fa-envelope"></i> <?php echo $resource['contact_info']; ?></p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <h5>Opening Hours</h5>
                        <p><i class="fas fa-clock"></i> <?php echo nl2br($resource['opening_hours']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <h5>Website</h5>
                        <p><i class="fas fa-globe"></i> 
                            <a href="<?php echo $resource['website']; ?>" target="_blank"><?php echo $resource['website']; ?></a>
                        </p>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="resources.php?category=<?php echo $resource['category']; ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to <?php echo ucfirst($resource['category']); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>