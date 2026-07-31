<?php
declare(strict_types=1);

session_start();
require __DIR__ . '/../api/db.php';
$db = database();
$adminEmail = getenv('ADMIN_EMAIL') ?: 'admin@arenasports.local';
$adminPassword = getenv('ADMIN_PASSWORD') ?: 'admin123456';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    if (hash_equals($adminEmail, strtolower(trim((string)($_POST['email'] ?? '')))) && hash_equals($adminPassword, (string)($_POST['password'] ?? ''))) {
        $_SESSION['admin'] = true;
    } else {
        $message = 'Credenciais administrativas inválidas.';
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'logout') {
    unset($_SESSION['admin']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete' && !empty($_SESSION['admin'])) {
    $statement = $db->prepare('DELETE FROM users WHERE id = ? AND is_admin = 0');
    $statement->execute([(int)($_POST['id'] ?? 0)]);
    $message = 'Usuário removido.';
}
$users = !empty($_SESSION['admin']) ? $db->query('SELECT id, email, is_admin, created_at FROM users ORDER BY created_at DESC')->fetchAll() : [];
?>
<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Administração | Arena Sports</title>
<style>body{background:#f4f7fb;color:#142235;font-family:system-ui,sans-serif;margin:0;padding:40px}.box{background:#fff;border:1px solid #e4eaf2;border-radius:14px;margin:auto;max-width:850px;padding:28px}h1{margin-top:0}form{display:grid;gap:12px;max-width:380px}input,button{border:1px solid #d5deea;border-radius:8px;font:inherit;padding:11px}button{background:#1379f5;border:0;color:#fff;cursor:pointer;font-weight:700}.danger{background:#c62828}.top{align-items:center;display:flex;justify-content:space-between}table{border-collapse:collapse;margin-top:22px;width:100%}td,th{border-bottom:1px solid #e4eaf2;padding:12px;text-align:left}small{color:#718096}.error{color:#b42318}.inline{display:inline}</style></head>
<body><main class="box"><div class="top"><h1>Administração de usuários</h1><?php if (!empty($_SESSION['admin'])): ?><form class="inline" method="post"><input name="action" type="hidden" value="logout"><button type="submit">Sair</button></form><?php endif; ?></div>
<?php if ($message): ?><p class="error"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<?php if (empty($_SESSION['admin'])): ?><p>Entre com a conta administrativa definida no Docker.</p><form method="post"><input name="action" type="hidden" value="login"><input name="email" type="email" placeholder="E-mail administrativo" required><input name="password" type="password" placeholder="Senha" required><button type="submit">Entrar</button></form>
<?php else: ?><p><strong><?= count($users) ?></strong> contas cadastradas.</p><table><thead><tr><th>ID</th><th>E-mail</th><th>Perfil</th><th>Cadastro</th><th>Ação</th></tr></thead><tbody><?php foreach ($users as $user): ?><tr><td><?= (int)$user['id'] ?></td><td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td><td><?= $user['is_admin'] ? 'Administrador' : 'Usuário' ?></td><td><small><?= htmlspecialchars($user['created_at'], ENT_QUOTES, 'UTF-8') ?></small></td><td><?php if (!$user['is_admin']): ?><form method="post"><input name="action" type="hidden" value="delete"><input name="id" type="hidden" value="<?= (int)$user['id'] ?>"><button class="danger" type="submit">Excluir</button></form><?php endif; ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?></main></body></html>
