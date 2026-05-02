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
    $title = trim($_POST['title']);
    $subject = trim($_POST['subject']);
    $description = trim($_POST['description']);

    if (empty($title) || empty($subject)) {
        $error = 'Please fill in all required fields.';
    } else {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare('INSERT INTO courses (title, subject, description) VALUES (?, ?, ?)');
        if ($stmt->execute([$title, $subject, $description])) {
            $success = 'Course added successfully!';
        } else {
            $error = 'Failed to add course.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course - Admin - E-Learning System</title>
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
                <h2 class="fw-bold text-primary"><i class="fas fa-plus me-2"></i>Add New Course</h2>
                <a href="manage_courses.php" class="btn btn-back"><i class="fas fa-arrow-left me-1"></i>Back</a>
            </div>
            <?php if ($error): ?>
                <div class="alert alert-danger"> <?= htmlspecialchars($error) ?> </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"> <?= htmlspecialchars($success) ?> </div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Course Title *</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Subject *</label>
                    <input type="text" name="subject" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-save"><i class="fas fa-save me-1"></i>Save Course</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html> 