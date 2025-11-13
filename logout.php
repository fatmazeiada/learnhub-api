<?php
require_once __DIR__ . '/config.php';
$token = bearer_token();
if ($token) {
    $stmt = $pdo->prepare("DELETE FROM tokens WHERE token = ?");
    $stmt->execute([$token]);
}
json_response(["message" => "Logged out"]);
