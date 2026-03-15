<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);

$body     = json_decode(file_get_contents('php://input'), true);
$token    = trim($body['token'] ?? '');
$password = $body['password'] ?? '';

if (!$token)               jsonResponse(['error' => 'توكن مفقود'], 400);
if (strlen($password) < 6) jsonResponse(['error' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل'], 400);

try {
    $pdo = getDB();

    $stmt = $pdo->prepare('SELECT email FROM reset_tokens WHERE token = ? AND used = 0 AND expires_at > NOW()');
    $stmt->execute([$token]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) jsonResponse(['error' => 'الرابط غير صالح أو منتهي الصلاحية'], 400);

    $email = $row['email'];
    $hash  = password_hash($password, PASSWORD_DEFAULT);
    $newToken = bin2hex(random_bytes(32));

    $pdo->prepare('UPDATE users SET password_hash = ?, token = ? WHERE email = ?')->execute([$hash, $newToken, $email]);
    $pdo->prepare('UPDATE reset_tokens SET used = 1 WHERE token = ?')->execute([$token]);

    jsonResponse(['success' => true, 'message' => 'تم تغيير كلمة المرور بنجاح']);
} catch (Exception $e) {
    jsonResponse(['error' => 'خطأ في السيرفر'], 500);
}
