<?php
require_once __DIR__ . '/config.php';
$data = json_input();

$name = trim($data['name'] ?? '');
$email = strtolower(trim($data['email'] ?? ''));
$password = $data['password'] ?? '';

if (!$name || !$email || !$password) {
    json_response(["error" => "Name, email, and password are required"], 422);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(["error" => "Invalid email"], 422);
}

try {
    $exists = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $exists->execute([$email]);
    if ($exists->fetch()) {
        json_response(["error" => "User already exists"], 409);
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $hash]);
    $user_id = $pdo->lastInsertId();
    json_response(["message" => "Registered successfully", "user_id" => (int)$user_id], 201);
} catch (Exception $e) {
    json_response(["error" => "Registration failed", "details" => $e->getMessage()], 500);
}
