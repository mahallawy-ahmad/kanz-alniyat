<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);

$body = json_decode(file_get_contents('php://input'), true);
$token = trim($body['token'] ?? '');
$name  = trim($body['name'] ?? '');

if (!$token) jsonResponse(['error' => 'غير مصرح'], 401);
if (!$name)  jsonResponse(['error' => 'الاسم مطلوب'], 400);
if (mb_strlen($name) > 60) jsonResponse(['error' => 'الاسم طويل جداً'], 400);

try {
    $pdo = getDB();
    $stmt = $pdo->prepare('UPDATE users SET name = ? WHERE token = ?');
    $stmt->execute([$name, $token]);
    if ($stmt->rowCount() === 0) jsonResponse(['error' => 'توكن غير صالح'], 401);
    jsonResponse(['success' => true, 'name' => $name]);
} catch (Exception $e) {
    jsonResponse(['error' => 'خطأ في السيرفر'], 500);
}
