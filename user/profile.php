<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$pdo = getDBConnection();
$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Fetch user data
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: login.php');
    exit();
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $address = trim($_POST['address']);
    $date_of_birth = $_POST['date_of_birth'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($full_name)) {
        $error = 'Full name is required.';
    } else {
        // Update basic info
        $update_stmt = $pdo->prepare('UPDATE users SET full_name = ?, address = ?, date_of_birth = ? WHERE id = ?');
        if ($update_stmt->execute([$full_name, $address, $date_of_birth, $user_id])) {
            $success = 'Profile updated successfully!';
            // Refresh user data
            $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
        } else {
            $error = 'Failed to update profile.';
        }
        
        // Handle password change if provided
        if (!empty($current_password) && !empty($new_password)) {
            if ($new_password !== $confirm_password) {
                $error = 'New passwords do not match.';
            } elseif (strlen($new_password) < 6) {
                $error = 'New password must be at least 6 characters long.';
            } elseif (!password_verify($current_password, $user['PASSWORD'])) {
                $error = 'Current password is incorrect.';
            } else {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $pwd_stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
                if ($pwd_stmt->execute([$hashed_password, $user_id])) {
                    $success = 'Profile and password updated successfully!';
                } else {
                    $error = 'Failed to update password.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - E-Learning System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .profile-container { 
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            margin-top: 2rem;
        }
        .btn-save { 
            background: linear-gradient(45deg, #667eea, #764ba2); 
            color: #fff; 
            border: none; 
            border-radius: 10px; 
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-save:hover { 
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            color: #fff;
        }
        .btn-back {
            background: #e2e8f0;
            color: #333;
            border-radius: 10px;
            padding: 10px 20px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-back:hover {
            background: #cbd5e1;
            color: #333;
        }
        .info-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="profile-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary">
                    <i class="fas fa-user-circle me-2"></i>My Profile
                </h2>
                <a href="dashboard.php" class="btn btn-back">
                    <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-6">
                    <div class="info-card">
                        <h5 class="fw-bold text-primary mb-3">
                            <i class="fas fa-info-circle me-2"></i>Account Information
                        </h5>
                        <div class="row mb-2">
                            <div class="col-4 fw-semibold">User ID:</div>
                            <div class="col-8"><?= htmlspecialchars(isset($user['user_id']) ? $user['user_id'] : '') ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4 fw-semibold">ID Number:</div>
                            <div class="col-8"><?= htmlspecialchars(isset($user['id_number']) ? $user['id_number'] : '') ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4 fw-semibold">Start Date:</div>
                            <div class="col-8"><?= htmlspecialchars(isset($user['date_s']) ? $user['date_s'] : '') ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4 fw-semibold">End Date:</div>
                            <div class="col-8"><?= htmlspecialchars(isset($user['date_e']) ? $user['date_e'] : '') ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4 fw-semibold">Period:</div>
                            <div class="col-8"><?= htmlspecialchars(isset($user['period']) ? $user['period'] : '') ?></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <form method="POST" action="">
                        <h5 class="fw-bold text-primary mb-3">
                            <i class="fas fa-edit me-2"></i>Update Profile
                        </h5>
                        
                        <div class="mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="full_name" class="form-control" 
                                   value="<?= htmlspecialchars(isset($user['full_name']) ? $user['full_name'] : '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" 
                                   value="<?= htmlspecialchars(isset($user['address']) ? $user['address'] : '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="date_of_birth" class="form-control" 
                                   value="<?= htmlspecialchars(isset($user['date_of_birth']) ? $user['date_of_birth'] : '') ?>">
                        </div>

                        <hr class="my-4">

                        <h6 class="fw-bold text-primary mb-3">
                            <i class="fas fa-lock me-2"></i>Change Password (Optional)
                        </h6>

                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control">
                            <small class="text-muted">Leave blank if you don't want to change password</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control">
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-save">
                                <i class="fas fa-save me-1"></i>Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 