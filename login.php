<?php
require_once __DIR__ . '/config.php';
$data = json_input();

$email = strtolower(trim($data['email'] ?? ''));
$password = $data['password'] ?? '';

if (!$email || !$password) {
    json_response(["error" => "Email and password are required"], 422);
}

try {
    $stmt = $pdo->prepare("SELECT id, name, email, role, password_hash FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password_hash'])) {
        json_response(["error" => "Invalid credentials"], 401);
    }
    $token = create_token($pdo, $user['id'], 7);
    json_response([
        "token" => $token,
        "user" => ["id" => (int)$user['id'], "name" => $user['name'], "email" => $user['email'], "role" => $user['role']]
    ]);
} catch (Exception $e) {
    json_response(["error" => "Login failed", "details" => $e->getMessage()], 500);
}
