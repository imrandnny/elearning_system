<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$pdo = getDBConnection();

// Handle delete user
if (isset($_GET['delete_user'])) {
    $delete_id = intval($_GET['delete_user']);
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$delete_id]);
    header('Location: dashboard.php');
    exit();
}

// Fetch all users
$stmt = $pdo->query('SELECT * FROM users ORDER BY created_at DESC');
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - E-Learning System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fa; }
        .dashboard-container { background: #fff; border-radius: 20px; box-shadow: 0 8px 24px rgba(0,0,0,0.08); padding: 2rem; }
        .table thead { background: #667eea; color: #fff; }
        .btn-add { background: linear-gradient(45deg, #667eea, #764ba2); color: #fff; border: none; border-radius: 10px; }
        .btn-add:hover { background: linear-gradient(45deg, #764ba2, #667eea); }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="dashboard-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary"><i class="fas fa-user-shield me-2"></i>Admin Dashboard</h2>
                <div>
                    <a href="add_user.php" class="btn btn-add me-2"><i class="fas fa-user-plus me-1"></i>Add User</a>
                    <a href="manage_courses.php" class="btn btn-outline-primary me-2"><i class="fas fa-book me-1"></i>Manage Courses</a>
                    <a href="logout.php" class="btn btn-outline-danger"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
                </div>
            </div>
            <h4 class="mb-3">User Management</h4>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>User ID</th>
                            <th>ID Number</th>
                            <th>Address</th>
                            <th>Date of Birth</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Period</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $i => $user): ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td><?= htmlspecialchars(isset($user['full_name']) ? $user['full_name'] : '') ?></td>
                            <td><?= htmlspecialchars(isset($user['user_id']) ? $user['user_id'] : '') ?></td>
                            <td><?= htmlspecialchars(isset($user['id_number']) ? $user['id_number'] : '') ?></td>
                            <td><?= htmlspecialchars(isset($user['address']) ? $user['address'] : '') ?></td>
                            <td><?= htmlspecialchars(isset($user['date_of_birth']) ? $user['date_of_birth'] : '') ?></td>
                            <td><?= htmlspecialchars(isset($user['date_s']) ? $user['date_s'] : '') ?></td>
                            <td><?= htmlspecialchars(isset($user['date_e']) ? $user['date_e'] : '') ?></td>
                            <td><?= htmlspecialchars(isset($user['period']) ? $user['period'] : '') ?></td>
                            <td>
                                <a href="edit_user.php?id=<?= isset($user['id']) ? $user['id'] : '' ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <a href="dashboard.php?delete_user=<?= isset($user['id']) ? $user['id'] : '' ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html> 