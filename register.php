<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Por favor complete todos los campos.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Por favor introduzca un correo electrónico válido.';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } elseif ($password !== $confirm_password) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        $db = getDBConnection();
        
        // Verificar si el correo ya existe
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'El correo electrónico ya se encuentra registrado.';
        } else {
            // Guardar usuario con contraseña encriptada
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
            
            if ($stmt->execute([$name, $email, $hashed_password])) {
                $success = '¡Registro exitoso! Ya puede iniciar sesión.';
            } else {
                $error = 'Ocurrió un error inesperado al registrar el usuario.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - Caribe Travel</title>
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
                <h2 class="font-serif text-2xl font-bold tracking-tight mt-4">Cree su cuenta</h2>
                <p class="font-sans text-xs text-caribe-primary/60">
                    Regístrese para poder enviar consultas al administrador
                </p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="p-3.5 bg-red-50 border border-red-200 text-caribe-error text-xs rounded-xl font-sans font-semibold">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="p-3.5 bg-green-50 border border-green-200 text-caribe-success text-xs rounded-xl font-sans font-semibold">
                    <?php echo htmlspecialchars($success); ?> 
                    <a href="login.php" class="underline ml-1 font-bold">Iniciar sesión ahora &rarr;</a>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php" class="space-y-4">
                <div>
                    <label class="block font-sans text-xs font-bold uppercase tracking-wider text-caribe-primary/70 mb-1.5">
                        Nombre Completo
                    </label>
                    <input 
                        type="text" 
                        name="name" 
                        required 
                        placeholder="Ej. Juan Pérez"
                        value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                        class="w-full px-4 py-2.5 bg-caribe-canvas border border-caribe-border rounded-xl font-sans text-sm text-caribe-primary placeholder-caribe-primary/45 focus:outline-none focus:border-caribe-secondary"
                    >
                </div>

                <div>
                    <label class="block font-sans text-xs font-bold uppercase tracking-wider text-caribe-primary/70 mb-1.5">
                        Correo Electrónico
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        required 
                        placeholder="ejemplo@correo.com"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        class="w-full px-4 py-2.5 bg-caribe-canvas border border-caribe-border rounded-xl font-sans text-sm text-caribe-primary placeholder-caribe-primary/45 focus:outline-none focus:border-caribe-secondary"
                    >
                </div>

                <div>
                    <label class="block font-sans text-xs font-bold uppercase tracking-wider text-caribe-primary/70 mb-1.5">
                        Contraseña (mínimo 6 caracteres)
                    </label>
                    <input 
                        type="password" 
                        name="password" 
                        required 
                        placeholder="Mínimo 6 caracteres"
                        class="w-full px-4 py-2.5 bg-caribe-canvas border border-caribe-border rounded-xl font-sans text-sm text-caribe-primary placeholder-caribe-primary/45 focus:outline-none focus:border-caribe-secondary"
                    >
                </div>

                <div>
                    <label class="block font-sans text-xs font-bold uppercase tracking-wider text-caribe-primary/70 mb-1.5">
                        Confirmar Contraseña
                    </label>
                    <input 
                        type="password" 
                        name="confirm_password" 
                        required 
                        placeholder="Repita la contraseña"
                        class="w-full px-4 py-2.5 bg-caribe-canvas border border-caribe-border rounded-xl font-sans text-sm text-caribe-primary placeholder-caribe-primary/45 focus:outline-none focus:border-caribe-secondary"
                    >
                </div>

                <button 
                    type="submit" 
                    class="w-full py-3 bg-caribe-primary hover:bg-[#3d3733] text-white font-sans font-bold text-xs uppercase tracking-wider rounded-xl transition duration-300"
                >
                    Registrar Cuenta
                </button>
            </form>

            <div class="text-center pt-2">
                <p class="font-sans text-xs text-caribe-primary/70">
                    ¿Ya tiene una cuenta? 
                    <a href="login.php" class="text-caribe-success font-bold hover:underline">Iniciar sesión aquí</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
