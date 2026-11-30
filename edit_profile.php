<?php
// edit_profile.php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE user_id = $user_id")->fetch_assoc();
$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $department = $conn->real_escape_string($_POST['department']);
    $year_of_study = $conn->real_escape_string($_POST['year_of_study']);
    
    // Handle profile picture upload
    $profile_pic = $user['profile_pic'];
    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['profile_pic']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)) {
            $new_filename = 'user_' . $user_id . '_' . time() . '.' . $ext;
            $upload_path = 'assets/images/profiles/' . $new_filename;
            
            if(move_uploaded_file($_FILES['profile_pic']['tmp_name'], $upload_path)) {
                $profile_pic = $new_filename;
            }
        }
    }
    
    $sql = "UPDATE users SET
            full_name = '$full_name',
            phone = '$phone',
            department = '$department',
            year_of_study = '$year_of_study',
            profile_pic = '$profile_pic'
            WHERE user_id = $user_id";
    
    if ($conn->query($sql)) {
        $_SESSION['full_name'] = $full_name;
        $success = "Profile updated successfully!";
        $user = $conn->query("SELECT * FROM users WHERE user_id = $user_id")->fetch_assoc();
    } else {
        $error = "Failed to update profile: " . $conn->error;
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-user-edit"></i> Edit Profile</h4>
            </div>
            <div class="card-body">
                <?php if($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="text-center mb-4">
                        <img src="assets/images/profiles/<?php echo $user['profile_pic']; ?>" 
                             class="rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="profile_pic" class="form-label">Profile Picture</label>
                        <input type="file" class="form-control" id="profile_pic" name="profile_pic" accept="image/*">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" 
                                   value="<?php echo $user['full_name']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" value="<?php echo $user['email']; ?>" disabled>
                            <small class="text-muted">Email cannot be changed</small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="student_id" class="form-label">Student ID</label>
                            <input type="text" class="form-control" id="student_id" value="<?php echo $user['student_id']; ?>" disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo $user['phone']; ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Department</label>
                            <select class="form-control" id="department" name="department">
                                <option value="">Select Department</option>
                                <option value="Computer Science" <?php echo ($user['department'] == 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                                <option value="Engineering" <?php echo ($user['department'] == 'Engineering') ? 'selected' : ''; ?>>Engineering</option>
                                <option value="Business" <?php echo ($user['department'] == 'Business') ? 'selected' : ''; ?>>Business</option>
                                <option value="Arts" <?php echo ($user['department'] == 'Arts') ? 'selected' : ''; ?>>Arts</option>
                                <option value="Sciences" <?php echo ($user['department'] == 'Sciences') ? 'selected' : ''; ?>>Sciences</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="year_of_study" class="form-label">Year of Study</label>
                            <select class="form-control" id="year_of_study" name="year_of_study">
                                <option value="">Select Year</option>
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo ($user['year_of_study'] == $i) ? 'selected' : ''; ?>>
                                        <?php echo $i; ?>th Year
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>