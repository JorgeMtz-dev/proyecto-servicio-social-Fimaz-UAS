<?php

echo "<h1>Prueba de Conexión a la Base de Datos</h1>";

// Establecer un reporte de errores más detallado para la prueba
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<p><strong>Paso 1:</strong> Intentando incluir el archivo de configuración 'config/config.php'...</p>";

// Intentamos incluir el archivo de configuración
// Usamos __DIR__ para asegurarnos de que la ruta sea correcta desde la ubicación de este archivo
require_once __DIR__ . '/config/config.php';

echo "<p style='color:green;'><strong>Éxito:</strong> El archivo 'config/config.php' se incluyó correctamente.</p>";
echo "<hr>";
echo "<p><strong>Paso 2:</strong> Intentando crear una nueva instancia de la clase 'Database'...</p>";
echo "<p>Esto ejecutará el constructor (__construct) e intentará la conexión a la base de datos con los siguientes datos:</p>";
echo "<ul>";
echo "<li><strong>Host:</strong> 127.0.0.1</li>";
echo "<li><strong>Database Name:</strong> ssocial</li>";
echo "<li><strong>Username:</strong> ssocial</li>";
echo "</ul>";

// El bloque try-catch ya está dentro de tu clase, por lo que el script se detendrá
// y mostrará el error si falla aquí.
$database = new Database();

// Si el script llega hasta aquí, significa que el constructor no lanzó una excepción.
echo "<p style='color:green; font-weight:bold; font-size: 20px;'>✅ ¡CONEXIÓN EXITOSA!</p>";
echo "<p>La instancia de la clase 'Database' se creó sin errores, lo que significa que la conexión a la base de datos se estableció correctamente.</p>";

// Opcional: Podemos verificar si el objeto PDO fue creado
$pdo = $database->getConnection();
if ($pdo) {
    echo "<p>El método getConnection() devolvió un objeto PDO válido.</p>";
} else {
    echo "<p style='color:red;'>Error: El método getConnection() no devolvió un objeto PDO.</p>";
}

?>