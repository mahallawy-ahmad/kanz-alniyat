<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);

$body = json_decode(file_get_contents('php://input'), true);
$email    = trim($body['email'] ?? '');
$password = $body['password'] ?? '';
$name     = trim($body['name'] ?? '');

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL))
    jsonResponse(['error' => 'البريد الإلكتروني غير صحيح'], 400);

if (strlen($password) < 6)
    jsonResponse(['error' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل'], 400);

if (!$name)
    jsonResponse(['error' => 'الاسم مطلوب'], 400);

try {
    $pdo = getDB();

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) jsonResponse(['error' => 'البريد الإلكتروني مسجّل مسبقاً'], 409);

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $token = bin2hex(random_bytes(32));

    $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, token) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, $email, $hash, $token]);

    jsonResponse(['success' => true, 'token' => $token, 'email' => $email, 'name' => $name]);
} catch (Exception $e) {
    jsonResponse(['error' => 'خطأ في السيرفر'], 500);
}
