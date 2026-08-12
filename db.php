<?php
// db.php - Conexión PDO segura
// EDITA las credenciales en variables de entorno o aquí según prefieras
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_NAME = getenv('DB_NAME') ?: 'caribe_travel';
$DB_USER = getenv('DB_USER') ?: 'db_user';
$DB_PASS = getenv('DB_PASS') ?: 'db_pass';
$DSN = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($DSN, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // En producción, registrar el error en un log en vez de mostrarlo
    error_log('DB connection error: ' . $e->getMessage());
    die('Error de conexión a la base de datos.');
}
