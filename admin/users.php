<?php
// admin/users.php - Listar y eliminar usuarios
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth_functions.php';
require_admin();

// Crear, actualizar rol o eliminar usuario (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['create_user']) || isset($_POST['delete']) || isset($_POST['update_role']))) {
    if (!check_csrf_token($_POST['csrf'] ?? '')) {
        die('Token CSRF inválido');
    }
    if (isset($_POST['create_user'])) {
      $name = trim($_POST['name'] ?? '');
      $email = trim($_POST['email'] ?? '');
      $password = $_POST['password'] ?? '';
      $role = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'user';

      if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $msg = 'Completa nombre, un correo válido y una contraseña de mínimo 6 caracteres.';
      } else {
        $exists = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $exists->execute(['email' => $email]);
        if ($exists->fetch()) {
          $msg = 'Ese correo ya está registrado.';
        } else {
          $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)');
          $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
          ]);
          header('Location: users.php?status=created');
          exit;
        }
      }
    } else {
      $id = (int)($_POST['delete'] ?? $_POST['update_role']);
    }

    if (!isset($_POST['create_user'])) {
      if (isset($_POST['update_role'])) {
        $role = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'user';
        if ($id === (int)$_SESSION['user_id'] && $role !== 'admin') {
          $msg = 'No puedes quitarte el rol de administrador mientras estés conectado.';
        } else {
          $stmt = $pdo->prepare('UPDATE users SET role = :role WHERE id = :id');
          $stmt->execute(['role' => $role, 'id' => $id]);
          header('Location: users.php');
          exit;
        }
      } elseif ($id === (int)$_SESSION['user_id']) {
        $msg = 'No puedes eliminar tu propio usuario mientras estés conectado.';
      } else {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        header('Location: users.php');
        exit;
      }
    }
}

$stmt = $pdo->query('SELECT id, name, email, role FROM users ORDER BY id DESC');
$users = $stmt->fetchAll();
$token = csrf_token();
if (($_GET['status'] ?? '') === 'created') $msg = 'Usuario creado correctamente.';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Administrar Usuarios</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cabin:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-4">
    <div><h1 class="mb-1">Usuarios</h1><p class="text-muted mb-0">Crea cuentas y administra sus permisos.</p></div>
    <a href="index.php" class="btn btn-secondary">Volver al panel</a>
  </div>
  <?php if (!empty($msg)): ?><div class="alert alert-warning"><?=htmlspecialchars($msg)?></div><?php endif; ?>
  <div class="card mb-4">
    <div class="card-body p-4">
      <h2 class="h4 mb-3">Crear usuario</h2>
      <form method="post" class="row g-3">
        <input type="hidden" name="create_user" value="1">
        <input type="hidden" name="csrf" value="<?=htmlspecialchars($token)?>">
        <div class="col-md-4"><label class="form-label">Nombre</label><input name="name" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Correo electrónico</label><input name="email" type="email" class="form-control" required></div>
        <div class="col-md-2"><label class="form-label">Contraseña</label><input name="password" type="password" minlength="6" class="form-control" required></div>
        <div class="col-md-2"><label class="form-label">Rol</label><select name="role" class="form-select"><option value="user">Usuario</option><option value="admin">Administrador</option></select></div>
        <div class="col-12"><button class="btn btn-primary" type="submit">Crear usuario</button></div>
      </form>
    </div>
  </div>
  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol y acciones</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><?= htmlspecialchars($u['name']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td>
            <form method="post" class="d-flex gap-2 align-items-center mb-2">
              <input type="hidden" name="update_role" value="<?= $u['id'] ?>">
              <input type="hidden" name="csrf" value="<?= $token ?>">
              <select name="role" class="form-select form-select-sm" aria-label="Rol de <?= htmlspecialchars($u['name']) ?>">
                <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>Usuario</option>
                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
              </select>
              <button class="btn btn-sm btn-primary">Guardar</button>
            </form>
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
