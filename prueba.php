<?php
require_once 'config.php';

// Redireccionar si no es administrador
if (!isAdmin()) {
    header("Location: login.php");
    exit;
}

$db = getDBConnection();

$msg_success = '';
$msg_error = '';

// --------------------------------------------------------
// Acción 1: Procesar Edición de Precios
// --------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_prices'])) {
    $dest_id = $_POST['destination_id'] ?? '';
    $food_cost = (int)($_POST['food_cost'] ?? 0);
    $activity_cost = (int)($_POST['activity_cost'] ?? 0);
    
    $lodging_eco_price = (int)($_POST['lodging_eco_price'] ?? 0);
    $lodging_std_price = (int)($_POST['lodging_std_price'] ?? 0);
    $lodging_prm_price = (int)($_POST['lodging_prm_price'] ?? 0);

    if (empty($dest_id) || $food_cost <= 0 || $activity_cost <= 0 || $lodging_eco_price <= 0 || $lodging_std_price <= 0 || $lodging_prm_price <= 0) {
        $msg_error = 'Por favor complete todos los campos de precio con valores mayores a cero.';
    } else {
        try {
            $db->beginTransaction();

            // Actualizar costos generales del destino
            $stmt = $db->prepare("UPDATE destinations SET averageFoodCostPerDay = ?, averageActivityCostPerDay = ? WHERE id = ?");
            $stmt->execute([$food_cost, $activity_cost, $dest_id]);

            // Actualizar precios de hospedajes según tipo
            $stmtEco = $db->prepare("UPDATE lodging_options SET pricePerNight = ? WHERE destination_id = ? AND type = 'económico'");
            $stmtEco->execute([$lodging_eco_price, $dest_id]);

            $stmtStd = $db->prepare("UPDATE lodging_options SET pricePerNight = ? WHERE destination_id = ? AND type = 'estándar'");
            $stmtStd->execute([$lodging_std_price, $dest_id]);

            $stmtPrm = $db->prepare("UPDATE lodging_options SET pricePerNight = ? WHERE destination_id = ? AND type = 'premium'");
            $stmtPrm->execute([$lodging_prm_price, $dest_id]);

            $db->commit();
            $msg_success = '¡Los precios se han actualizado correctamente en la base de datos!';
        } catch (Exception $e) {
            $db->rollBack();
            $msg_error = 'Error de base de datos al guardar los precios: ' . $e->getMessage();
        }
    }
}

// --------------------------------------------------------
// Acción 2: Procesar Respuestas a Mensajes
// --------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_reply'])) {
    $msg_id = (int)($_POST['message_id'] ?? 0);
    $reply_text = trim($_POST['reply_text'] ?? '');

    if ($msg_id <= 0 || empty($reply_text)) {
        $msg_error = 'La respuesta no puede estar vacía.';
    } else {
        $stmt = $db->prepare("UPDATE messages SET admin_reply = ?, replied_at = NOW() WHERE id = ?");
        if ($stmt->execute([$reply_text, $msg_id])) {
            $msg_success = '¡Su respuesta se ha enviado exitosamente al buzón del usuario!';
        } else {
            $msg_error = 'Ocurrió un error al guardar la respuesta.';
        }
    }
}

// --------------------------------------------------------
// Cargar Datos para la Vista
// --------------------------------------------------------

// 1. Cargar todos los destinos y sus hospedajes
$d_stmt = $db->query("SELECT * FROM destinations ORDER BY name ASC");
$destinations = $d_stmt->fetchAll();

foreach ($destinations as &$dest) {
    $l_stmt = $db->prepare("SELECT * FROM lodging_options WHERE destination_id = ? ORDER BY pricePerNight ASC");
    $l_stmt->execute([$dest['id']]);
    $dest['lodging_options'] = $l_stmt->fetchAll();
}
unset($dest);

