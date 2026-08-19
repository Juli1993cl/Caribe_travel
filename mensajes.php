<?php
require_once 'config.php';

// Redireccionar si no está logueado
if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$db = getDBConnection();

// Obtener todas las consultas del usuario actual con los nombres de destino
$stmt = $db->prepare("
    SELECT m.*, d.name as destination_name, d.image as destination_image 
    FROM messages m 
    JOIN destinations d ON m.destination_id = d.id 
    WHERE m.user_id = ? 
    ORDER BY m.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$messages = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Consultas - Caribe Travel</title>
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
                <a href="index.php" class="font-sans text-xs font-bold uppercase tracking-wider text-caribe-primary/80 hover:text-caribe-success transition-colors">
                    &larr; Volver al Catálogo
                </a>

                <?php if (isAdmin()): ?>
                    <a href="admin/index.php" class="px-3 py-1.5 bg-caribe-success hover:bg-caribe-secondary text-white rounded-lg font-sans text-[11px] font-bold uppercase tracking-wider transition-all">
                        Panel Administrador
                    </a>
                <?php endif; ?>

                <a href="logout.php" class="py-1.5 px-3 border border-caribe-border hover:bg-red-50 hover:text-caribe-error rounded-xl font-sans text-xs font-bold uppercase tracking-wider transition-all">
                    Salir
                </a>
            </div>
        </div>
    </header>

    <main class="flex-grow max-w-4xl mx-auto w-full px-4 py-12">
        <div class="space-y-6">
            <div class="space-y-1">
                <h2 class="font-serif text-3xl font-bold tracking-tight">Buzón de Consultas</h2>
                <p class="font-sans text-sm text-caribe-primary/60">Consulte el estado de sus preguntas enviadas al administrador sobre viajes y tarifas.</p>
            </div>

            <div class="space-y-6">
                <?php if (!empty($messages)): ?>
                    <?php foreach ($messages as $msg): ?>
                        <div class="bg-white border border-caribe-border rounded-3xl p-6 space-y-4 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-caribe-border/50 pb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl overflow-hidden bg-caribe-primary/10">
                                        <img 
                                            src="<?php echo htmlspecialchars($msg['destination_image']); ?>" 
                                            alt="<?php echo htmlspecialchars($msg['destination_name']); ?>" 
                                            class="w-full h-full object-cover"
                                        />
                                    </div>
                                    <div>
                                        <h4 class="font-serif text-base font-bold text-caribe-success leading-tight">
                                            <?php echo htmlspecialchars($msg['destination_name']); ?>
                                        </h4>
                                        <p class="font-sans text-[10px] text-caribe-primary/40 font-mono">
                                            Enviado: <?php echo date('d/M/Y - h:i A', strtotime($msg['created_at'])); ?>
                                        </p>
                                    </div>
                                </div>

                                <div>
                                    <?php if (!empty($msg['admin_reply'])): ?>
                                        <span class="px-2.5 py-1 bg-green-50 border border-green-200 text-caribe-success text-[9px] font-bold uppercase tracking-widest rounded-full">
                                            Resuelto
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 bg-yellow-50 border border-yellow-200 text-yellow-700 text-[9px] font-bold uppercase tracking-widest rounded-full">
                                            Pendiente de Respuesta
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="space-y-3.5">
                                <!-- User Question -->
                                <div class="bg-caribe-canvas/50 p-4 rounded-2xl border border-caribe-border/50">
                                    <p class="text-[10px] font-bold text-caribe-secondary uppercase tracking-widest mb-1">Mi consulta:</p>
                                    <p class="font-sans text-xs text-caribe-primary leading-relaxed">
                                        <?php echo nl2br(htmlspecialchars($msg['content'])); ?>
                                    </p>
                                </div>

                                <!-- Admin Reply -->
                                <?php if (!empty($msg['admin_reply'])): ?>
                                    <div class="bg-caribe-tertiary/10 p-4 rounded-2xl border border-caribe-tertiary">
                                        <div class="flex items-center justify-between mb-1.5">
                                            <p class="text-[10px] font-bold text-caribe-success uppercase tracking-widest">Respuesta de la Agencia:</p>
                                            <span class="text-[9px] text-caribe-primary/50 font-mono">
                                                <?php echo date('d/M/Y - h:i A', strtotime($msg['replied_at'])); ?>
                                            </span>
                                        </div>
                                        <p class="font-sans text-xs text-caribe-primary leading-relaxed">
                                            <?php echo nl2br(htmlspecialchars($msg['admin_reply'])); ?>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-16 border border-dashed border-caribe-border rounded-2xl bg-caribe-primary/5">
                        <h3 class="font-serif text-xl font-bold text-caribe-primary mb-2">No ha realizado consultas</h3>
                        <p class="font-sans text-xs text-caribe-primary/70 mb-4">Explore nuestro catálogo, elija un destino de ensueño y envíenos sus preguntas.</p>
                        <a 
                            href="index.php" 
                            class="inline-block py-2 px-5 bg-caribe-primary hover:bg-[#3d3733] text-white text-[11px] font-bold uppercase tracking-widest rounded-xl transition-all"
                        >
                            Explorar Catálogo
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
