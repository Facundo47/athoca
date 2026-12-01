<?php
$host = getenv('DB_HOST');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$dbname = getenv('DB_NAME');
$port = getenv('DB_PORT') ?: 4000;

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

// Opciones de PDO para TiDB en Render
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // Usamos el certificado del sistema
    PDO::MYSQL_ATTR_SSL_CA       => '/etc/ssl/certs/ca-certificates.crt',
    // Desactivamos la verificación estricta para evitar fallos en el contenedor de Render
    PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
];

try {
    $conexion = new PDO($dsn, $user, $password, $options);
} catch (PDOException $e) {
    // Guardamos el error real en los logs de Render y mostramos uno genérico
    error_log("Error de conexión a la BD: " . $e->getMessage());
    die("Error interno del servidor. Revisa los logs de Render.");
}
// IMPORTANTE: No cerrar con ?> ni dejar espacios en blanco al final
