<?php
require_once 'config.php';

// Procesar cambio de moneda mediante parámetro GET
if (isset($_GET['set_currency'])) {
    $c = strtoupper($_GET['set_currency']);
    if ($c === 'USD' || $c === 'COP') {
        $_SESSION['currency'] = $c;
        setcookie('caribetravel_currency', $c, time() + (86400 * 30), "/"); // persistir por 30 días
    }
    header("Location: index.php");
    exit;
}

$db = getDBConnection();

// Obtener todos los departamentos únicos para los filtros
$dept_stmt = $db->query("SELECT DISTINCT department FROM destinations ORDER BY department ASC");
$departments = $dept_stmt->fetchAll(PDO::FETCH_COLUMN);

// Parámetros de búsqueda y filtros
$search = trim($_GET['q'] ?? '');
$active_dept = trim($_GET['dept'] ?? 'Todos');

// Construir la consulta de destinos dinámicamente
$query = "SELECT * FROM destinations";
$params = [];
$where_clauses = [];

if (!empty($search)) {
    $where_clauses[] = "(name LIKE :q OR description LIKE :q OR department LIKE :q)";
    $params['q'] = '%' . $search . '%';
}

if (!empty($active_dept) && $active_dept !== 'Todos') {
    $where_clauses[] = "department = :dept";
    $params['dept'] = $active_dept;
}

if (!empty($where_clauses)) {
    $query .= " WHERE " . implode(" AND ", $where_clauses);
}

$query .= " ORDER BY name ASC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$destinations = $stmt->fetchAll();

