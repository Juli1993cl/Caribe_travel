<?php
/**
 * Archivo de prueba - Verificar conexión a BD
 */

echo "<h2>🔧 Prueba de Conexión a Base de Datos</h2>";

// Test 1: config.php
echo "<h3>Test 1: config.php</h3>";
try {
    require_once 'config.php';
    $pdo = getDBConnection();
    echo "✅ Conexión exitosa con config.php<br>";
    
    $result = $pdo->query("SELECT COUNT(*) as total FROM users");
    $data = $result->fetch();
    echo "📊 Usuarios en BD: " . $data['total'] . "<br>";
} catch (Exception $e) {
    echo "❌ Error: " . htmlspecialchars($e->getMessage()) . "<br>";
}

// Test 2: db.php
echo "<h3>Test 2: db.php</h3>";
try {
    require_once 'db.php';
    echo "✅ Conexión exitosa con db.php<br>";
    
    $result = $pdo->query("SELECT COUNT(*) as total FROM destinations");
    $data = $result->fetch();
    echo "🏝️ Destinos en BD: " . $data['total'] . "<br>";
} catch (Exception $e) {
    echo "❌ Error: " . htmlspecialchars($e->getMessage()) . "<br>";
}

// Test 3: Usuarios disponibles
echo "<h3>Test 3: Usuarios en la BD</h3>";
try {
    $result = $pdo->query("SELECT email, name, role FROM users");
    echo "<table style='border: 1px solid #ccc; border-collapse: collapse;'>";
    echo "<tr style='background: #f0f0f0;'><th style='border: 1px solid #ccc; padding: 8px;'>Email</th><th style='border: 1px solid #ccc; padding: 8px;'>Nombre</th><th style='border: 1px solid #ccc; padding: 8px;'>Rol</th></tr>";
    while ($row = $result->fetch()) {
        echo "<tr>";
        echo "<td style='border: 1px solid #ccc; padding: 8px;'>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td style='border: 1px solid #ccc; padding: 8px;'>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td style='border: 1px solid #ccc; padding: 8px;'>" . htmlspecialchars($row['role']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo "❌ Error: " . htmlspecialchars($e->getMessage()) . "<br>";
}

echo "<hr>";
echo "<p style='color: #666; font-size: 12px;'><strong>Credenciales usadas:</strong><br>";
echo "Host: 127.0.0.1<br>";
echo "BD: caribe_travel<br>";
echo "Usuario: root<br>";
echo "Contraseña: (vacía)<br>";
echo "</p>";
?>
