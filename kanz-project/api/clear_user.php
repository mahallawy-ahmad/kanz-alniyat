<?php
require_once 'config.php';

$email = 'ahmad.mahallawy@hotmail.com';

try {
    $pdo = getDB();

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        jsonResponse(['error' => 'المستخدم غير موجود'], 404);
    }

    $stmt = $pdo->prepare('DELETE FROM intentions_log WHERE user_id = ?');
    $stmt->execute([$user['id']]);
    $deleted = $stmt->rowCount();

    jsonResponse(['success' => true, 'deleted' => $deleted, 'message' => "تم مسح $deleted سجل للمستخدم $email"]);
} catch (Exception $e) {
    jsonResponse(['error' => $e->getMessage()], 500);
}
