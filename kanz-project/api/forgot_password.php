<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);

$body  = json_decode(file_get_contents('php://input'), true);
$email = trim($body['email'] ?? '');

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL))
    jsonResponse(['error' => 'البريد الإلكتروني غير صحيح'], 400);

try {
    $pdo = getDB();

    // Ensure reset_tokens table exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS reset_tokens (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL,
        token VARCHAR(64) NOT NULL,
        expires_at DATETIME NOT NULL,
        used TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_token (token),
        INDEX idx_email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Check if email exists (don't reveal if it doesn't)
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if (!$stmt->fetch()) {
        // Return success even if email not found (security best practice)
        jsonResponse(['success' => true]);
    }

    // Clean old tokens for this email
    $pdo->prepare('DELETE FROM reset_tokens WHERE email = ? OR expires_at < NOW()')->execute([$email]);

    // Generate token valid for 30 minutes
    $token   = bin2hex(random_bytes(32));
    $expires = gmdate('Y-m-d H:i:s', time() + 1800);
    $pdo->prepare('INSERT INTO reset_tokens (email, token, expires_at) VALUES (?, ?, ?)')->execute([$email, $token, $expires]);

    // Build reset link
    $resetLink = 'https://kanz.innoahmad.net/reset-password.html?token=' . $token;

    // Send email via PHP mail()
    $subject = '=?UTF-8?B?' . base64_encode('كنز النيات — إعادة تعيين كلمة المرور') . '?=';
    $message = "السلام عليكم،\n\nطلبت إعادة تعيين كلمة المرور لحساب كنز النيات.\n\nانقر على الرابط التالي لإعادة التعيين (صالح لمدة 30 دقيقة):\n\n$resetLink\n\nإذا لم تطلب ذلك، تجاهل هذه الرسالة.\n\nفريق كنز النيات";
    $headers  = "From: noreply@kanz.innoahmad.net\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $headers .= "Content-Transfer-Encoding: base64\r\n";

    mail($email, $subject, base64_encode($message), $headers,
         '-f noreply@kanz.innoahmad.net');

    jsonResponse(['success' => true]);
} catch (Exception $e) {
    jsonResponse(['error' => 'خطأ في السيرفر'], 500);
}
