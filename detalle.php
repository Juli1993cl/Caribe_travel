<?php
require_once 'config.php';

$id = trim($_GET['id'] ?? '');

if (empty($id)) {
    header("Location: index.php");
    exit;
}

$db = getDBConnection();

// Obtener datos del destino
$stmt = $db->prepare("SELECT * FROM destinations WHERE id = ?");
$stmt->execute([$id]);
$destination = $stmt->fetch();

if (!$destination) {
    header("Location: index.php");
    exit;
}

// Obtener opciones de hospedaje para este destino
$stmt = $db->prepare("SELECT * FROM lodging_options WHERE destination_id = ? ORDER BY pricePerNight ASC");
$stmt->execute([$id]);
$lodgings = $stmt->fetchAll();

// Obtener atractivos turísticos
$stmt = $db->prepare("SELECT * FROM tourist_spots WHERE destination_id = ? ORDER BY id ASC");
$stmt->execute([$id]);
$spots = $stmt->fetchAll();

// Obtener Kits de viaje
$stmt = $db->prepare("SELECT * FROM travel_kits WHERE destination_id = ? ORDER BY id ASC");
$stmt->execute([$id]);
$kits = $stmt->fetchAll();

// Para cada kit, obtener sus actividades
foreach ($kits as &$kit) {
    $act_stmt = $db->prepare("SELECT activity FROM travel_kit_activities WHERE kit_id = ? ORDER BY id ASC");
    $act_stmt->execute([$kit['id']]);
    $kit['activities'] = $act_stmt->fetchAll(PDO::FETCH_COLUMN);
}
unset($kit); // deshacer referencia

$msg_success = '';
$msg_error = '';

// Procesar formulario de envío de mensajes/consultas
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_inquiry'])) {
    if (!isLoggedIn()) {
        $msg_error = 'Debe iniciar sesión para enviar una consulta.';
    } else {
        $inquiry_text = trim($_POST['inquiry_text'] ?? '');
        if (empty($inquiry_text)) {
            $msg_error = 'Por favor escriba su consulta antes de enviar.';
        } else {
            $stmt = $db->prepare("INSERT INTO messages (user_id, destination_id, user_name, content, created_at) VALUES (?, ?, ?, ?, NOW())");
            $userName = $_SESSION['user_name'] ?? $_SESSION['username'] ?? 'Usuario';
            if ($stmt->execute([$_SESSION['user_id'], $id, $userName, $inquiry_text])) {
                $msg_success = '¡Su consulta ha sido enviada con éxito! El administrador le responderá pronto en la sección "Mis Consultas".';
            } else {
                $msg_error = 'Ocurrió un error al enviar su consulta. Intente nuevamente.';
            }
        }
    }
}

