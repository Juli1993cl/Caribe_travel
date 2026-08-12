<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Por favor complete todos los campos.';
    } else {
        $db = getDBConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Establecer sesión
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            // Redirección condicional
            if ($user['role'] === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = 'Credenciales incorrectas. Verifique su correo o contraseña.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Caribe Travel</title>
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
        h1, h2, h3 {
            color: #5A624E !important;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-3xl border border-caribe-border overflow-hidden shadow-sm">
        <div class="p-8 space-y-6">
            <div class="text-center space-y-2">
                <a href="index.php" class="inline-block">
                    <span class="font-serif text-2xl font-extrabold tracking-tight text-caribe-success">
                        CARIBE <span class="text-caribe-secondary">TRAVEL</span>
                    </span>
                </a>
                <h2 class="font-serif text-2xl font-bold tracking-tight mt-4">Bienvenido de nuevo</h2>
                <p class="font-sans text-xs text-caribe-primary/60">
                    Planifique, consulte y prepare su viaje al Caribe colombiano
                </p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="p-3.5 bg-red-50 border border-red-200 text-caribe-error text-xs rounded-xl font-sans font-semibold">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" class="space-y-4">
                <div>
                    <label class="block font-sans text-xs font-bold uppercase tracking-wider text-caribe-primary/70 mb-1.5">
                        Correo Electrónico
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        required 
                        placeholder="usuario@caribe.com"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        class="w-full px-4 py-2.5 bg-caribe-canvas border border-caribe-border rounded-xl font-sans text-sm text-caribe-primary placeholder-caribe-primary/45 focus:outline-none focus:border-caribe-secondary"
                    >
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="block font-sans text-xs font-bold uppercase tracking-wider text-caribe-primary/70">
                            Contraseña
                        </label>
                    </div>
                    <input 
                        type="password" 
                        name="password" 
                        required 
                        placeholder="••••••••"
                        class="w-full px-4 py-2.5 bg-caribe-canvas border border-caribe-border rounded-xl font-sans text-sm text-caribe-primary placeholder-caribe-primary/45 focus:outline-none focus:border-caribe-secondary"
                    >
                </div>

                <button 
                    type="submit" 
                    class="w-full py-3 bg-caribe-primary hover:bg-[#3d3733] text-white font-sans font-bold text-xs uppercase tracking-wider rounded-xl transition duration-300"
                >
                    Ingresar de forma segura
                </button>
            </form>

            <div class="text-center pt-2">
                <p class="font-sans text-xs text-caribe-primary/70">
                    ¿No tiene cuenta? 
                    <a href="register.php" class="text-caribe-success font-bold hover:underline">Registrarse aquí</a>
                </p>
            </div>

            <!-- Demo accounts hint -->
            <div class="border-t border-caribe-border pt-4 mt-6 space-y-2">
                <p class="text-[10px] uppercase tracking-widest font-bold text-caribe-primary/40 text-center">
                    Cuentas de prueba preconfiguradas:
                </p>
                <div class="grid grid-cols-2 gap-2 text-[11px] font-sans">
                    <div class="bg-caribe-canvas p-2.5 rounded-xl border border-caribe-border">
                        <p class="font-bold text-caribe-success">Usuario estándar</p>
                        <p class="text-caribe-primary/75">user@caribe.com</p>
                        <p class="text-caribe-primary/75 font-mono text-[10px]">Pass: 123456</p>
                    </div>
                    <div class="bg-caribe-canvas p-2.5 rounded-xl border border-caribe-border">
                        <p class="font-bold text-caribe-success">Administrador</p>
                        <p class="text-caribe-primary/75">admin@caribe.com</p>
                        <p class="text-caribe-primary/75 font-mono text-[10px]">Pass: admin123</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
