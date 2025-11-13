<?php
require_once __DIR__ . '/config.php';
$data = json_input();
$name = trim($data['name'] ?? '');
$email = strtolower(trim($data['email'] ?? ''));
$message = trim($data['message'] ?? '');

if (!$name || !$email || !$message) {
    json_response(["error" => "Name, email, message are required"], 422);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(["error" => "Invalid email"], 422);
}

try {
    $stmt = $pdo->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $message]);
    json_response(["message" => "Message received"]);
} catch (Exception $e) {
    json_response(["error" => "Failed to save message", "details" => $e->getMessage()], 500);
}