$current_currency = getActiveCurrency();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caribe Travel - Guía Editorial</title>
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
        h1, h2, h3, .font-serif {
            color: #5A624E !important;
        }
        .group:hover .group-hover\:text-caribe-secondary {
            color: #6B705C !important;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-caribe-canvas text-caribe-primary font-sans antialiased">

    <!-- Header Navigation -->
    <header class="border-b border-caribe-border bg-white sticky top-0 z-40 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 h-20 flex items-center justify-between">
            
            <!-- Logo -->
            <a href="index.php" class="flex items-center gap-2 group">
                <span class="font-serif text-xl lg:text-2xl font-extrabold tracking-tight text-caribe-success group-hover:text-caribe-secondary transition-colors duration-300">
                    CARIBE <span class="text-caribe-secondary group-hover:text-caribe-success transition-colors duration-300">TRAVEL</span>
                </span>
            </a>

            <!-- Navigation Actions -->
            <div class="flex items-center gap-4 lg:gap-6">
                
                <!-- Pestañas de Navegación del Usuario -->
                <?php if (isLoggedIn()): ?>
                    <a href="mensajes.php" class="font-sans text-xs font-bold uppercase tracking-wider text-caribe-primary/80 hover:text-caribe-success transition-colors">
                        Mis Consultas
                    </a>
                <?php endif; ?>

                <?php if (isAdmin()): ?>
                    <a href="admin/index.php" class="px-3 py-1.5 bg-caribe-success hover:bg-caribe-secondary text-white rounded-lg font-sans text-[11px] font-bold uppercase tracking-wider transition-all">
                        Panel Administrador
                    </a>
                <?php endif; ?>

                <div class="h-4 w-px bg-caribe-border hidden sm:block"></div>

                <!-- Currency Selector (Cambio manual de moneda con geolocalización simulada) -->
                <div class="flex items-center gap-1.5">
                    <span class="text-[10px] text-caribe-primary/50 font-sans font-bold hidden lg:inline-block">Moneda:</span>
                    <div class="flex items-center bg-caribe-primary/5 rounded-xl p-0.5 border border-caribe-border/60">
                        <a 
                            href="?set_currency=COP" 
                            class="px-2 py-1 text-[10px] font-bold rounded-lg uppercase tracking-wider transition-all <?php echo $current_currency === 'COP' ? 'bg-caribe-primary text-white shadow-sm' : 'text-caribe-primary/60 hover:text-caribe-primary'; ?>"
                            title="Pesos Colombianos - Geolocalización: Colombia"
                        >
                            COP ($)
                        </a>
                        <a 
                            href="?set_currency=USD" 
                            class="px-2 py-1 text-[10px] font-bold rounded-lg uppercase tracking-wider transition-all <?php echo $current_currency === 'USD' ? 'bg-caribe-primary text-white shadow-sm' : 'text-caribe-primary/60 hover:text-caribe-primary'; ?>"
                            title="Dólares Americanos - Geolocalización: Estados Unidos"
                        >
                            USD ($)
                        </a>
                    </div>
                </div>

                <div class="h-4 w-px bg-caribe-border"></div>

                <!-- Sesión de Usuario -->
                <div class="flex items-center gap-3">
                    <?php if (isLoggedIn()): ?>
                        <div class="text-right hidden md:block">
                            <p class="font-sans text-[10px] text-caribe-primary/50 uppercase tracking-wider font-bold">Sesión activa</p>
                            <p class="font-sans text-xs font-bold text-caribe-success"><?php echo htmlspecialchars($_SESSION['user_name'] ?? $_SESSION['username'] ?? 'Usuario'); ?></p>
                        </div>
                        <a 
                            href="logout.php" 
                            class="py-2 px-3.5 border border-caribe-border bg-caribe-canvas hover:bg-red-50 hover:text-caribe-error rounded-xl font-sans text-xs font-bold uppercase tracking-wider transition-all cursor-pointer"
                        >
                            Salir
                        </a>
                    <?php else: ?>
                        <a 
                            href="login.php" 
                            class="py-2 px-4 bg-caribe-primary hover:bg-[#3d3733] text-white rounded-xl font-sans text-xs font-bold uppercase tracking-wider transition-all cursor-pointer shadow-sm text-center"
                        >
                            Ingresar
                        </a>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow">
        
        <div class="max-w-6xl mx-auto px-4 py-8">
            
            <!-- Asymmetrical Hero Section -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center mb-20 mt-4">
                <div class="lg:col-span-6 space-y-6">
                    <span class="font-sans text-xs uppercase tracking-widest text-caribe-secondary font-bold">
                        Inspiración para tu Próximo Viaje (Versión PHP & MySQL)
                    </span>
                    <h1 class="font-serif text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                        Descubra el misticismo del Caribe colombiano
                    </h1>
                    <p class="font-sans text-base text-caribe-primary/85 leading-relaxed max-w-lg">
                        Playas de arena de coral, majestuosos desiertos de dunas que susurran al mar, la montaña costera más alta del mundo y ciudades amuralladas repletas de música y realismo mágico.
                    </p>
                    <div class="pt-2">
                        <a
                            href="#destinos"
                            class="inline-flex items-center gap-2 py-3 px-6 bg-caribe-primary text-[#FAF8F5] hover:bg-caribe-secondary text-sm font-semibold rounded-lg transition-all duration-300 shadow-sm"
                        >
                            Explorar Destinos
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <div class="rounded-3xl overflow-hidden aspect-[4/3] w-full border border-caribe-border shadow-sm">
                        <img
                            src="https://images.unsplash.com/photo-1589308078059-be1415eab4c3?auto=format&fit=crop&q=80&w=1200"
                            alt="Atardecer tropical en las playas del Caribe"
                            referrerPolicy="no-referrer"
                            class="w-full h-full object-cover transition-transform duration-700 hover:scale-102"
                        />
                    </div>
                </div>
            </section>

            <!-- Catalog Section Header & Search/Filters -->
            <section id="destinos" class="scroll-mt-24 mb-12 border-t border-caribe-border/60 pt-16">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
                    <div>
                        <h2 class="font-serif text-3xl font-bold tracking-tight">
                            Catálogo de Destinos
                        </h2>
                        <p class="font-sans text-sm text-caribe-primary/75 mt-1">
                            Explore y planifique su itinerario por los destinos más icónicos del Caribe.
                        </p>
                    </div>

                    <!-- Clean Search Form -->
                    <form method="GET" action="index.php#destinos" class="relative w-full md:w-80">
                        <?php if ($active_dept !== 'Todos'): ?>
                            <input type="hidden" name="dept" value="<?php echo htmlspecialchars($active_dept); ?>">
                        <?php endif; ?>
                        <input
                            type="text"
                            name="q"
                            placeholder="Buscar por ciudad, región o departamento..."
                            value="<?php echo htmlspecialchars($search); ?>"
                            class="w-full py-2.5 pl-4 pr-10 bg-[#FAF8F5] border border-caribe-border rounded-xl font-sans text-sm text-caribe-primary placeholder-caribe-primary/50 focus:outline-none focus:border-caribe-secondary focus:ring-1 focus:ring-caribe-secondary/30 transition-all duration-200"
                        />
                        <button type="submit" class="absolute right-3.5 top-3 w-4 h-4 text-caribe-primary/50 focus:outline-none">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Filter Pills -->
                <div class="flex flex-wrap gap-2 mb-10 pb-2 border-b border-caribe-border/40">
                    <a
                        href="?dept=Todos<?php echo !empty($search) ? '&q=' . urlencode($search) : ''; ?>#destinos"
                        class="px-4 py-2 rounded-full font-sans text-xs font-semibold uppercase tracking-wider transition-all duration-300 border <?php echo $active_dept === 'Todos' ? 'bg-caribe-primary text-[#FAF8F5] border-caribe-primary' : 'bg-transparent text-caribe-primary border-caribe-border hover:border-caribe-primary'; ?>"
                    >
                        Todos
                    </a>
                    <?php foreach ($departments as $dept): ?>
                        <a
                            href="?dept=<?php echo urlencode($dept); ?><?php echo !empty($search) ? '&q=' . urlencode($search) : ''; ?>#destinos"
                            class="px-4 py-2 rounded-full font-sans text-xs font-semibold uppercase tracking-wider transition-all duration-300 border <?php echo $active_dept === $dept ? 'bg-caribe-primary text-[#FAF8F5] border-caribe-primary' : 'bg-transparent text-caribe-primary border-caribe-border hover:border-caribe-primary'; ?>"
                        >
                            <?php echo htmlspecialchars($dept); ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <!-- Destination Grid -->
                <?php if (!empty($destinations)): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <?php foreach ($destinations as $dest): ?>
                            <!-- Destination Card -->
                            <article class="bg-white rounded-3xl overflow-hidden border border-caribe-border hover:border-caribe-secondary transition-all duration-300 flex flex-col group h-full shadow-sm">
                                <div class="relative aspect-[3/2] overflow-hidden bg-caribe-primary/10">
                                    <img
                                        src="<?php echo htmlspecialchars($dest['image']); ?>"
                                        alt="<?php echo htmlspecialchars($dest['name']); ?>"
                                        referrerpolicy="no-referrer"
                                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                    />
                                    <span class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-3 py-1 rounded-full font-sans text-[10px] font-bold uppercase tracking-wider text-caribe-success shadow-sm">
                                        <?php echo htmlspecialchars($dest['department']); ?>
                                    </span>
                                </div>
                                <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                                    <div class="space-y-2">
                                        <h3 class="font-serif text-xl font-bold text-caribe-success group-hover:text-caribe-secondary transition-colors duration-300">
                                            <?php echo htmlspecialchars($dest['name']); ?>
                                        </h3>
                                        <p class="font-sans text-xs text-caribe-primary/80 leading-relaxed line-clamp-3">
                                            <?php echo htmlspecialchars($dest['description']); ?>
                                        </p>
                                    </div>

                                    <div class="pt-4 border-t border-caribe-border/50 flex items-center justify-between">
                                        <div class="text-left">
                                            <span class="text-[9px] uppercase tracking-wider text-caribe-primary/50 font-bold block">Vuelos directos</span>
                                            <span class="text-xs font-semibold text-caribe-primary font-mono bg-caribe-primary/5 px-2 py-0.5 rounded-lg border border-caribe-border/40">
                                                <?php echo htmlspecialchars($dest['airportCode']); ?>
                                            </span>
                                        </div>
                                        <a
                                            href="detalle.php?id=<?php echo urlencode($dest['id']); ?>"
                                            class="py-2 px-4 bg-caribe-primary text-white font-sans font-bold text-xs rounded-xl hover:bg-[#3d3733] uppercase tracking-wider transition-all"
                                        >
                                            Ver Detalles
                                        </a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-16 border border-dashed border-caribe-border rounded-2xl bg-caribe-primary/5">
                        <h3 class="font-serif text-xl font-bold text-caribe-primary mb-2">
                            No se encontraron destinos
                        </h3>
                        <p class="font-sans text-sm text-caribe-primary/70">
                            Pruebe buscando otros términos o seleccione un departamento diferente.
                        </p>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Travel Advice Section -->
            <section id="consejos" class="scroll-mt-24 border-t border-caribe-border/60 pt-16 mb-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                    <div class="lg:col-span-1 space-y-4">
                        <span class="font-sans text-xs uppercase tracking-widest text-caribe-secondary font-bold">
                            Preparación de Viaje
                        </span>
                        <h2 class="font-serif text-3xl font-bold tracking-tight">
                            Consejos prácticos para tu aventura
                        </h2>
                        <p class="font-sans text-sm text-caribe-primary/80 leading-relaxed">
                            El Caribe es un territorio vibrante pero requiere cierta preparación para disfrutarlo respetuosamente y con total comodidad.
                        </p>
                    </div>
                    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="p-6 rounded-2xl border border-caribe-border bg-white space-y-2 shadow-sm">
                            <h4 class="font-serif text-lg font-bold">Clima y Vestimenta</h4>
                            <p class="font-sans text-xs text-caribe-primary/85 leading-relaxed">
                                Predomina el clima cálido tropical (28°C - 34°C). Use prendas de lino o algodón fresco de colores claros, sombrero de ala ancha, lentes de sol y bloqueador solar biodegradable para proteger los ecosistemas marinos.
                            </p>
                        </div>
                        <div class="p-6 rounded-2xl border border-caribe-border bg-white space-y-2 shadow-sm">
                            <h4 class="font-serif text-lg font-bold">Respeto Intercultural</h4>
                            <p class="font-sans text-xs text-caribe-primary/85 leading-relaxed">
                                Al visitar la Sierra Nevada o La Guajira, recuerde que camina por territorios sagrados de comunidades indígenas (Koguis, Arhuacos, Wayuu). Respete sus costumbres, pida autorización antes de tomar fotografías.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- Editorial Footer -->
    <footer class="bg-white border-t border-caribe-border mt-16">
        <div class="max-w-6xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 border-b border-caribe-border/50 pb-12">
                <div class="space-y-4">
                    <span class="font-serif text-xl font-extrabold tracking-tight text-caribe-success">
                        CARIBE <span class="text-caribe-secondary">TRAVEL</span>
                    </span>
                    <p class="font-sans text-xs text-caribe-primary/75 leading-relaxed max-w-xs">
                        Una guía de curaduría de viajes para redescubrir el misticismo, los colores, la arena y el realismo mágico que adorna la costa norte de Colombia.
                    </p>
                </div>
                <div class="space-y-4">
                    <h4 class="font-sans text-xs font-bold uppercase tracking-widest text-caribe-primary/60">Destinos Destacados</h4>
                    <ul class="font-sans text-xs space-y-2.5">
                        <li><a href="detalle.php?id=cartagena" class="hover:text-caribe-success transition-all">Cartagena de Indias</a></li>
                        <li><a href="detalle.php?id=tayrona" class="hover:text-caribe-success transition-all">Parque Nacional Tayrona</a></li>
                        <li><a href="detalle.php?id=guajira" class="hover:text-caribe-success transition-all">Desierto de La Guajira</a></li>
                    </ul>
                </div>
                <div class="space-y-4">
                    <h4 class="font-sans text-xs font-bold uppercase tracking-widest text-caribe-primary/60">Soporte y Contacto</h4>
                    <p class="font-sans text-xs text-caribe-primary/75 leading-relaxed">
                        ¿Preguntas sobre hospedaje o itinerarios? Inicie sesión y envíe una consulta directa a nuestros expertos en viajes locales.
                    </p>
                </div>
            </div>
            <div class="pt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-[11px] text-caribe-primary/60 font-sans">
                <p>&copy; <?php echo date('Y'); ?> Caribe Travel. Diseñado con curaduría editorial.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:underline">Políticas de Privacidad</a>
                    <a href="#" class="hover:underline">Términos del Servicio</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Script de geolocalización de moneda automática en el cliente en caso de que no tenga cookies -->
    <script>
        // Si no existe la cookie de moneda, intentamos inferir del navegador y guardarla
        function detectAndSetCurrency() {
            const hasCookie = document.cookie.split(';').some((item) => item.trim().startsWith('caribetravel_currency='));
            if (!hasCookie) {
                const tz = Intl.DateTimeFormat().resolvedOptions().timeZone;
                const lang = navigator.language || '';
                let detected = 'USD';
                if (tz.toLowerCase().includes('bogota') || lang.toLowerCase().includes('es-co') || lang.toLowerCase().includes('co')) {
                    detected = 'COP';
                }
                // Guardar cookie por 30 días
                const d = new Date();
                d.setTime(d.getTime() + (30*24*60*60*1000));
                document.cookie = "caribetravel_currency=" + detected + ";expires=" + d.toUTCString() + ";path=/";
                // Recargar con la nueva cookie si es diferente del default de PHP si queremos sincronía perfecta
                if (detected === 'COP') {
                    window.location.reload();
                }
            }
        }
        window.addEventListener('DOMContentLoaded', detectAndSetCurrency);
    </script>
</body>
</html>
