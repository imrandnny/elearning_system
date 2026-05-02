<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['course_id'])) {
    header('Location: dashboard.php');
    exit();
}

$pdo = getDBConnection();
$course_id = intval($_GET['course_id']);

// Fetch course details
$stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ?');
$stmt->execute([$course_id]);
$course = $stmt->fetch();
if (!$course) {
    header('Location: dashboard.php');
    exit();
}

// Fetch chapters for this course
$stmt = $pdo->prepare('
    SELECT ch.*, un.note_text as user_note 
    FROM chapters ch 
    LEFT JOIN user_notes un ON ch.id = un.chapter_id AND un.user_id = ?
    WHERE ch.course_id = ? 
    ORDER BY ch.chapter_order ASC
');
$stmt->execute([$_SESSION['user_id'], $course_id]);
$chapters = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(isset($course['title']) ? $course['title'] : 'Course') ?> - E-Learning System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .course-container { 
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            margin-top: 2rem;
        }
        .chapter-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        .chapter-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        .chapter-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 1.5rem;
        }
        .video-container {
            position: relative;
            width: 100%;
            height: 0;
            padding-bottom: 56.25%; /* 16:9 aspect ratio */
            margin-bottom: 1rem;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: 10px;
        }
        .btn-back {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: #fff;
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            color: #fff;
        }
        .course-info {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <!-- Course Info Section -->
        <div class="course-info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="display-6 fw-bold mb-2">
                        <i class="fas fa-book me-3"></i>
                        <?= htmlspecialchars(isset($course['title']) ? $course['title'] : 'Course') ?>
                    </h1>
                    <p class="lead mb-0"><?= htmlspecialchars(isset($course['description']) ? $course['description'] : '') ?></p>
                </div>
                <a href="dashboard.php" class="btn btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                </a>
            </div>
        </div>

        <div class="course-container">
            <h2 class="fw-bold text-primary mb-4">
                <i class="fas fa-list me-2"></i>
                Course Chapters
            </h2>

            <?php if (empty($chapters)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No chapters available yet</h4>
                    <p class="text-muted">Check back later for course content!</p>
                </div>
            <?php else: ?>
                <?php foreach ($chapters as $index => $chapter): ?>
                    <div class="chapter-card">
                        <div class="chapter-header">
                            <h3 class="fw-bold mb-2">
                                <i class="fas fa-play-circle me-2"></i>
                                Chapter <?= $index + 1 ?>: <?= htmlspecialchars(isset($chapter['title']) ? $chapter['title'] : 'Chapter') ?>
                            </h3>
                        </div>
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-lg-8">
                                    <h5 class="fw-bold text-primary mb-3">Synopsis</h5>
                                    <p class="text-muted mb-4"><?= nl2br(htmlspecialchars(isset($chapter['synopsis']) ? $chapter['synopsis'] : '')) ?></p>
                                    
                                    <?php if (!empty(isset($chapter['content']) ? $chapter['content'] : '')): ?>
                                        <h5 class="fw-bold text-primary mb-3">Content</h5>
                                        <div class="content-area">
                                            <?= isset($chapter['content']) ? $chapter['content'] : '' ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Notes Section -->
                                    <div class="mt-4">
                                        <h5 class="fw-bold text-primary mb-3">
                                            <i class="fas fa-sticky-note me-2"></i>My Notes
                                        </h5>
                                        <form method="POST" action="save_note.php" class="mb-3">
                                            <input type="hidden" name="chapter_id" value="<?= isset($chapter['id']) ? $chapter['id'] : '' ?>">
                                            <input type="hidden" name="course_id" value="<?= $course_id ?>">
                                            <div class="mb-3">
                                                <textarea name="note_text" class="form-control" rows="3" 
                                                          placeholder="Add your notes here..."><?= isset($chapter['user_note']) ? htmlspecialchars($chapter['user_note']) : '' ?></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-save me-1"></i>Save Note
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <?php if (!empty(isset($chapter['video_url']) ? $chapter['video_url'] : '')): ?>
                                        <h5 class="fw-bold text-primary mb-3">Video Tutorial</h5>
                                        <div class="video-container">
                                            <iframe 
                                                src="<?= htmlspecialchars(isset($chapter['video_url']) ? $chapter['video_url'] : '') ?>" 
                                                frameborder="0" 
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                                allowfullscreen>
                                            </iframe>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center py-4">
                                            <i class="fas fa-video fa-2x text-muted mb-2"></i>
                                            <p class="text-muted">No video available for this chapter</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 