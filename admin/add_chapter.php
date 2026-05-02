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

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $synopsis = trim($_POST['synopsis']);
    $video_url = trim($_POST['video_url']);
    $content = trim($_POST['content']);
    $chapter_order = intval($_POST['chapter_order']);

    if (empty($title) || empty($synopsis) || empty($video_url)) {
        $error = 'Please fill in all required fields (Title, Synopsis, and Video URL).';
    } elseif (!filter_var($video_url, FILTER_VALIDATE_URL)) {
        $error = 'Please enter a valid YouTube embed URL.';
    } elseif (strpos($video_url, 'youtube.com/embed/') === false) {
        $error = 'Please use YouTube embed URL format: https://www.youtube.com/embed/VIDEO_ID';
    } else {
        $stmt = $pdo->prepare('INSERT INTO chapters (course_id, title, synopsis, video_url, content, chapter_order) VALUES (?, ?, ?, ?, ?, ?)');
        if ($stmt->execute([$course_id, $title, $synopsis, $video_url, $content, $chapter_order])) {
            $success = 'Chapter added successfully!';
        } else {
            $error = 'Failed to add chapter.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Chapter - Admin - E-Learning System</title>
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
                <h2 class="fw-bold text-primary"><i class="fas fa-plus me-2"></i>Add New Chapter</h2>
                <a href="manage_chapters.php?course_id=<?= $course_id ?>" class="btn btn-back"><i class="fas fa-arrow-left me-1"></i>Back</a>
            </div>
            <h4 class="mb-3">Course: <?= htmlspecialchars($course['title']) ?></h4>
            <?php if ($error): ?>
                <div class="alert alert-danger"> <?= htmlspecialchars($error) ?> </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"> <?= htmlspecialchars($success) ?> </div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Chapter Title *</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Synopsis *</label>
                    <textarea name="synopsis" class="form-control" rows="4" required 
                              placeholder="Provide a comprehensive overview of what this chapter will cover..."></textarea>
                    <small class="text-muted">Give students a clear understanding of what they will learn in this chapter.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Video URL (YouTube) *</label>
                    <input type="url" name="video_url" class="form-control" 
                           placeholder="https://www.youtube.com/embed/VIDEO_ID" required>
                    <small class="text-muted">
                        <strong>How to get YouTube embed URL:</strong><br>
                        1. Upload your video to YouTube<br>
                        2. Click "Share" → "Embed"<br>
                        3. Copy the URL from the iframe src attribute<br>
                        4. Example: https://www.youtube.com/embed/dQw4w9WgXcQ
                    </small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Additional Content</label>
                    <textarea name="content" class="form-control" rows="6" 
                              placeholder="Add supplementary materials, notes, or additional explanations..."></textarea>
                    <small class="text-muted">Optional: Add text content, links, or additional resources to complement the video.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Chapter Order</label>
                    <input type="number" name="chapter_order" class="form-control" value="1" min="1">
                    <small class="text-muted">The sequence in which this chapter should appear in the course.</small>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-save"><i class="fas fa-save me-1"></i>Save Chapter</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html> 