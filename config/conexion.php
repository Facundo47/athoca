<?php
$host = getenv('DB_HOST');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$dbname = getenv('DB_NAME');
$port = getenv('DB_PORT') ?: 4000;

$conexion = mysqli_init();

// 1. Le decimos a PHP que use el certificado de confianza del sistema Linux de Render
$conexion->ssl_set(NULL, NULL, "/etc/ssl/certs/ca-certificates.crt", NULL, NULL);

// 2. Hacemos la conexión forzando TLS
$conexion->real_connect($host, $user, $password, $dbname, $port);

// 3. Verificamos si hay error
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>