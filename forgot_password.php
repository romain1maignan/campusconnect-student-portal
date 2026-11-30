<?php
// forgot_password.php
require_once 'config/database.php';

$message = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    
    $check = $conn->query("SELECT user_id FROM users WHERE email = '$email'");
    
    if ($check->num_rows == 1) {
        $token = md5(uniqid());
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        $conn->query("UPDATE users SET reset_token = '$token', reset_expires = '$expires' WHERE email = '$email'");
        
        // In a real application, send email here
        $reset_link = BASE_URL . "reset_password.php?token=" . $token;
        $message = "Password reset link has been sent to your email. <br>
                   (Demo: <a href='$reset_link'>Click here to reset password</a>)";
    } else {
        $error = "Email not found in our records!";
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-key"></i> Forgot Password</h4>
            </div>
            <div class="card-body">
                <?php if($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="email" class="form-label">Enter your email address</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
                </form>
                
                <div class="mt-3 text-center">
                    <a href="login.php">Back to Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>