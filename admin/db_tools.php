<?php
// admin/db_tools.php - Herramientas para crear/eliminar bases de datos (Peligro)
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth_functions.php';
require_admin();

// Requiere confirmación y token CSRF
$output = '';
$token = csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf_token($_POST['csrf'] ?? '')) die('CSRF inválido');
    $action = $_POST['action'] ?? '';
    $dbname = preg_replace('/[^0-9a-zA-Z_]/', '', ($_POST['dbname'] ?? ''));

    // Para ejecutar CREATE/DROP necesitamos una conexión sin especificar DB
    try {
        $pdoAdmin = new PDO("mysql:host={$DB_HOST};charset=utf8mb4", $DB_USER, $DB_PASS, $options);
    } catch (Exception $e) {
        die('No se pudo conectar al servidor MySQL para operaciones de administración.');
    }

    if ($action === 'create_db' && $dbname !== '') {
        $pdoAdmin->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $output = "Base de datos {$dbname} creada o ya existía.";
    } elseif ($action === 'drop_db' && $dbname !== '') {
        // Requiere confirmación extra
        if (!isset($_POST['confirm']) || $_POST['confirm'] !== 'YES') {
            $output = 'Confirma la eliminación marcando la casilla de confirmación.';
        } else {
            $pdoAdmin->exec("DROP DATABASE `{$dbname}`");
            $output = "Base de datos {$dbname} eliminada.";
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Herramientas BD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h1>Herramientas de Base de Datos</h1>
  <?php if ($output): ?><div class="alert alert-info"><?=htmlspecialchars($output)?></div><?php endif; ?>
  <div class="card mb-3">
    <div class="card-body">
      <h5>Crear base de datos</h5>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= $token ?>">
        <div class="mb-2"><input name="dbname" class="form-control" placeholder="nombre_bd_ejemplo"></div>
        <button name="action" value="create_db" class="btn btn-success">Crear</button>
      </form>
    </div>
  </div>
  <div class="card mb-3">
    <div class="card-body">
      <h5>Eliminar base de datos</h5>
      <form method="post" onsubmit="return confirm('¿Seguro eliminará la base de datos?');">
        <input type="hidden" name="csrf" value="<?= $token ?>">
        <div class="mb-2"><input name="dbname" class="form-control" placeholder="nombre_bd_a_eliminar"></div>
        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="confirm" value="YES" id="confirm"><label class="form-check-label" for="confirm">Confirmar eliminación</label></div>
        <button name="action" value="drop_db" class="btn btn-danger">Eliminar</button>
      </form>
    </div>
  </div>
  <p><a href="index.php" class="btn btn-secondary">Volver</a></p>
</div>
</body>
</html>
