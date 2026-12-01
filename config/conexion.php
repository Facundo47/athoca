<?php
$host = getenv('DB_HOST');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$dbname = getenv('DB_NAME');
$port = getenv('DB_PORT') ?: 4000;

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

// Opciones de PDO para TiDB
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::MYSQL_ATTR_SSL_CA       => '/etc/ssl/certs/ca-certificates.crt', // Ruta del certificado en Render
    PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true, // Forzar verificación SSL
];

try {
    $conexion = new PDO($dsn, $user, $password, $options);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>

