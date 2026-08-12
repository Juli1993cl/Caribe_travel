<?php
// admin/users.php - Listar y eliminar usuarios
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth_functions.php';
require_admin();

// Eliminar usuario (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    if (!check_csrf_token($_POST['csrf'] ?? '')) {
        die('Token CSRF inválido');
    }
    $id = (int)$_POST['delete'];
    // Evitar que admin se borre a sí mismo
    if ($id === (int)$_SESSION['user_id']) {
        $msg = 'No puedes eliminar tu propio usuario mientras estés conectado.';
    } else {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        header('Location: users.php');
        exit;
    }
}

$stmt = $pdo->query('SELECT id, username, email, role, created_at FROM users ORDER BY id DESC');
$users = $stmt->fetchAll();
$token = csrf_token();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Administrar Usuarios</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h1>Usuarios</h1>
  <?php if (!empty($msg)): ?><div class="alert alert-warning"><?=htmlspecialchars($msg)?></div><?php endif; ?>
  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Usuario</th><th>Email</th><th>Rol</th><th>Creado</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><?= htmlspecialchars($u['username']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= htmlspecialchars($u['role']) ?></td>
          <td><?= $u['created_at'] ?></td>
          <td>
            <?php if ($u['id'] !== (int)$_SESSION['user_id']): ?>
            <form method="post" style="display:inline;" onsubmit="return confirm('Borrar usuario?');">
              <input type="hidden" name="delete" value="<?= $u['id'] ?>">
              <input type="hidden" name="csrf" value="<?= $token ?>">
              <button class="btn btn-sm btn-danger">Borrar</button>
            </form>
            <?php else: ?>
              <span class="text-muted">-</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p><a href="index.php" class="btn btn-secondary">Volver</a></p>
</div>
</body>
</html>
