<?php
// Lee las variables de entorno que configuraremos en Render
$host = getenv('DB_HOST');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$dbname = getenv('DB_NAME');
$port = getenv('DB_PORT') ?: 4000; // TiDB usa el puerto 4000

$conexion = mysqli_init();

// Configuramos SSL (TiDB lo requiere)
$conexion->ssl_set(NULL, NULL, NULL, NULL, NULL);

// Conectamos
$conexion->real_connect($host, $user, $password, $dbname, $port);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Establecer el conjunto de caracteres
$conexion->set_charset("utf8mb4");
?>
