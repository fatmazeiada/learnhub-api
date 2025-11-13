<?php
require_once __DIR__ . '/config.php';
$user_id = require_auth($pdo);
$stmt = $pdo->prepare("SELECT id, name, email, role, created_at FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
json_response(["user" => $user]);
