<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);

$body       = json_decode(file_get_contents('php://input'), true);
$token      = trim($body['token']       ?? '');
$current    = $body['current_password'] ?? '';
$newPass    = $body['new_password']     ?? '';

if (!$token)              jsonResponse(['error' => 'غير مصرح'], 401);
if (!$current)            jsonResponse(['error' => 'أدخل كلمة المرور الحالية'], 400);
if (strlen($newPass) < 6) jsonResponse(['error' => 'كلمة المرور الجديدة يجب أن تكون 6 أحرف على الأقل'], 400);

try {
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE token = ?');
    $stmt->execute([$token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) jsonResponse(['error' => 'جلسة منتهية'], 401);

    if (!password_verify($current, $user['password_hash']))
        jsonResponse(['error' => 'كلمة المرور الحالية غير صحيحة'], 400);

    $newHash = password_hash($newPass, PASSWORD_DEFAULT);
    $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([$newHash, $user['id']]);
    jsonResponse(['success' => true]);
} catch (Exception $e) {
    jsonResponse(['error' => 'خطأ في السيرفر'], 500);
}
