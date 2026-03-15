<?php
require_once 'config.php';

try {
    $pdo = getDB();

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) DEFAULT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            token VARCHAR(64),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Add name column if table already existed without it
    try {
        $pdo->exec("ALTER TABLE users ADD COLUMN name VARCHAR(100) DEFAULT NULL AFTER id");
    } catch (Exception $e) { /* already exists */ }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS intentions_log (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            intention_id VARCHAR(100) NOT NULL,
            note TEXT,
            score INT NOT NULL DEFAULT 1,
            logged_at DATETIME NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            UNIQUE KEY uniq_entry (user_id, intention_id, logged_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Add score column if table already existed without it
    try {
        $pdo->exec("ALTER TABLE intentions_log ADD COLUMN score INT NOT NULL DEFAULT 1");
    } catch (Exception $e) { /* already exists */ }

    // Add unique constraint if table already existed without it
    try {
        $pdo->exec("ALTER TABLE intentions_log ADD UNIQUE KEY uniq_entry (user_id, intention_id, logged_at)");
    } catch (Exception $e) { /* already exists */ }

    // Remove duplicate rows keeping the first occurrence
    $pdo->exec("
        DELETE t1 FROM intentions_log t1
        INNER JOIN intentions_log t2
        WHERE t1.id > t2.id
          AND t1.user_id = t2.user_id
          AND t1.intention_id = t2.intention_id
          AND t1.logged_at = t2.logged_at
    ");

    jsonResponse(['success' => true, 'message' => 'تم إنشاء الجداول بنجاح']);
} catch (Exception $e) {
    jsonResponse(['error' => $e->getMessage()], 500);
}
