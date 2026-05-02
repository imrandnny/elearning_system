<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $id_number = trim($_POST['id_number']);
    $address = trim($_POST['address']);
    $date_of_birth = $_POST['date_of_birth'];
    $user_id = trim($_POST['user_id']);
    $password = $_POST['password'];
    $date_s = $_POST['date_s'];
    $date_e = $_POST['date_e'];
    $period = trim($_POST['period']);

    if (empty($full_name) || empty($id_number) || empty($user_id) || empty($password) || empty($date_s) || empty($date_e)) {
        $error = 'Please fill in all required fields.';
    } else {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE user_id = ? OR id_number = ?');
        $stmt->execute([$user_id, $id_number]);
        if ($stmt->fetch()) {
            $error = 'User ID or ID Number already exists.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (full_name, id_number, address, date_of_birth, user_id, password, date_s, date_e, period) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            if ($insert->execute([$full_name, $id_number, $address, $date_of_birth, $user_id, $hashed_password, $date_s, $date_e, $period])) {
                $success = 'User added successfully!';
            } else {
                $error = 'Failed to add user.';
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
    <title>Add User - Admin - E-Learning System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fa; }
        .form-container { background: #fff; border-radius: 20px; box-shadow: 0 8px 24px rgba(0,0,0,0.08); padding: 2rem; }
        .btn-back { background: #e2e8f0; color: #333; border-radius: 10px; }
        .btn-back:hover { background: #cbd5e1; }
        .btn-save { background: linear-gradient(45deg, #667eea, #764ba2); color: #fff; border: none; border-radius: 10px; }
        .btn-save:hover { background: linear-gradient(45deg, #764ba2, #667eea); }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="form-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary"><i class="fas fa-user-plus me-2"></i>Add New User</h2>
                <a href="dashboard.php" class="btn btn-back"><i class="fas fa-arrow-left me-1"></i>Back</a>
            </div>
            <?php if ($error): ?>
                <div class="alert alert-danger"> <?= htmlspecialchars($error) ?> </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"> <?= htmlspecialchars($success) ?> </div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">ID Number *</label>
                        <input type="text" name="id_number" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">User ID *</label>
                        <input type="text" name="user_id" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password *</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Start Date *</label>
                        <input type="date" name="date_s" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">End Date *</label>
                        <input type="date" name="date_e" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Subscription Period</label>
                        <input type="text" name="period" class="form-control">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-save"><i class="fas fa-save me-1"></i>Save User</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html> 