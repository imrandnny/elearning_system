<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $chapter_id = intval($_POST['chapter_id']);
    $note_text = trim($_POST['note_text']);
    $course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
    
    $pdo = getDBConnection();
    
    if (empty($note_text)) {
        // Delete note if empty
        $stmt = $pdo->prepare('DELETE FROM user_notes WHERE user_id = ? AND chapter_id = ?');
        $stmt->execute([$user_id, $chapter_id]);
    } else {
        // Check if note exists
        $check_stmt = $pdo->prepare('SELECT * FROM user_notes WHERE user_id = ? AND chapter_id = ?');
        $check_stmt->execute([$user_id, $chapter_id]);
        $existing_note = $check_stmt->fetch();
        
        if ($existing_note) {
            // Update existing note
            $stmt = $pdo->prepare('UPDATE user_notes SET note_text = ?, updated_at = NOW() WHERE user_id = ? AND chapter_id = ?');
            $stmt->execute([$note_text, $user_id, $chapter_id]);
        } else {
            // Insert new note
            $stmt = $pdo->prepare('INSERT INTO user_notes (user_id, chapter_id, note_text) VALUES (?, ?, ?)');
            $stmt->execute([$user_id, $chapter_id, $note_text]);
        }
    }
}

// Redirect back to course view
if ($course_id > 0) {
    header("Location: view_course.php?course_id=$course_id");
} else {
    header('Location: dashboard.php');
}
exit();
?> 