// 2. Cargar todas las consultas recibidas
$m_stmt = $db->query("
    SELECT m.*, d.name as destination_name, u.email as user_email
    FROM messages m
    JOIN destinations d ON m.destination_id = d.id
    JOIN users u ON m.user_id = u.id
    ORDER BY (m.admin_reply IS NULL) DESC, m.created_at DESC
");
$messages = $m_stmt->fetchAll();

$current_currency = getActiveCurrency();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Caribe Travel</title>
    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['"Cabin"', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    colors: {
                        caribe: {
                            primary: '#4A443F',
                            secondary: '#6B705C',
                            tertiary: '#DDE5B6',
                            canvas: '#F7F5F2',
                            border: '#D9D4CC',
                            success: '#5A624E',
                            error: '#C62828',
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Cabin:wght@400;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #F7F5F2;
            color: #4A443F;
            font-family: "Cabin", sans-serif;
        }
        h1, h2, h3, h4, .font-serif {
            color: #5A624E !important;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-caribe-canvas text-caribe-primary font-sans antialiased">

    <!-- Header Navigation -->
    <header class="border-b border-caribe-border bg-white sticky top-0 z-40 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 h-20 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2 group">
                <span class="font-serif text-xl lg:text-2xl font-extrabold tracking-tight text-caribe-success">
                    CARIBE <span class="text-caribe-secondary">TRAVEL</span>
                </span>
            </a>

            <div class="flex items-center gap-4">
                <span class="text-[10px] bg-red-100 text-red-800 px-3 py-1 rounded-full font-sans font-bold uppercase tracking-widest border border-red-200">
                    Modo Administrador
                </span>

                <a href="index.php" class="font-sans text-xs font-bold uppercase tracking-wider text-caribe-primary/80 hover:text-caribe-success transition-colors">
                    &larr; Ver Catálogo Público
                </a>

                <a href="logout.php" class="py-1.5 px-3 border border-caribe-border hover:bg-red-50 hover:text-caribe-error rounded-xl font-sans text-xs font-bold uppercase tracking-wider transition-all">
                    Salir
                </a>
            </div>
        </div>
    </header>

    <main class="flex-grow max-w-6xl mx-auto w-full px-4 py-12 space-y-12">
        
        <!-- Status Messages -->
        <?php if (!empty($msg_success)): ?>
            <div class="p-4 bg-green-50 border border-green-200 text-caribe-success text-xs rounded-xl font-sans font-semibold shadow-sm leading-relaxed">
                <?php echo htmlspecialchars($msg_success); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($msg_error)): ?>
            <div class="p-4 bg-red-50 border border-red-200 text-caribe-error text-xs rounded-xl font-sans font-semibold shadow-sm">
                <?php echo htmlspecialchars($dest_error); ?>
            </div>
        <?php endif; ?>

        <!-- Layout Grid -->
        
            <!-- Right Panel: Buzón de Inquiries / Consultas de los usuarios -->
            <div class="lg:col-span-5 space-y-8">
                <div class="space-y-1 border-b border-caribe-border pb-4">
                    <h2 class="font-serif text-2xl font-bold tracking-tight">agragar destinations</h2>
                    <p class="font-sans text-xs text-caribe-primary/60"> podras agregar el destino que quieras</p>
                </div>

                <div class="space-y-4">
                    <?php if (!empty($destinations)): ?>
                        <?php foreach ($destinations as $dest): ?>
                            <div class="bg-white border border-caribe-border rounded-3xl p-5 space-y-4 shadow-sm">
                                <div class="flex items-start justify-between gap-4 border-b border-caribe-border/40 pb-2.5">
                                    <div>
                                        <p class="font-sans text-xs font-bold text-caribe-success"><?php echo htmlspecialchars($dest['user_name']); ?></p>
                                        <p class="text-[10px] text-caribe-primary/40 font-sans"><?php echo htmlspecialchars($dest['user_email']); ?></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[10px] text-caribe-primary font-bold uppercase tracking-wider font-sans bg-caribe-primary/5 px-2 py-0.5 rounded-lg border border-caribe-border/40 inline-block">
                                            <?php echo htmlspecialchars($msg['destination_name']); ?>
                                        </p>
                                        <p class="text-[9px] text-caribe-primary/40 font-mono mt-0.5"><?php echo date('d/M - h:i A', strtotime($msg['created_at'])); ?></p>
                                    </div>
                                </div>

                                <div class="bg-caribe-canvas/40 p-3 rounded-xl border border-caribe-border/50 text-xs">
                                    <p class="font-sans text-caribe-primary/90 leading-relaxed"><?php echo nl2br(htmlspecialchars($msg['content'])); ?></p>
                                </div>

                                <!-- Formulario de Respuesta / Estado -->
                                <?php if (empty($dest['admin_reply'])): ?>
                                    <form method="POST" action="admin.php" class="space-y-3 pt-1">
                                        <input type="hidden" name="destinations_id" value="<?php echo $msg['id']; ?>">
                                        <div>
                                            <
                                        </div>
                                        <button 
                                            type="submit" 
                                            name="submit_reply"
                                            class="py-1.5 px-4 bg-caribe-primary hover:bg-[#3d3733] text-white text-[10px] font-bold uppercase tracking-wider rounded-lg transition duration-200"
                                        >
                                            Responder Consulta
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <div class="bg-green-50/50 p-3 rounded-xl border border-green-200/50 space-y-1 text-xs">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[9px] font-bold text-caribe-success uppercase tracking-widest">Respondido:</span>
                                            <span class="text-[9px] text-caribe-primary/40 font-mono"><?php echo date('d/M - h:i A', strtotime($msg['replied_at'])); ?></span>
                                        </div>
                                        <p class="font-sans text-caribe-primary/80 leading-relaxed"><?php echo nl2br(htmlspecialchars($msg['admin_reply'])); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-12 border border-dashed border-caribe-border rounded-2xl bg-caribe-primary/5 text-xs">
                            <p class="font-sans font-bold text-caribe-primary/60">No se han agregado mas distinos disponibles</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>

    
</body>
</html>
