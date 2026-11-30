<?php
// includes/header.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Connect - Student Resource Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }

        .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 0;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
        }

        /* 🔥 LOGO GLOW EFFECT */
        .logo-glow {
            height: 50px;
            display: block;
            transition: all 0.3s ease;
            filter:
                drop-shadow(0 0 4px #a6e3ff)
                drop-shadow(0 0 8px #5bbcff)
                drop-shadow(0 0 12px #1e90ff);
        }

        .logo-glow:hover {
            filter:
                drop-shadow(0 0 6px #c8f0ff)
                drop-shadow(0 0 12px #70d6ff)
                drop-shadow(0 0 20px #3399ff)
                drop-shadow(0 0 30px #1a75ff)
                drop-shadow(0 0 40px #004aad);
            transform: scale(1.08);
        }

        .nav-link {
            color: #333 !important;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #667eea !important;
        }

        .btn-logout {
            background-color: #f56565;
            color: white !important;
            padding: 8px 20px;
            border-radius: 5px;
        }

        .btn-logout:hover {
            background-color: #e53e3e;
        }

        footer {
            background-color: white;
            padding: 20px 0;
            text-align: center;
            color: #666;
            border-top: 1px solid #e0e0e0;
            margin-top: 50px;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <!-- ✅ LOGO ONLY -->
            <a class="navbar-brand" href="home.php">
                <img src="logo.png" alt="Campus Connect Logo" class="logo-glow">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="social.php">Social</a></li>
                    <li class="nav-item"><a class="nav-link" href="resources.php">Resources</a></li>
                    <li class="nav-item"><a class="nav-link" href="events.php">Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="calendar.php">Calendar</a></li>

                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
                        <li class="nav-item"><a class="btn btn-logout" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="signup.php">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">