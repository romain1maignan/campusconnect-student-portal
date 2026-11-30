<?php
// login.php
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $stored_password = $user['password'];
        
        if ($password == $stored_password) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['student_id'] = $user['student_id'];
            $_SESSION['role'] = $user['role'];
            
            header("Location: home.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Email not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | Campus Connect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            max-width: 400px;
            width: 100%;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
        }
        
        /* Home Button Styles */
        .home-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #f0f2f5;
            color: #333;
            padding: 8px 16px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        
        .home-button:hover {
            background-color: #667eea;
            color: white;
            transform: translateX(-3px);
        }
        
        .book-icon {
            width: 60px;
            height: 60px;
            background-color: #2563eb;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
        }
        
        .book-icon svg {
            width: 30px;
            height: 30px;
            fill: white;
        }
        
        h1 {
            font-size: 28px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 8px;
            color: #111;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #333;
            margin-bottom: 5px;
        }
        
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #2563eb;
        }
        
        .password-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 5px;
        }
        
        .forgot-link {
            font-size: 14px;
            color: #2563eb;
            text-decoration: none;
        }
        
        .forgot-link:hover {
            text-decoration: underline;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 25px;
        }
        
        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }
        
        .remember-me label {
            margin-bottom: 0;
            font-weight: 400;
            color: #555;
            font-size: 14px;
        }
        
        .sign-in-btn {
            width: 100%;
            padding: 12px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-bottom: 20px;
        }
        
        .sign-in-btn:hover {
            background-color: #1d4ed8;
        }
        
        .create-account {
            text-align: center;
            font-size: 14px;
            color: #666;
            margin-bottom: 25px;
        }
        
        .create-account a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }
        
        .create-account a:hover {
            text-decoration: underline;
        }
        
        .demo-credentials {
            border-top: 1px solid #eee;
            padding-top: 20px;
            font-size: 13px;
            color: #888;
            text-align: center;
            line-height: 1.6;
        }
        
        .demo-credentials p {
            margin: 5px 0;
        }
        
        .error-message {
            background-color: #fee2e2;
            border: 1px solid #ef4444;
            color: #dc2626;
            padding: 10px;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        .success-message {
            background-color: #dcfce7;
            border: 1px solid #22c55e;
            color: #16a34a;
            padding: 10px;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
            font-size: 12px;
            color: #999;
        }
        
        .footer-links a {
            color: #666;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .footer-links a:hover {
            color: #2563eb;
        }
        
        .copyright {
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            color: #999;
        }
        
        input::placeholder {
            color: #aaa;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Home Button -->
        <a href="index.php" class="home-button">
            <i class="fas fa-home"></i> Home
        </a>
        
        <div class="book-icon">
            <svg viewBox="0 0 24 24">
                <path d="M4 6h16v2H4V6zm2-4h12v2H6V2zm16 6v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V8c0-1.1.9-2 2-2h16c1.1 0 2 .9 2 2zm-2 0H4v12h16V8z"/>
            </svg>
        </div>

        <h1>Welcome back</h1>
        <p class="subtitle">Sign in to your student or faculty account.</p>

        <?php if($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if(isset($_GET['registered']) && $_GET['registered'] == 1): ?>
            <div class="success-message">Registration successful! Please sign in.</div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">University Email Address</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       placeholder="student@campus.edu"
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                       required>
            </div>

            <div class="form-group">
                <div class="password-header">
                    <label for="password">Password</label>
                    <a href="forgot_password.php" class="forgot-link">Forgot password?</a>
                </div>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <div class="remember-me">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Remember me on this device</label>
            </div>

            <button type="submit" class="sign-in-btn">
                Sign In to Portal
            </button>

            <div class="create-account">
                Don't have an account? <a href="signup.php">Create an account</a>
            </div>
        </form>

        <div class="demo-credentials">
            <p><strong>Demo Credentials:</strong></p>
            <p>📧 john@campus.edu / 🔑 Trump</p>
            <p>📧 admin@campus.edu / 🔑 admin123</p>
        </div>

        <div class="footer-links">
            <a href="#">HELP CENTER</a>
            <a href="#">SUPPORT</a>
            <a href="#">PRIVACY</a>
        </div>

        <div class="copyright">
            &copy; <?php echo date('Y'); ?> Campus Connect University Network
        </div>
    </div>
</body>
</html>