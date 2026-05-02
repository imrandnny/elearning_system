<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$pdo = getDBConnection();
$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Handle bookmark actions
if (isset($_GET['action']) && isset($_GET['course_id'])) {
    $action = $_GET['action'];
    $course_id = intval($_GET['course_id']);
    
    if ($action == 'add') {
        // Check if already bookmarked
        $check_stmt = $pdo->prepare('SELECT * FROM user_bookmarks WHERE user_id = ? AND course_id = ?');
        $check_stmt->execute([$user_id, $course_id]);
        
        if (!$check_stmt->fetch()) {
            $stmt = $pdo->prepare('INSERT INTO user_bookmarks (user_id, course_id, created_at) VALUES (?, ?, NOW())');
            if ($stmt->execute([$user_id, $course_id])) {
                $message = 'Course added to bookmarks!';
            } else {
                $error = 'Failed to add bookmark.';
            }
        } else {
            $error = 'Course is already bookmarked.';
        }
    } elseif ($action == 'remove') {
        $stmt = $pdo->prepare('DELETE FROM user_bookmarks WHERE user_id = ? AND course_id = ?');
        if ($stmt->execute([$user_id, $course_id])) {
            $message = 'Bookmark removed!';
        } else {
            $error = 'Failed to remove bookmark.';
        }
    }
}

// Fetch user's bookmarked courses
$stmt = $pdo->prepare('
    SELECT c.*, ub.created_at as bookmarked_at
    FROM user_bookmarks ub
    JOIN courses c ON ub.course_id = c.id
    WHERE ub.user_id = ?
    ORDER BY ub.created_at DESC
');
$stmt->execute([$user_id]);
$bookmarks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookmarks - E-Learning System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .bookmarks-container { 
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            margin-top: 2rem;
        }
        .bookmark-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            border: none;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        .bookmark-card:hover {
            transform: translateY(-3px);
        }
        .bookmark-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 1.5rem;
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
        .btn-remove {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 5px 10px;
            font-size: 0.8rem;
        }
        .btn-remove:hover {
            background: #c82333;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="bookmarks-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary">
                    <i class="fas fa-bookmark me-2"></i>My Bookmarks
                </h2>
                <a href="dashboard.php" class="btn btn-back">
                    <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (empty($bookmarks)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-bookmark fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No bookmarks yet</h4>
                    <p class="text-muted">Bookmark your favorite courses to access them quickly!</p>
                    <a href="dashboard.php" class="btn btn-primary">
                        <i class="fas fa-book me-1"></i>Browse Courses
                    </a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($bookmarks as $bookmark): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="bookmark-card h-100">
                                <div class="bookmark-header">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <i class="fas fa-graduation-cap fa-2x mb-3"></i>
                                            <h5 class="fw-bold mb-2"><?= htmlspecialchars(isset($bookmark['title']) ? $bookmark['title'] : '') ?></h5>
                                            <span class="badge bg-light text-dark"><?= htmlspecialchars(isset($bookmark['subject']) ? $bookmark['subject'] : '') ?></span>
                                        </div>
                                        <a href="bookmarks.php?action=remove&course_id=<?= isset($bookmark['id']) ? $bookmark['id'] : '' ?>" 
                                           class="btn btn-remove" 
                                           onclick="return confirm('Remove this bookmark?')">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <p class="card-text text-muted flex-grow-1">
                                        <?= htmlspecialchars(isset($bookmark['description']) ? substr($bookmark['description'], 0, 100) : '') ?>
                                        <?= isset($bookmark['description']) && strlen($bookmark['description']) > 100 ? '...' : '' ?>
                                    </p>
                                    <div class="mt-auto">
                                        <small class="text-muted d-block mb-2">
                                            <i class="fas fa-clock me-1"></i>
                                            Bookmarked: <?= date('M j, Y', strtotime($bookmark['bookmarked_at'])) ?>
                                        </small>
                                        <a href="view_course.php?course_id=<?= isset($bookmark['id']) ? $bookmark['id'] : '' ?>" 
                                           class="btn btn-primary w-100">
                                            <i class="fas fa-play me-1"></i>Start Learning
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 