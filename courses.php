<?php
require_once __DIR__ . '/config.php';

$q = isset($_GET['q']) ? strtolower(trim($_GET['q'])) : '';
$category = isset($_GET['category']) ? strtolower(trim($_GET['category'])) : '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    if ($id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        $course = $stmt->fetch();
        if (!$course) json_response(["error" => "Course not found"], 404);
        json_response(["course" => $course]);
    }

    $sql = "SELECT * FROM courses WHERE 1";
    $params = [];
    if ($q !== '') {
        $sql .= " AND (LOWER(title) LIKE ? OR LOWER(description) LIKE ? OR LOWER(instructor) LIKE ?)";
        $params[] = "%$q%"; $params[] = "%$q%"; $params[] = "%$q%";
    }
    if ($category !== '' && $category !== 'all') {
        $sql .= " AND LOWER(category) = ?";
        $params[] = $category;
    }
    $sql .= " ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $courses = $stmt->fetchAll();
    json_response(["courses" => $courses]);
} catch (Exception $e) {
    json_response(["error" => "Failed to load courses", "details" => $e->getMessage()], 500);
}
