<?php
// login.php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth_functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Rellena correo y contraseña.';
    } else {
        $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['name'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['user_role'] = $user['role'];
            $destination = $user['role'] === 'admin' ? 'admin/index.php' : 'index.php';
            header('Location: ' . $destination);
            exit;
        } else {
            $error = 'Usuario o contraseña incorrectos.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Iniciar sesión - Caribe Travel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cabin:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <style>
    :root { --ink: #4a443f; --olive: #5a624e; --sage: #6b705c; --paper: #f7f5f2; --line: #d9d4cc; --cream: #fffdf9; --danger: #a63d35; }
    * { box-sizing: border-box; }
    body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 32px 20px; color: var(--ink); background: var(--paper); font-family: "Cabin", sans-serif; }
    .login-shell { display: grid; grid-template-columns: minmax(280px, .9fr) minmax(340px, 1.1fr); width: min(900px, 100%); min-height: 540px; overflow: hidden; background: var(--cream); border: 1px solid var(--line); border-radius: 24px; box-shadow: 0 24px 60px rgba(74, 68, 63, .14); }
    .welcome-panel { position: relative; display: flex; flex-direction: column; justify-content: space-between; padding: 42px; overflow: hidden; color: #fffdf9; background: var(--olive); }
    .welcome-panel::after { position: absolute; right: -80px; bottom: -100px; width: 280px; height: 280px; border: 1px solid rgba(255, 253, 249, .2); border-radius: 50%; box-shadow: 0 0 0 24px rgba(255, 253, 249, .06), 0 0 0 48px rgba(255, 253, 249, .04); content: ""; }
    .brand { position: relative; z-index: 1; color: #f4e9ce; font-size: 14px; font-weight: 700; letter-spacing: .18em; text-decoration: none; }
    .brand span { color: #fffdf9; }
    .welcome-copy { position: relative; z-index: 1; max-width: 300px; }
    .eyebrow { margin: 0 0 14px; color: #dce3c3; font-size: 11px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
    .welcome-copy h1 { margin: 0; color: #fffdf9; font-family: "Playfair Display", Georgia, serif; font-size: clamp(34px, 4vw, 52px); line-height: 1.05; }
    .welcome-copy p { margin: 20px 0 0; color: rgba(255, 253, 249, .78); font-size: 15px; line-height: 1.6; }
    .welcome-footer { position: relative; z-index: 1; color: rgba(255, 253, 249, .62); font-size: 12px; }
    .form-panel { padding: 48px clamp(28px, 6vw, 64px); }
    .form-panel h2 { margin: 0; color: var(--ink); font-family: "Playfair Display", Georgia, serif; font-size: 32px; line-height: 1.15; }
    .form-intro { margin: 10px 0 30px; color: rgba(74, 68, 63, .62); font-size: 14px; }
    .alert { margin-bottom: 22px; padding: 12px 14px; color: var(--danger); background: #fff1ef; border: 1px solid #efc8c2; border-radius: 10px; font-size: 13px; font-weight: 600; }
    .field { margin-bottom: 20px; }
    .field label { display: block; margin-bottom: 8px; color: rgba(74, 68, 63, .72); font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .field input { width: 100%; padding: 13px 14px; color: var(--ink); background: var(--paper); border: 1px solid var(--line); border-radius: 10px; font: inherit; font-size: 14px; outline: none; transition: border-color 160ms ease, box-shadow 160ms ease; }
    .field input:focus { border-color: var(--sage); box-shadow: 0 0 0 3px rgba(107, 112, 92, .16); }
    .submit-button { width: 100%; margin-top: 4px; padding: 14px; color: #fffdf9; background: var(--ink); border: 0; border-radius: 10px; cursor: pointer; font: inherit; font-size: 12px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; transition: background 160ms ease, transform 160ms ease; }
    .submit-button:hover { background: var(--sage); }
    .submit-button:active { transform: translateY(1px); }
    .register-prompt { margin: 24px 0 0; color: rgba(74, 68, 63, .62); font-size: 13px; text-align: center; }
    a { color: var(--olive); font-weight: 700; }
    a:hover { color: var(--sage); }
    @media (max-width: 680px) { body { padding: 16px; } .login-shell { display: block; min-height: 0; border-radius: 18px; } .welcome-panel { min-height: 250px; padding: 28px; } .welcome-copy h1 { font-size: 38px; } .welcome-copy p { margin-top: 12px; font-size: 14px; } .welcome-footer { margin-top: 32px; } .form-panel { padding: 32px 28px 36px; } }
  </style>
</head>
<body>
<main class="login-shell">
  <section class="welcome-panel" aria-label="Presentación de Caribe Travel">
    <a class="brand" href="index.php">CARIBE <span>TRAVEL</span></a>
    <div class="welcome-copy">
      <p class="eyebrow">Tu próxima historia empieza aquí</p>
      <h1>Vuelve a descubrir el Caribe.</h1>
      <p>Accede a tus destinos guardados y continúa planeando una experiencia inolvidable.</p>
    </div>
    <div class="welcome-footer">Guía editorial de viajes por la costa Caribe</div>
  </section>
  <section class="form-panel">
    <h2>Iniciar sesión</h2>
    <p class="form-intro">Ingresa tus datos para continuar.</p>
    <?php if ($error): ?>
      <div class="alert" role="alert"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>
    <form method="post" action="">
      <div class="field">
        <label for="email">Correo electrónico</label>
        <input id="email" name="email" type="email" autocomplete="email" required>
      </div>
      <div class="field">
        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
      </div>
      <button class="submit-button" type="submit">Entrar a mi cuenta</button>
    </form>
    <p class="register-prompt">¿No tienes una cuenta? <a href="register.php">Regístrate aquí</a></p>
  </section>
</main>
</body>
</html>
