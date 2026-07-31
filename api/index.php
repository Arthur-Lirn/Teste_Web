<?php
declare(strict_types=1);

session_start();
require __DIR__ . '/db.php';
$db = database();
$action = $_GET['action'] ?? '';
$data = requestData();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'register') {
    $email = strtolower(trim((string)($data['email'] ?? '')));
    $password = (string)($data['password'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        jsonResponse(['error' => 'Informe um e-mail válido e uma senha com pelo menos 6 caracteres.'], 422);
    }
    try {
        $statement = $db->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)');
        $statement->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
        $_SESSION['user_id'] = (int)$db->lastInsertId();
        jsonResponse(['user' => currentUser($db)]);
    } catch (PDOException $error) {
        if (str_contains($error->getMessage(), 'UNIQUE')) jsonResponse(['error' => 'Este e-mail já está cadastrado.'], 409);
        jsonResponse(['error' => 'Não foi possível criar a conta.'], 500);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'login') {
    $statement = $db->prepare('SELECT * FROM users WHERE email = ?');
    $statement->execute([strtolower(trim((string)($data['email'] ?? '')))]);
    $user = $statement->fetch();
    if (!$user || !password_verify((string)($data['password'] ?? ''), $user['password_hash'])) {
        jsonResponse(['error' => 'E-mail ou senha inválidos.'], 401);
    }
    $_SESSION['user_id'] = (int)$user['id'];
    jsonResponse(['user' => currentUser($db)]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'logout') {
    $_SESSION = [];
    session_destroy();
    jsonResponse(['success' => true]);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'session') {
    jsonResponse(['user' => currentUser($db)]);
}

jsonResponse(['error' => 'Ação não encontrada.'], 404);
