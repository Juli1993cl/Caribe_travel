<?php
// admin/index.php - Dashboard protegido
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth_functions.php';
require_admin();

// Métricas de ejemplo
try {
    $userCount = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
} catch (Exception $e) {
    $userCount = '—';
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin - Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cabin:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="admin.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Caribe Travel - Admin</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="../index.php">Ver sitio</a></li>
        <li class="nav-item"><a class="nav-link" href="../logout.php">Salir</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">
  <h1>Panel de administrador</h1>
  <p>Bienvenido, <?=htmlspecialchars($_SESSION['username'])?></p>
  <div class="row">
    <div class="col-md-4">
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="card-title">Usuarios</h5>
          <p class="card-text">Usuarios registrados: <strong><?= $userCount ?></strong></p>
          <a href="users.php" class="btn btn-sm btn-primary">Gestionar usuarios</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="card-title">Catálogo de viajes</h5>
          <p class="card-text">Crear y editar destinos del sitio</p>
          <a href="content.php" class="btn btn-sm btn-primary">Gestionar contenido</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="card-title">Consultas y recomendaciones</h5>
          <p class="card-text">Responder preguntas de los viajeros</p>
          <a href="messages.php" class="btn btn-sm btn-primary">Ver consultas</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="card-title">Tipo de cambio</h5>
          <p class="card-text">Configura cuánto vale 1 USD en COP para el sitio.</p>
          <a href="settings.php" class="btn btn-sm btn-primary">Configurar dólar</a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
