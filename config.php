<?php
// ===== LearnHub API: config.php =====
// Update these constants with your hosting DB credentials.
const DB_HOST = 'localhost';
const DB_NAME = 'learnhub';
const DB_USER = 'root';
const DB_PASS = '';

// Set allowed origin for CORS (change to your frontend domain in production)
const ALLOWED_ORIGIN = '*';

date_default_timezone_set('Africa/Cairo');

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: " . ALLOWED_ORIGIN);
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed", "details" => $e->getMessage()]);
    exit;
}

function json_input() {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function json_response($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

function bearer_token() {
    $headers = getallheaders();
    if (!$headers) $headers = [];
    $auth = '';
    foreach ($headers as $k => $v) {
        if (strtolower($k) === 'authorization') { $auth = $v; break; }
    }
    if (strpos($auth, 'Bearer ') === 0) {
        return substr($auth, 7);
    }
    return null;
}

function create_token(PDO $pdo, $user_id, $ttl_days = 7) {
    $token = bin2hex(random_bytes(32));
    $expires_at = (new DateTime("+{$ttl_days} days"))->format('Y-m-d H:i:s');
    $stmt = $pdo->prepare("INSERT INTO tokens (user_id, token, expires_at, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$user_id, $token, $expires_at]);
    return $token;
}

function require_auth(PDO $pdo) {
    $token = bearer_token();
    if (!$token) json_response(["error" => "Missing token"], 401);
    $stmt = $pdo->prepare("SELECT user_id FROM tokens WHERE token = ? AND expires_at > NOW()");
    $stmt->execute([$token]);
    $row = $stmt->fetch();
    if (!$row) json_response(["error" => "Invalid or expired token"], 401);
    return intval($row['user_id']);
}
