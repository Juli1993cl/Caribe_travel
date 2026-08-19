<?php
// admin/messages.php - Consultas y recomendaciones de viajeros
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth_functions.php';
require_admin();

$token = csrf_token();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf_token($_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Token CSRF inválido');
    }

    $messageId = (int)($_POST['message_id'] ?? 0);
    $reply = trim($_POST['reply'] ?? '');
    if ($messageId > 0 && $reply !== '') {
        $stmt = $pdo->prepare('UPDATE messages SET admin_reply = :reply, replied_at = NOW() WHERE id = :id');
        $stmt->execute(['reply' => $reply, 'id' => $messageId]);
        header('Location: messages.php?status=replied');
        exit;
    }
    $message = 'Escribe una respuesta antes de enviarla.';
}

if (($_GET['status'] ?? '') === 'replied') $message = 'Respuesta enviada correctamente.';
$messages = $pdo->query('SELECT m.id, m.user_name, m.content, m.created_at, m.admin_reply, m.replied_at, d.name AS destination_name, u.email AS user_email FROM messages m INNER JOIN destinations d ON d.id = m.destination_id INNER JOIN users u ON u.id = m.user_id ORDER BY (m.admin_reply IS NULL) DESC, m.created_at DESC')->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Consultas y recomendaciones</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cabin:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-4">
    <div><h1 class="mb-1">Consultas y recomendaciones</h1><p class="text-muted mb-0">Responde las preguntas de los viajeros sobre cada destino.</p></div>
    <a href="index.php" class="btn btn-secondary">Volver al panel</a>
  </div>
  <?php if ($message): ?><div class="alert alert-info"><?=htmlspecialchars($message)?></div><?php endif; ?>
  <?php if (!$messages): ?>
    <div class="card"><div class="card-body p-4"><p class="mb-0">Todavía no hay consultas de los usuarios.</p></div></div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($messages as $item): ?>
        <div class="col-12">
          <article class="card"><div class="card-body p-4">
            <div class="d-flex justify-content-between gap-3 flex-wrap mb-3">
              <div><h2 class="h5 mb-1"><?=htmlspecialchars($item['destination_name'])?></h2><p class="text-muted mb-0"><?=htmlspecialchars($item['user_name'])?> · <?=htmlspecialchars($item['user_email'])?></p></div>
              <small class="text-muted"><?=htmlspecialchars($item['created_at'])?></small>
            </div>
            <div class="p-3 mb-3 rounded" style="background: var(--paper)"><strong>Consulta:</strong><br><?=nl2br(htmlspecialchars($item['content']))?></div>
            <?php if ($item['admin_reply']): ?>
              <div class="alert alert-info mb-3"><strong>Respuesta enviada:</strong><br><?=nl2br(htmlspecialchars($item['admin_reply']))?></div>
            <?php endif; ?>
            <form method="post">
              <input type="hidden" name="csrf" value="<?=htmlspecialchars($token)?>">
              <input type="hidden" name="message_id" value="<?=$item['id']?>">
              <label class="form-label"><?= $item['admin_reply'] ? 'Actualizar respuesta' : 'Responder al viajero' ?></label>
              <textarea name="reply" class="form-control mb-2" rows="3" placeholder="Escribe una recomendación o respuesta personalizada..." required></textarea>
              <button class="btn btn-primary" type="submit">Enviar respuesta</button>
            </form>
          </div></article>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
