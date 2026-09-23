<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth_functions.php';
require_admin();

$token = csrf_token();
$message = '';
$error = '';

$currentRate = getExchangeRate();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf_token($_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Token CSRF inválido');
    }

    $newRate = (float)($_POST['exchange_rate'] ?? 0);

    if ($newRate <= 0) {
        $error = 'El tipo de cambio debe ser mayor que cero.';
    } else {
        try {
            setExchangeRate($newRate);
            $currentRate = $newRate;
            $message = 'Tipo de cambio actualizado correctamente.';
        } catch (Exception $e) {
            $error = 'No se pudo guardar el tipo de cambio. ' . htmlspecialchars($e->getMessage());
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Configuración del dólar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-4">
    <div>
      <h1 class="mb-1">Tipo de cambio del dólar</h1>
      <p class="text-muted mb-0">Configura el valor de 1 USD en COP para todo el sitio.</p>
    </div>
    <a href="index.php" class="btn btn-secondary">Volver al panel</a>
  </div>

  <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-warning"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <div class="card">
    <div class="card-body p-4">
      <form method="post" class="row g-3 align-items-end">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($token) ?>">
        <div class="col-md-6">
          <label class="form-label">1 USD =</label>
          <div class="input-group">
            <input type="number" name="exchange_rate" min="1" step="0.01" class="form-control" value="<?= htmlspecialchars((string)$currentRate) ?>" required>
            <span class="input-group-text">COP</span>
          </div>
        </div>
        <div class="col-md-6">
          <button type="submit" class="btn btn-primary">Guardar configuración</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
