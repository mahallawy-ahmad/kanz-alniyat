<?php
require_once 'config.php';

$pdo = getDB();
$userId = authUser($pdo);

// GET — جلب السجل من السيرفر
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare('SELECT intention_id, note, score, logged_at FROM intentions_log WHERE user_id = ? ORDER BY logged_at ASC');
    $stmt->execute([$userId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    jsonResponse(['success' => true, 'log' => $rows]);
}

// POST — رفع السجل على السيرفر
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = json_decode(file_get_contents('php://input'), true);
    $entries = $body['log'] ?? [];

    if (!is_array($entries)) jsonResponse(['error' => 'بيانات غير صحيحة'], 400);

    $stmt = $pdo->prepare('
        INSERT INTO intentions_log (user_id, intention_id, note, score, logged_at)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE score = VALUES(score), note = VALUES(note)
    ');

    $pdo->beginTransaction();
    try {
        foreach ($entries as $entry) {
            $intentionId = $entry['intentionId'] ?? '';
            $note = $entry['note'] ?? null;
            $score = intval($entry['score'] ?? 1);
            if ($score < 1) $score = 1;
            $loggedAt = $entry['timestamp'] ?? date('Y-m-d H:i:s');

            if (!$intentionId) continue;

            // تحويل timestamp من milliseconds إلى datetime UTC
            if (is_numeric($loggedAt) && strlen((string)$loggedAt) > 10) {
                $loggedAt = gmdate('Y-m-d H:i:s', intval($loggedAt) / 1000);
            }

            $stmt->execute([$userId, $intentionId, $note, $score, $loggedAt]);
        }
        $pdo->commit();
        jsonResponse(['success' => true, 'synced' => count($entries)]);
    } catch (Exception $e) {
        $pdo->rollBack();
        jsonResponse(['error' => 'فشل الحفظ'], 500);
    }
}

jsonResponse(['error' => 'Method not allowed'], 405);
