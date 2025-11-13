<?php
require_once __DIR__ . '/config.php';
$user_id = require_auth($pdo);

try {
    $stmt = $pdo->prepare("
        SELECT e.course_id, e.progress, e.enrolled_at, c.title, c.category, c.instructor, c.duration_weeks, c.level
        FROM enrollments e
        JOIN courses c ON c.id = e.course_id
        WHERE e.user_id = ?
        ORDER BY e.enrolled_at DESC
    ");
    $stmt->execute([$user_id]);
    $rows = $stmt->fetchAll();
    json_response(["enrollments" => $rows]);
} catch (Exception $e) {
    json_response(["error" => "Failed to load enrollments", "details" => $e->getMessage()], 500);
}
