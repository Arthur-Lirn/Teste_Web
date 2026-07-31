<?php
declare(strict_types=1);

function database(): PDO
{
    $path = getenv('DB_PATH') ?: '/data/arena.sqlite';
    $directory = dirname($path);
    if (!is_dir($directory)) {
        mkdir($directory, 0775, true);
    }

    $db = new PDO('sqlite:' . $path);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        email TEXT NOT NULL UNIQUE,
        password_hash TEXT NOT NULL,
        is_admin INTEGER NOT NULL DEFAULT 0,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )');

    $adminEmail = getenv('ADMIN_EMAIL') ?: 'admin@arenasports.local';
    $adminPassword = getenv('ADMIN_PASSWORD') ?: 'admin123456';
    $statement = $db->prepare('SELECT id FROM users WHERE email = ?');
    $statement->execute([$adminEmail]);
    if (!$statement->fetch()) {
        $insert = $db->prepare('INSERT INTO users (email, password_hash, is_admin) VALUES (?, ?, 1)');
        $insert->execute([$adminEmail, password_hash($adminPassword, PASSWORD_DEFAULT)]);
    }

    return $db;
}

function jsonResponse(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function requestData(): array
{
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : $_POST;
}

function currentUser(PDO $db): ?array
{
    if (empty($_SESSION['user_id'])) return null;
    $statement = $db->prepare('SELECT id, email, is_admin, created_at FROM users WHERE id = ?');
    $statement->execute([$_SESSION['user_id']]);
    return $statement->fetch() ?: null;
}
