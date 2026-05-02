<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$pdo = getDBConnection();
$user_id = $_SESSION['user_id'];

// Fetch user's enrolled courses and progress
$stmt = $pdo->prepare('
    SELECT c.*, 
           COUNT(ch.id) as total_chapters,
           (SELECT COUNT(*) FROM user_progress WHERE user_id = ? AND chapter_id IN (SELECT id FROM chapters WHERE course_id = c.id)) as completed_chapters
    FROM courses c
    LEFT JOIN chapters ch ON c.id = ch.course_id
    GROUP BY c.id
    ORDER BY c.created_at DESC
');
$stmt->execute([$user_id]);
$courses = $stmt->fetchAll();

// Calculate overall progress
$total_courses = count($courses);
$total_chapters = 0;
$completed_chapters = 0;

foreach ($courses as $course) {
    $total_chapters += $course['total_chapters'];
    $completed_chapters += $course['completed_chapters'];
}

$overall_progress = $total_chapters > 0 ? round(($completed_chapters / $total_chapters) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Progress - E-Learning System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .progress-container { 
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            margin-top: 2rem;
        }
        .progress-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            border: none;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        .progress-card:hover {
            transform: translateY(-3px);
        }
        .progress-header {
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
        .stats-card {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .progress-bar-custom {
            height: 10px;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.3);
        }
        .progress-bar-custom .progress-bar {
            background: #fff;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="progress-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary">
                    <i class="fas fa-chart-line me-2"></i>My Learning Progress
                </h2>
                <a href="dashboard.php" class="btn btn-back">
                    <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>

            <!-- Overall Statistics -->
            <div class="stats-card">
                <div class="row text-center">
                    <div class="col-md-3">
                        <h3 class="fw-bold"><?= $total_courses ?></h3>
                        <p class="mb-0">Total Courses</p>
                    </div>
                    <div class="col-md-3">
                        <h3 class="fw-bold"><?= $total_chapters ?></h3>
                        <p class="mb-0">Total Chapters</p>
                    </div>
                    <div class="col-md-3">
                        <h3 class="fw-bold"><?= $completed_chapters ?></h3>
                        <p class="mb-0">Completed</p>
                    </div>
                    <div class="col-md-3">
                        <h3 class="fw-bold"><?= $overall_progress ?>%</h3>
                        <p class="mb-0">Overall Progress</p>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress progress-bar-custom">
                        <div class="progress-bar" style="width: <?= $overall_progress ?>%"></div>
                    </div>
                </div>
            </div>

            <!-- Course Progress -->
            <h4 class="fw-bold text-primary mb-3">
                <i class="fas fa-book me-2"></i>Course Progress
            </h4>

            <?php if (empty($courses)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No courses available yet</h4>
                    <p class="text-muted">Start learning to see your progress!</p>
                </div>
            <?php else: ?>
                <?php foreach ($courses as $course): ?>
                    <?php 
                    $course_progress = $course['total_chapters'] > 0 ? 
                        round(($course['completed_chapters'] / $course['total_chapters']) * 100, 1) : 0;
                    ?>
                    <div class="progress-card">
                        <div class="progress-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="fw-bold mb-1"><?= htmlspecialchars(isset($course['title']) ? $course['title'] : '') ?></h5>
                                    <p class="mb-0 opacity-75"><?= htmlspecialchars(isset($course['subject']) ? $course['subject'] : '') ?></p>
                                </div>
                                <div class="text-end">
                                    <h4 class="fw-bold mb-0"><?= $course_progress ?>%</h4>
                                    <small class="opacity-75">
                                        <?= $course['completed_chapters'] ?>/<?= $course['total_chapters'] ?> chapters
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <p class="text-muted mb-3">
                                        <?= htmlspecialchars(isset($course['description']) ? substr($course['description'], 0, 150) : '') ?>
                                        <?= isset($course['description']) && strlen($course['description']) > 150 ? '...' : '' ?>
                                    </p>
                                    <div class="progress mb-3" style="height: 8px;">
                                        <div class="progress-bar bg-primary" style="width: <?= $course_progress ?>%"></div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-end">
                                    <a href="view_course.php?course_id=<?= isset($course['id']) ? $course['id'] : '' ?>" 
                                       class="btn btn-primary">
                                        <i class="fas fa-play me-1"></i>Continue Learning
                                    </a>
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