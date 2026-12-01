<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ATHOCA - Servicios</title>
    <!-- Agregamos la barra / al principio -->
    <link rel="stylesheet" href="/css/estilo.css">
</head>
<body>
<header>
    <h1>🌿 ATHOCA</h1>
    <nav>
        <a href="/index.php">Inicio</a>
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <a href="/subir_servicio.php">Subir Servicio</a>
            <?php if ($_SESSION['rol'] === 'admin'): ?>
                <a href="/admin/panel.php">Panel Admin</a>
            <?php endif; ?>
            <a href="/logout.php">Salir (<?= $_SESSION['nombre'] ?>)</a>
        <?php else: ?>
            <a href="/login.php">Ingresar</a>
            <a href="/registro.php">Registrarse</a>
        <?php endif; ?>
    </nav>
</header>
<div class="contenedor">
