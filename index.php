<?php
session_start();

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: user/dashboard.php");
    exit();
}

if (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Learning System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        .login-card {
            transition: transform 0.3s ease;
        }
        .login-card:hover {
            transform: translateY(-5px);
        }
        .btn-custom {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .hero-title {
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row min-vh-100 align-items-center">
            <div class="col-lg-8 text-center text-white">
                <h1 class="display-3 fw-bold hero-title mb-4">
                    <i class="fas fa-graduation-cap me-3"></i>
                    E-Learning Platform
                </h1>
                <p class="lead fs-4 mb-5">
                    Welcome to our comprehensive online learning system.<br>
                    Choose your login type to get started.
                </p>
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-center gap-4">
                            <div class="text-center">
                                <i class="fas fa-user-graduate fa-3x mb-3"></i>
                                <h4>Student Access</h4>
                                <p>Access your courses and learning materials</p>
                            </div>
                            <div class="text-center">
                                <i class="fas fa-user-shield fa-3x mb-3"></i>
                                <h4>Admin Access</h4>
                                <p>Manage users and course content</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="login-container p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-primary">Login</h2>
                        <p class="text-muted">Choose your login type</p>
                    </div>
                    
                    <div class="row g-4">
                        <!-- User Login Card -->
                        <div class="col-12">
                            <div class="card login-card h-100 border-0 shadow-sm">
                                <div class="card-body text-center p-4">
                                    <i class="fas fa-user-graduate fa-2x text-primary mb-3"></i>
                                    <h5 class="card-title">Student Login</h5>
                                    <p class="card-text text-muted small">Access your learning materials</p>
                                    <a href="user/login.php" class="btn btn-custom text-white w-100">
                                        <i class="fas fa-sign-in-alt me-2"></i>Student Login
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Admin Login Card -->
                        <div class="col-12">
                            <div class="card login-card h-100 border-0 shadow-sm">
                                <div class="card-body text-center p-4">
                                    <i class="fas fa-user-shield fa-2x text-success mb-3"></i>
                                    <h5 class="card-title">Admin Login</h5>
                                    <p class="card-text text-muted small">Manage system and users</p>
                                    <a href="admin/login.php" class="btn btn-custom text-white w-100">
                                        <i class="fas fa-cog me-2"></i>Admin Login
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-4">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Need help? Contact your administrator
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 