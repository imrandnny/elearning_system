<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['course_id'])) {
    header('Location: manage_courses.php');
    exit();
}

$pdo = getDBConnection();
$course_id = intval($_GET['course_id']);

// Fetch course details
$stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ?');
$stmt->execute([$course_id]);
$course = $stmt->fetch();
if (!$course) {
    header('Location: manage_courses.php');
    exit();
}

// Fetch chapters for this course
$stmt = $pdo->prepare('SELECT * FROM chapters WHERE course_id = ? ORDER BY chapter_order ASC');
$stmt->execute([$course_id]);
$chapters = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Chapters - Admin - E-Learning System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fa; }
        .dashboard-container { background: #fff; border-radius: 20px; box-shadow: 0 8px 24px rgba(0,0,0,0.08); padding: 2rem; }
        .btn-add { background: linear-gradient(45deg, #667eea, #764ba2); color: #fff; border: none; border-radius: 10px; }
        .btn-add:hover { background: linear-gradient(45deg, #764ba2, #667eea); }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="dashboard-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary"><i class="fas fa-list me-2"></i>Manage Chapters</h2>
                <div>
                    <a href="add_chapter.php?course_id=<?= $course_id ?>" class="btn btn-add me-2"><i class="fas fa-plus me-1"></i>Add Chapter</a>
                    <a href="manage_courses.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
                </div>
            </div>
            <h4 class="mb-3">Course: <?= htmlspecialchars(isset($course['title']) ? $course['title'] : 'Course') ?></h4>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Synopsis</th>
                            <th>Video URL</th>
                            <th>Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($chapters as $i => $chapter): ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td><?= htmlspecialchars(isset($chapter['title']) ? $chapter['title'] : '') ?></td>
                            <td><?= htmlspecialchars(isset($chapter['synopsis']) ? $chapter['synopsis'] : '') ?></td>
                            <td><?= htmlspecialchars(isset($chapter['video_url']) ? $chapter['video_url'] : '') ?></td>
                            <td><?= htmlspecialchars(isset($chapter['chapter_order']) ? $chapter['chapter_order'] : '') ?></td>
                            <td>
                                <a href="edit_chapter.php?id=<?= isset($chapter['id']) ? $chapter['id'] : '' ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
 