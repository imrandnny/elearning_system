<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$pdo = getDBConnection();

// Fetch all available courses
$stmt = $pdo->query('SELECT * FROM courses ORDER BY created_at DESC');
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - E-Learning System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .dashboard-container { 
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            margin-top: 2rem;
        }
        .course-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            overflow: hidden;
        }
        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        .course-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }
        .btn-view {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: #fff;
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            color: #fff;
        }
        .welcome-section {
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
        <!-- Welcome Section -->
        <div class="welcome-section text-center">
            <h1 class="display-5 fw-bold mb-3">
                <i class="fas fa-graduation-cap me-3"></i>
                Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!
            </h1>
            <p class="lead mb-0">Explore your available courses and start learning today.</p>
        </div>

        <div class="dashboard-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary">
                    <i class="fas fa-book-open me-2"></i>
                    Available Courses
                </h2>
                <div>
                    <a href="my_progress.php" class="btn btn-outline-primary me-2">
                        <i class="fas fa-chart-line me-1"></i>My Progress
                    </a>
                    <a href="bookmarks.php" class="btn btn-outline-warning me-2">
                        <i class="fas fa-bookmark me-1"></i>Bookmarks
                    </a>
                    <a href="profile.php" class="btn btn-outline-info me-2">
                        <i class="fas fa-user me-1"></i>Profile
                    </a>
                    <a href="logout.php" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </div>
            </div>

            <?php if (empty($courses)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-book fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No courses available yet</h4>
                    <p class="text-muted">Check back later for new courses!</p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($courses as $course): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="course-card h-100">
                                <div class="course-header">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <i class="fas fa-graduation-cap fa-2x mb-3"></i>
                                            <h5 class="fw-bold mb-2"><?= htmlspecialchars(isset($course['title']) ? $course['title'] : '') ?></h5>
                                            <span class="badge bg-light text-dark"><?= htmlspecialchars(isset($course['subject']) ? $course['subject'] : '') ?></span>
                                        </div>
                                        <a href="bookmarks.php?action=add&course_id=<?= isset($course['id']) ? $course['id'] : '' ?>" 
                                           class="btn btn-sm btn-outline-light" 
                                           title="Add to Bookmarks">
                                            <i class="fas fa-bookmark"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <p class="card-text text-muted flex-grow-1">
                                        <?= htmlspecialchars(isset($course['description']) ? substr($course['description'], 0, 100) : '') ?>
                                        <?= isset($course['description']) && strlen($course['description']) > 100 ? '...' : '' ?>
                                    </p>
                                    <div class="mt-auto">
                                        <a href="view_course.php?course_id=<?= isset($course['id']) ? $course['id'] : '' ?>" class="btn btn-view w-100">
                                            <i class="fas fa-play me-2"></i>Start Learning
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