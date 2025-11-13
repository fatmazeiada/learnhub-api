<?php
require_once __DIR__ . '/config.php';
$user_id = require_auth($pdo);
$data = json_input();
$course_id = intval($data['course_id'] ?? 0);
$progress = intval($data['progress'] ?? -1);

if ($course_id <= 0 || $progress < 0 || $progress > 100) {
    json_response(["error" => "course_id and progress (0-100) are required"], 422);
}

try {
    $stmt = $pdo->prepare("UPDATE enrollments SET progress = ? WHERE user_id = ? AND course_id = ?");
    $stmt->execute([$progress, $user_id, $course_id]);
    if ($stmt->rowCount() === 0) {
        json_response(["error" => "Not enrolled in this course"], 404);
    }
    json_response(["message" => "Progress updated", "progress" => $progress]);
} catch (Exception $e) {
    json_response(["error" => "Failed to update progress", "details" => $e->getMessage()], 500);
}
