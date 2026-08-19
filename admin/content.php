<?php
// admin/content.php - Administrar destinos del catálogo
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth_functions.php';
require_admin();

$token = csrf_token();
$message = '';
$error = '';
$editing = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf_token($_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Token CSRF inválido');
    }

    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $id = trim($_POST['id'] ?? '');
        $stmt = $pdo->prepare('DELETE FROM destinations WHERE id = :id');
        $stmt->execute(['id' => $id]);
        header('Location: content.php?status=deleted');
        exit;
    }

    if ($action === 'save') {
        $id = strtolower(trim($_POST['id'] ?? ''));
        $name = trim($_POST['name'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $longDescription = trim($_POST['longDescription'] ?? '');
        $image = trim($_POST['image'] ?? '');
        $airport = trim($_POST['airport'] ?? '');
        $airportCode = trim($_POST['airportCode'] ?? '');
        $foodCost = max(0, (int)($_POST['averageFoodCostPerDay'] ?? 0));
        $activityCost = max(0, (int)($_POST['averageActivityCostPerDay'] ?? 0));

        if (!preg_match('/^[a-z0-9-]{2,50}$/', $id) || $name === '' || $department === '' || $description === '' || $longDescription === '' || $image === '' || $airport === '' || $airportCode === '') {
            $error = 'Completa todos los campos obligatorios. El ID solo puede usar minúsculas, números y guiones.';
            $editing = $_POST;
        } else {
            try {
                $exists = $pdo->prepare('SELECT COUNT(*) FROM destinations WHERE id = :id');
                $exists->execute(['id' => $id]);
                if ((int)$exists->fetchColumn() > 0) {
                    $stmt = $pdo->prepare('UPDATE destinations SET name=:name, department=:department, description=:description, longDescription=:longDescription, image=:image, airport=:airport, airportCode=:airportCode, averageFoodCostPerDay=:food, averageActivityCostPerDay=:activity WHERE id=:id');
                } else {
                    $stmt = $pdo->prepare('INSERT INTO destinations (id, name, department, description, longDescription, image, airport, airportCode, averageFoodCostPerDay, averageActivityCostPerDay) VALUES (:id, :name, :department, :description, :longDescription, :image, :airport, :airportCode, :food, :activity)');
                }
                $stmt->execute(['id'=>$id, 'name'=>$name, 'department'=>$department, 'description'=>$description, 'longDescription'=>$longDescription, 'image'=>$image, 'airport'=>$airport, 'airportCode'=>$airportCode, 'food'=>$foodCost, 'activity'=>$activityCost]);
                header('Location: content.php?status=saved');
                exit;
            } catch (PDOException $exception) {
                $error = 'No se pudo guardar el destino. Verifica que el ID no esté repetido.';
                $editing = $_POST;
            }
        }
    }
}

if (($_GET['action'] ?? '') === 'edit') {
    $stmt = $pdo->prepare('SELECT * FROM destinations WHERE id = :id');
    $stmt->execute(['id' => $_GET['id'] ?? '']);
    $editing = $stmt->fetch() ?: null;
}

$destinations = $pdo->query('SELECT * FROM destinations ORDER BY name ASC')->fetchAll();
if (($_GET['status'] ?? '') === 'saved') $message = 'Destino guardado correctamente.';
if (($_GET['status'] ?? '') === 'deleted') $message = 'Destino eliminado correctamente.';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Catálogo de viajes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cabin:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-4">
    <div><h1 class="mb-1">Catálogo de viajes</h1><p class="text-muted mb-0">Crea y actualiza los destinos que aparecen en el sitio.</p></div>
    <a href="index.php" class="btn btn-secondary">Volver al panel</a>
  </div>
  <?php if ($message): ?><div class="alert alert-info"><?=htmlspecialchars($message)?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-warning"><?=htmlspecialchars($error)?></div><?php endif; ?>

  <div class="card mb-4">
    <div class="card-body p-4">
      <h2 class="h4 mb-3"><?= $editing ? 'Editar destino' : 'Nuevo destino' ?></h2>
      <form method="post" class="row g-3">
        <input type="hidden" name="csrf" value="<?=htmlspecialchars($token)?>">
        <input type="hidden" name="action" value="save">
        <div class="col-md-4"><label class="form-label">ID único</label><input name="id" class="form-control" required value="<?=htmlspecialchars($editing['id'] ?? '')?>" <?= $editing ? 'readonly' : '' ?>><small class="text-muted">Ejemplo: san-andres</small></div>
        <div class="col-md-8"><label class="form-label">Nombre</label><input name="name" class="form-control" required value="<?=htmlspecialchars($editing['name'] ?? '')?>"></div>
        <div class="col-md-6"><label class="form-label">Departamento</label><input name="department" class="form-control" required value="<?=htmlspecialchars($editing['department'] ?? '')?>"></div>
        <div class="col-md-6"><label class="form-label">Imagen (URL)</label><input name="image" type="url" class="form-control" required value="<?=htmlspecialchars($editing['image'] ?? '')?>"></div>
        <div class="col-12"><label class="form-label">Descripción corta</label><textarea name="description" class="form-control" rows="2" required><?=htmlspecialchars($editing['description'] ?? '')?></textarea></div>
        <div class="col-12"><label class="form-label">Descripción completa</label><textarea name="longDescription" class="form-control" rows="4" required><?=htmlspecialchars($editing['longDescription'] ?? '')?></textarea></div>
        <div class="col-md-6"><label class="form-label">Aeropuerto</label><input name="airport" class="form-control" required value="<?=htmlspecialchars($editing['airport'] ?? '')?>"></div>
        <div class="col-md-6"><label class="form-label">Código de aeropuerto</label><input name="airportCode" class="form-control" required value="<?=htmlspecialchars($editing['airportCode'] ?? '')?>"></div>
        <div class="col-md-6"><label class="form-label">Comida diaria (USD)</label><input name="averageFoodCostPerDay" type="number" min="0" class="form-control" required value="<?=htmlspecialchars($editing['averageFoodCostPerDay'] ?? '0')?>"></div>
        <div class="col-md-6"><label class="form-label">Actividades diarias (USD)</label><input name="averageActivityCostPerDay" type="number" min="0" class="form-control" required value="<?=htmlspecialchars($editing['averageActivityCostPerDay'] ?? '0')?>"></div>
        <div class="col-12"><button class="btn btn-primary" type="submit"><?= $editing ? 'Guardar cambios' : 'Crear destino' ?></button><?php if ($editing): ?><a href="content.php" class="btn btn-secondary ms-2">Cancelar</a><?php endif; ?></div>
      </form>
    </div>
  </div>

  <h2 class="h4 mb-3">Destinos publicados (<?=count($destinations)?>)</h2>
  <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Destino</th><th>Departamento</th><th>Costos diarios</th><th>Acciones</th></tr></thead><tbody>
  <?php foreach ($destinations as $destination): ?>
    <tr><td><strong><?=htmlspecialchars($destination['name'])?></strong><br><small class="text-muted"><?=htmlspecialchars($destination['id'])?></small></td><td><?=htmlspecialchars($destination['department'])?></td><td>$<?=number_format((int)$destination['averageFoodCostPerDay'] + (int)$destination['averageActivityCostPerDay'])?> USD</td><td class="text-nowrap"><a href="content.php?action=edit&amp;id=<?=urlencode($destination['id'])?>" class="btn btn-sm btn-primary">Editar</a><form method="post" class="d-inline" onsubmit="return confirm('¿Eliminar este destino y su contenido relacionado?');"><input type="hidden" name="csrf" value="<?=htmlspecialchars($token)?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=htmlspecialchars($destination['id'])?>"><button class="btn btn-sm btn-danger" type="submit">Eliminar</button></form></td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
</div>
</body>
</html>
