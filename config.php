<?php
/**
 * Caribe Travel - Configuración Global y Conexión de Base de Datos PHP
 */

// Iniciar sesión para gestionar autenticación y moneda del usuario
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuración de la Base de Datos
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'caribe_travel');
define('DB_USER', 'root');
define('DB_PASS', '');

// Tasa de cambio por defecto: 1 USD = 4,000 COP
define('EXCHANGE_RATE', 4000);

/**
 * Obtener el tipo de cambio actual de la configuración
 */
function getExchangeRate() {
    $rate = (float) EXCHANGE_RATE;

    try {
        $pdo = getDBConnection();
        $pdo->exec("CREATE TABLE IF NOT EXISTS site_settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) NOT NULL UNIQUE,
            value VARCHAR(255) NOT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $stmt = $pdo->prepare('SELECT value FROM site_settings WHERE setting_key = ? LIMIT 1');
        $stmt->execute(['exchange_rate']);
        $stored = $stmt->fetchColumn();

        if ($stored !== false && $stored !== null && is_numeric($stored)) {
            $rate = (float) $stored;
        }
    } catch (Exception $e) {
        // Si la base de datos no está disponible, usamos el valor por defecto.
    }

    return $rate > 0 ? $rate : (float) EXCHANGE_RATE;
}

/**
 * Guardar el tipo de cambio actual
 */
function setExchangeRate($value) {
    $rate = (float) $value;
    if ($rate <= 0) {
        throw new InvalidArgumentException('El tipo de cambio debe ser mayor que cero.');
    }

    $pdo = getDBConnection();
    $pdo->exec("CREATE TABLE IF NOT EXISTS site_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) NOT NULL UNIQUE,
        value VARCHAR(255) NOT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $stmt = $pdo->prepare('INSERT INTO site_settings (setting_key, value) VALUES (:key, :value) ON DUPLICATE KEY UPDATE value = VALUES(value), updated_at = CURRENT_TIMESTAMP');
    $stmt->execute(['key' => 'exchange_rate', 'value' => number_format($rate, 2, '.', '')]);

    return $rate;
}

/**
 * Obtener la conexión a la base de datos usando PDO
 */
function getDBConnection() {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }
    
    try {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // En un entorno local, si falla la base de datos, mostramos un aviso amigable de configuración
        die("<div style='padding: 24px; font-family: sans-serif; background: #FFF; border: 1px solid #D9D4CC; border-radius: 12px; max-width: 500px; margin: 40px auto; text-align: center;'>
                <h3 style='color: #4A443F;'>Configuración Requerida</h3>
                <p style='font-size: 14px; color: #666; line-height: 1.6;'>No se pudo conectar a la base de datos MySQL <b>" . DB_NAME . "</b>.</p>
                <p style='font-size: 12px; color: #888;'>Por favor, cree la base de datos e importe el archivo <code>database.sql</code> incluido en esta carpeta.</p>
                <div style='background: #F7F5F2; padding: 12px; border-radius: 8px; font-size: 11px; text-align: left; margin: 16px 0; border: 1px solid #D9D4CC;'>
                    <code>mysql -u root -p -e \"CREATE DATABASE caribe_travel;\"<br>mysql -u root -p caribe_travel < database.sql</code>
                </div>
                <p style='font-size: 12px; color: #888; font-style: italic;'>Detalle técnico: " . htmlspecialchars($e->getMessage()) . "</p>
                <button onclick='window.location.reload()' style='background: #4A443F; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; cursor: pointer;'>Reintentar</button>
             </div>");
    }
}

/**
 * Detectar la moneda ideal basada en la ubicación del usuario
 */
function detectLocationCurrency() {
    // Si la moneda ya está definida explícitamente en la sesión, la respetamos
    if (isset($_SESSION['currency'])) {
        return $_SESSION['currency'];
    }
    
    // Si la moneda está definida en una Cookie, la respetamos
    if (isset($_COOKIE['caribetravel_currency'])) {
        return $_COOKIE['caribetravel_currency'] === 'COP' ? 'COP' : 'USD';
    }

    // Detección automática por la cabecera HTTP_ACCEPT_LANGUAGE
    if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
        $lang = strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE']);
        if (strpos($lang, 'es-co') !== false || strpos($lang, 'co') !== false) {
            return 'COP';
        }
    }
    
    // Intentar geolocalizar por zona horaria de PHP si coincide con Bogotá
    try {
        $tz = date_default_timezone_get();
        if (strpos(strtolower($tz), 'bogota') !== false || strpos(strtolower($tz), 'colombia') !== false) {
            return 'COP';
        }
    } catch (Exception $e) {
        // Ignorar
    }

    return 'USD'; // Moneda por defecto para Estados Unidos e Internacional
}

/**
 * Obtener la moneda activa en la sesión actual
 */
function getActiveCurrency() {
    if (!isset($_SESSION['currency'])) {
        $_SESSION['currency'] = detectLocationCurrency();
    }
    return $_SESSION['currency'];
}

/**
 * Convertir una cantidad de USD a la moneda correspondiente
 */
function convertAmount($amountInUSD, $targetCurrency = null) {
    if ($targetCurrency === null) {
        $targetCurrency = getActiveCurrency();
    }
    if ($targetCurrency === 'COP') {
        return $amountInUSD * getExchangeRate();
    }
    return $amountInUSD;
}

/**
 * Formatear un valor en USD a la moneda activa (en dólares o pesos colombianos)
 */
function formatCurrency($amountInUSD, $targetCurrency = null) {
    if ($targetCurrency === null) {
        $targetCurrency = getActiveCurrency();
    }
    
    $converted = convertAmount($amountInUSD, $targetCurrency);
    
    if ($targetCurrency === 'COP') {
        return '$' . number_format($converted, 0, ',', '.') . ' COP';
    } else {
        return '$' . number_format($converted, 0, '.', ',') . ' USD';
    }
}

/**
 * Helper para verificar si un usuario es administrador
 */
function isAdmin() {
    return ($_SESSION['role'] ?? $_SESSION['user_role'] ?? null) === 'admin';
}

/**
 * Helper para verificar si hay un usuario logueado
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
