<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: manage_courses.php');
    exit();
}

$pdo = getDBConnection();
$chapter_id = intval($_GET['id']);
$error = '';
$success = '';

$stmt = $pdo->prepare('SELECT * FROM chapters WHERE id = ?');
$stmt->execute([$chapter_id]);
$chapter = $stmt->fetch();
if (!$chapter) {
    header('Location: manage_courses.php');
    exit();
}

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
        $update = $pdo->prepare('UPDATE chapters SET title=?, synopsis=?, video_url=?, content=?, chapter_order=? WHERE id=?');
        if ($update->execute([$title, $synopsis, $video_url, $content, $chapter_order, $chapter_id])) {
            $success = 'Chapter updated successfully!';
            // Refresh chapter data
            $stmt = $pdo->prepare('SELECT * FROM chapters WHERE id = ?');
            $stmt->execute([$chapter_id]);
            $chapter = $stmt->fetch();
        } else {
            $error = 'Failed to update chapter.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Chapter - Admin - E-Learning System</title>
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
                <h2 class="fw-bold text-primary"><i class="fas fa-edit me-2"></i>Edit Chapter</h2>
                <a href="manage_chapters.php?course_id=<?= $chapter['course_id'] ?>" class="btn btn-back"><i class="fas fa-arrow-left me-1"></i>Back</a>
            </div>
            <?php if ($error): ?>
                <div class="alert alert-danger"> <?= htmlspecialchars($error) ?> </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"> <?= htmlspecialchars($success) ?> </div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Chapter Title *</label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars(isset($chapter['title']) ? $chapter['title'] : '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Synopsis *</label>
                    <textarea name="synopsis" class="form-control" rows="3" required><?= htmlspecialchars(isset($chapter['synopsis']) ? $chapter['synopsis'] : '') ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Video URL (YouTube)</label>
                    <input type="url" name="video_url" class="form-control" value="<?= htmlspecialchars(isset($chapter['video_url']) ? $chapter['video_url'] : '') ?>" placeholder="https://www.youtube.com/embed/...">
                </div>
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control" rows="5"><?= htmlspecialchars(isset($chapter['content']) ? $chapter['content'] : '') ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Chapter Order</label>
                    <input type="number" name="chapter_order" class="form-control" value="<?= htmlspecialchars(isset($chapter['chapter_order']) ? $chapter['chapter_order'] : '1') ?>" min="1">
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-save"><i class="fas fa-save me-1"></i>Update Chapter</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html> 