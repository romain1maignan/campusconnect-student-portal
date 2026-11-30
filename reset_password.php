<?php
// reset_password.php
require_once 'config/database.php';

$error = '';
$success = '';
$token = isset($_GET['token']) ? $conn->real_escape_string($_GET['token']) : '';

// Verify token
if ($token) {
    $check = $conn->query("SELECT user_id FROM users WHERE reset_token = '$token' AND reset_expires > NOW()");
    
    if ($check->num_rows != 1) {
        $error = "Invalid or expired reset link!";
        $token = '';
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $token) {
    $password = md5($_POST['password']);
    
    $conn->query("UPDATE users SET password = '$password', reset_token = NULL, reset_expires = NULL WHERE reset_token = '$token'");
    
    if ($conn->affected_rows > 0) {
        $success = "Password reset successful! <a href='login.php'>Login now</a>";
        $token = '';
    } else {
        $error = "Failed to reset password!";
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-lock"></i> Reset Password</h4>
            </div>
            <div class="card-body">
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if($token): ?>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="confirm_password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Reset Password</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('confirm_password').addEventListener('keyup', function() {
    var password = document.getElementById('password').value;
    var confirm = this.value;
    
    if (password != confirm) {
        this.classList.add('is-invalid');
    } else {
        this.classList.remove('is-invalid');
    }
});
</script>

<?php include 'includes/footer.php'; ?>