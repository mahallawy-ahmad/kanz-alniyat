<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);

$body = json_decode(file_get_contents('php://input'), true);
$email = trim($body['email'] ?? '');
$password = $body['password'] ?? '';

if (!$email || !$password) jsonResponse(['error' => 'أدخل البريد وكلمة المرور'], 400);

try {
    $pdo = getDB();

    $stmt = $pdo->prepare('SELECT id, name, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password_hash']))
        jsonResponse(['error' => 'بيانات غير صحيحة'], 401);

    $token = bin2hex(random_bytes(32));
    $pdo->prepare('UPDATE users SET token = ? WHERE id = ?')->execute([$token, $user['id']]);

    jsonResponse(['success' => true, 'token' => $token, 'email' => $email, 'name' => $user['name'] ?? '']);
} catch (Exception $e) {
    jsonResponse(['error' => 'خطأ في السيرفر'], 500);
}
