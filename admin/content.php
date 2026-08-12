<?php
// admin/content.php - plantilla CRUD para contenido (modificar según tablas reales)
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth_functions.php';
require_admin();

// Ejemplo: tabla `posts` (si no existe, crearla con init.sql)
$token = csrf_token();

// Crear nuevo post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {
    if (!check_csrf_token($_POST['csrf'] ?? '')) die('CSRF inválido');
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    if ($title !== '') {
        $stmt = $pdo->prepare('INSERT INTO posts (title, body, created_at) VALUES (:t, :b, NOW())');
        $stmt->execute(['t'=>$title,'b'=>$body]);
        header('Location: content.php'); exit;
    }
}

// Listar posts
$posts = [];
try {
    $stmt = $pdo->query('SELECT id, title, created_at FROM posts ORDER BY id DESC');
    $posts = $stmt->fetchAll();
} catch (Exception $e) {
    // tabla posts puede no existir
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Administrar Contenido</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h1>Contenido</h1>
  <h4>Crear post</h4>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $token ?>">
    <div class="mb-3">
      <input name="title" class="form-control" placeholder="Título" required>
    </div>
    <div class="mb-3">
      <textarea name="body" class="form-control" rows="4" placeholder="Cuerpo"></textarea>
    </div>
    <button name="create" class="btn btn-primary">Crear</button>
  </form>
  <hr>
  <h4>Listado</h4>
  <?php if (empty($posts)): ?>
    <div class="alert alert-info">No hay contenido. Crea el primero.</div>
  <?php else: ?>
    <ul class="list-group">
      <?php foreach ($posts as $p): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <?= htmlspecialchars($p['title']) ?> <span class="badge bg-secondary"><?= $p['created_at'] ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <p class="mt-3"><a href="index.php" class="btn btn-secondary">Volver</a></p>
</div>
</body>
</html>
