<?php
require_once __DIR__ . '/config.php';
$user_id = require_auth($pdo);
$data = json_input();
$course_id = intval($data['course_id'] ?? 0);
if ($course_id <= 0) json_response(["error" => "course_id is required"], 422);

try {
    // ensure course exists
    $c = $pdo->prepare("SELECT id FROM courses WHERE id = ?");
    $c->execute([$course_id]);
    if (!$c->fetch()) json_response(["error" => "Course not found"], 404);

    // insert enrollment
    $stmt = $pdo->prepare("INSERT INTO enrollments (user_id, course_id, progress) VALUES (?, ?, 0)");
    $stmt->execute([$user_id, $course_id]);

    // increment enrolled count
    $pdo->prepare("UPDATE courses SET enrolled = enrolled + 1 WHERE id = ?")->execute([$course_id]);

    json_response(["message" => "Enrolled successfully"]);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) { // unique constraint
        json_response(["error" => "Already enrolled"], 409);
    }
    json_response(["error" => "Enrollment failed", "details" => $e->getMessage()], 500);
}
