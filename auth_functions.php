<?php
// auth_functions.php - helpers de autenticación y CSRF
if (session_status() === PHP_SESSION_NONE) session_start();

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        $currentDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $loginPath = basename($currentDirectory) === 'admin' ? '../login.php' : 'login.php';
        header('Location: ' . $loginPath);
        exit;
    }
}

function require_admin() {
    if (!is_logged_in() || !is_admin()) {
        http_response_code(403);
        echo "Acceso denegado.";
        exit;
    }
}

// CSRF token helpers
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function check_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