$current_currency = getActiveCurrency();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($destination['name']); ?> - Guía Editorial</title>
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

            <div class="flex items-center gap-4 lg:gap-6">
                <a href="index.php" class="font-sans text-xs font-bold uppercase tracking-wider text-caribe-primary/80 hover:text-caribe-success transition-colors">
                    &larr; Volver al Catálogo
                </a>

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
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <!-- Hero Cover image -->
        <section class="relative h-[45vh] bg-caribe-primary/20">
            <img 
                src="<?php echo htmlspecialchars($destination['image']); ?>" 
                alt="<?php echo htmlspecialchars($destination['name']); ?>" 
                referrerpolicy="no-referrer"
                class="w-full h-full object-cover"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/15 to-transparent flex items-end">
                <div class="max-w-6xl mx-auto w-full px-4 pb-10 text-white">
                    <span class="font-sans text-xs uppercase tracking-widest text-caribe-tertiary font-bold bg-caribe-success/30 px-3.5 py-1 rounded-full backdrop-blur-sm border border-white/20">
                        <?php echo htmlspecialchars($destination['department']); ?>
                    </span>
                    <h1 class="font-serif text-4xl lg:text-5xl font-bold tracking-tight text-white mt-3 !text-white">
                        <?php echo htmlspecialchars($destination['name']); ?>
                    </h1>
                </div>
            </div>
        </section>

        <div class="max-w-6xl mx-auto px-4 py-12">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <!-- Left Column: Details, Spots, Kits -->
                <div class="lg:col-span-7 space-y-12">
                    
                    <!-- Long Description -->
                    <div class="space-y-4">
                        <h3 class="font-serif text-2xl font-bold tracking-tight border-b border-caribe-border pb-3">
                            Sobre este destino
                        </h3>
                        <p class="font-sans text-sm text-caribe-primary/90 leading-relaxed">
                            <?php echo nl2br(htmlspecialchars($destination['longDescription'])); ?>
                        </p>
                    </div>

                    <!-- Tourist Spots (Atractivos) -->
                    <div class="space-y-6">
                        <h3 class="font-serif text-2xl font-bold tracking-tight border-b border-caribe-border pb-3">
                            Atractivos Imperdibles
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <?php foreach ($spots as $spot): ?>
                                <div class="bg-white rounded-2xl overflow-hidden border border-caribe-border flex flex-col shadow-sm">
                                    <div class="aspect-video relative overflow-hidden bg-caribe-primary/10">
                                        <img 
                                            src="<?php echo htmlspecialchars($spot['image']); ?>" 
                                            alt="<?php echo htmlspecialchars($spot['name']); ?>" 
                                            referrerpolicy="no-referrer"
                                            class="w-full h-full object-cover"
                                        />
                                    </div>
                                    <div class="p-5 space-y-1.5">
                                        <h4 class="font-serif text-base font-bold text-caribe-success">
                                            <?php echo htmlspecialchars($spot['name']); ?>
                                        </h4>
                                        <p class="font-sans text-xs text-caribe-primary/80 leading-relaxed">
                                            <?php echo htmlspecialchars($spot['description']); ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Travel Kit -->
                    <?php foreach ($kits as $kit): ?>
                        <div class="bg-white rounded-3xl border border-caribe-border p-8 space-y-6 shadow-sm">
                            <div class="space-y-1">
                                <span class="font-sans text-[10px] font-bold uppercase tracking-widest text-caribe-secondary">
                                    Curaduría de Itinerario
                                </span>
                                <h3 class="font-serif text-2xl font-bold">
                                    <?php echo htmlspecialchars($kit['title']); ?>
                                </h3>
                                <p class="font-sans text-xs text-caribe-primary/75">
                                    <?php echo htmlspecialchars($kit['description']); ?>
                                </p>
                            </div>

                            <div class="border-t border-caribe-border/60 pt-4 space-y-4">
                                <?php foreach ($kit['activities'] as $index => $act): ?>
                                    <div class="flex gap-4">
                                        <span class="w-6 h-6 rounded-full bg-caribe-tertiary text-caribe-success font-sans text-xs font-bold flex items-center justify-center shrink-0">
                                            <?php echo $index + 1; ?>
                                        </span>
                                        <p class="font-sans text-xs text-caribe-primary/85 leading-relaxed pt-0.5">
                                            <?php echo htmlspecialchars($act); ?>
                                        </p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Consultas al Administrador / Buzón de Consultas -->
                    <div id="consulta-seccion" class="bg-white rounded-3xl border border-caribe-border p-8 space-y-6 shadow-sm">
                        <div class="space-y-1">
                            <h3 class="font-serif text-xl font-bold">¿Tiene preguntas sobre <?php echo htmlspecialchars($destination['name']); ?>?</h3>
                            <p class="font-sans text-xs text-caribe-primary/60">Consulte de forma directa al administrador sobre tarifas especiales, transporte o sugerencias adicionales.</p>
                        </div>

                        <?php if (!empty($msg_success)): ?>
                            <div class="p-4 bg-green-50 border border-green-200 text-caribe-success text-xs rounded-xl font-sans font-semibold leading-relaxed">
                                <?php echo htmlspecialchars($msg_success); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($msg_error)): ?>
                            <div class="p-4 bg-red-50 border border-red-200 text-caribe-error text-xs rounded-xl font-sans font-semibold">
                                <?php echo htmlspecialchars($msg_error); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (isLoggedIn()): ?>
                            <form method="POST" action="detalle.php?id=<?php echo urlencode($id); ?>#consulta-seccion" class="space-y-4">
                                <div>
                                    <textarea 
                                        name="inquiry_text" 
                                        rows="4" 
                                        required
                                        placeholder="Escriba su consulta detallada aquí... Ej: Quisiera saber si este destino es apto para niños pequeños o si hay facilidades de transporte."
                                        class="w-full p-4 bg-caribe-canvas border border-caribe-border rounded-xl font-sans text-xs text-caribe-primary placeholder-caribe-primary/45 focus:outline-none focus:border-caribe-secondary"
                                    ></textarea>
                                </div>
                                <button 
                                    type="submit" 
                                    name="submit_inquiry"
                                    class="py-2.5 px-6 bg-caribe-primary hover:bg-[#3d3733] text-white text-xs font-bold uppercase tracking-wider rounded-xl transition duration-300 shadow-sm"
                                >
                                    Enviar Consulta al Administrador
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="p-5 bg-caribe-canvas rounded-2xl border border-caribe-border text-center space-y-3">
                                <p class="font-sans text-xs text-caribe-primary/75 leading-relaxed">
                                    Debe estar registrado e iniciar sesión para poder realizar consultas personalizadas al administrador.
                                </p>
                                <a 
                                    href="login.php" 
                                    class="inline-block py-2 px-5 bg-caribe-primary hover:bg-[#3d3733] text-white text-[11px] font-bold uppercase tracking-widest rounded-xl transition-all"
                                >
                                    Iniciar Sesión
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>

                <!-- Right Column: Interactive Budget Calculator & Flight Info -->
                <div class="lg:col-span-5 space-y-8 lg:sticky lg:top-24 h-fit">
                    
                    <!-- Flight Details Card -->
                    <div class="bg-white rounded-3xl border border-caribe-border p-6 space-y-4 shadow-sm">
                        <h4 class="font-serif text-lg font-bold">Información de Vuelo</h4>
                        <div class="border-t border-caribe-border/50 pt-4 space-y-3.5">
                            <div class="flex items-start justify-between text-xs">
                                <span class="text-caribe-primary/50 font-bold uppercase tracking-wider text-[10px]">Aeropuerto de Llegada</span>
                                <span class="text-right font-semibold text-caribe-primary max-w-[200px]"><?php echo htmlspecialchars($destination['airport']); ?></span>
                            </div>
                            <div class="flex items-start justify-between text-xs">
                                <span class="text-caribe-primary/50 font-bold uppercase tracking-wider text-[10px]">Código IATA</span>
                                <span class="font-mono bg-caribe-primary/5 border border-caribe-border/50 rounded px-1.5 py-0.5 font-bold text-caribe-success"><?php echo htmlspecialchars($destination['airportCode']); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Real-time Budget Calculator (Estimador de Presupuesto) -->
                    <div class="bg-white rounded-3xl border border-caribe-border p-6 space-y-6 shadow-sm">
                        <div class="border-b border-caribe-border/50 pb-3">
                            <h4 class="font-serif text-xl font-bold">Estimador de Presupuesto</h4>
                            <p class="font-sans text-[11px] text-caribe-primary/50 mt-1">Calcule sus gastos estimados según sus planes de viaje.</p>
                        </div>

                        <!-- Form/Interactive controls -->
                        <div class="space-y-4">
                            
                            <!-- Select Lodging -->
                            <div class="space-y-2">
                                <label class="block font-sans text-xs font-bold uppercase tracking-wider text-caribe-primary/50">Tipo de Hospedaje</label>
                                <div class="grid grid-cols-1 gap-2.5">
                                    <?php foreach ($lodgings as $index => $lodg): ?>
                                        <label 
                                            class="flex items-center justify-between p-3 border rounded-xl cursor-pointer transition-all duration-200 hover:border-caribe-secondary bg-caribe-canvas/50"
                                            id="lodging-label-<?php echo $index; ?>"
                                        >
                                            <div class="flex items-center gap-3">
                                                <input 
                                                    type="radio" 
                                                    name="calculator_lodging" 
                                                    value="<?php echo $lodg['pricePerNight']; ?>" 
                                                    <?php echo $index === 1 ? 'checked' : ''; ?>
                                                    class="text-caribe-success focus:ring-caribe-secondary h-4 w-4 border-caribe-border"
                                                    onchange="calculateBudget()"
                                                >
                                                <div class="text-left">
                                                    <span class="block text-xs font-bold capitalize text-caribe-success"><?php echo htmlspecialchars($lodg['type']); ?></span>
                                                    <span class="block text-[10px] text-caribe-primary/70 line-clamp-1 max-w-[200px]" title="<?php echo htmlspecialchars($lodg['name']); ?>">
                                                        <?php echo htmlspecialchars($lodg['name']); ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="font-serif text-sm font-bold block" id="lodg-val-<?php echo $index; ?>" data-usd="<?php echo $lodg['pricePerNight']; ?>">
                                                    <?php echo formatCurrency($lodg['pricePerNight']); ?>
                                                </span>
                                                <span class="text-[9px] text-caribe-primary/40 block">/ noche</span>
                                            </div>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Nights Slider -->
                            <div class="space-y-1.5">
                                <div class="flex justify-between items-center text-xs">
                                    <span class="font-sans font-bold uppercase tracking-wider text-caribe-primary/50">Noches</span>
                                    <span class="font-bold font-mono text-caribe-success" id="nights-display">3</span>
                                </div>
                                <input 
                                    type="range" 
                                    id="nights-slider" 
                                    min="1" 
                                    max="14" 
                                    value="3" 
                                    class="w-full h-1.5 bg-caribe-border rounded-lg appearance-none cursor-pointer accent-caribe-success"
                                    oninput="updateNights(this.value)"
                                >
                            </div>

                            <!-- Guests Slider -->
                            <div class="space-y-1.5">
                                <div class="flex justify-between items-center text-xs">
                                    <span class="font-sans font-bold uppercase tracking-wider text-caribe-primary/50">Viajeros</span>
                                    <span class="font-bold font-mono text-caribe-success" id="guests-display">2</span>
                                </div>
                                <input 
                                    type="range" 
                                    id="guests-slider" 
                                    min="1" 
                                    max="10" 
                                    value="2" 
                                    class="w-full h-1.5 bg-caribe-border rounded-lg appearance-none cursor-pointer accent-caribe-success"
                                    oninput="updateGuests(this.value)"
                                >
                            </div>

                        </div>

                        <!-- Budget breakdown card -->
                        <div class="bg-caribe-primary p-6 rounded-2xl text-white space-y-4">
                            <div class="space-y-2.5 text-xs border-b border-white/20 pb-4">
                                <div class="flex justify-between">
                                    <span class="text-white/70">Hospedaje (<span id="rooms-display">1</span> hab.):</span>
                                    <span class="font-bold" id="breakdown-lodging">$0</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-white/70">Alimentación estimada:</span>
                                    <span class="font-bold" id="breakdown-food">$0</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-white/70">Actividades y transporte:</span>
                                    <span class="font-bold" id="breakdown-activities">$0</span>
                                </div>
                            </div>

                            <div>
                                <span class="text-[10px] uppercase tracking-widest text-caribe-tertiary font-bold block">
                                    Costo Estimado Total
                                </span>
                                <span class="font-serif text-3xl font-extrabold block mt-1 text-white" id="breakdown-total">
                                    $0
                                </span>
                                <span class="text-[10px] text-white/50 block mt-1">
                                    *(No incluye tiquetes de avión)
                                </span>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </main>

    <!-- Interactive Budget Calculation Script -->
    <script>
        // Obtener variables de costo desde PHP
        const averageFoodCostPerDay = <?php echo (int)$destination['averageFoodCostPerDay']; ?>;
        const averageActivityCostPerDay = <?php echo (int)$destination['averageActivityCostPerDay']; ?>;
        const activeCurrency = "<?php echo $current_currency; ?>";
        const exchangeRate = <?php echo getExchangeRate(); ?>;

        function updateNights(val) {
            document.getElementById('nights-display').innerText = val;
            calculateBudget();
        }

        function updateGuests(val) {
            document.getElementById('guests-display').innerText = val;
            // Calcular número de habitaciones (1 por cada 2 huéspedes, mínimo 1)
            const rooms = Math.ceil(val / 2);
            document.getElementById('rooms-display').innerText = rooms;
            calculateBudget();
        }

        function formatJSValue(amountInUSD) {
            if (activeCurrency === 'COP') {
                const converted = amountInUSD * exchangeRate;
                return '$' + new Intl.NumberFormat('es-CO', { minimumFractionDigits: 0 }).format(converted) + ' COP';
            } else {
                return '$' + new Intl.NumberFormat('en-US', { minimumFractionDigits: 0 }).format(amountInUSD) + ' USD';
            }
        }

        function calculateBudget() {
            const nights = parseInt(document.getElementById('nights-slider').value);
            const guests = parseInt(document.getElementById('guests-slider').value);
            const rooms = Math.ceil(guests / 2);

            // Obtener el precio por noche seleccionado
            const selectedLodgingRadio = document.querySelector('input[name="calculator_lodging"]:checked');
            const pricePerNight = selectedLodgingRadio ? parseInt(selectedLodgingRadio.value) : 0;

            const lodgingTotal = pricePerNight * nights * rooms;
            const foodTotal = averageFoodCostPerDay * nights * guests;
            const activityTotal = averageActivityCostPerDay * guests;
            const total = lodgingTotal + foodTotal + activityTotal;

            // Actualizar interfaz
            document.getElementById('breakdown-lodging').innerText = formatJSValue(lodgingTotal);
            document.getElementById('breakdown-food').innerText = formatJSValue(foodTotal);
            document.getElementById('breakdown-activities').innerText = formatJSValue(activityTotal);
            document.getElementById('breakdown-total').innerText = formatJSValue(total);
        }

        // Ejecutar primer cálculo al cargar la página
        window.addEventListener('DOMContentLoaded', () => {
            calculateBudget();
        });
    </script>
</body>
</html>
