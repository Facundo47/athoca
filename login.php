<?php
session_start();
include 'config/conexion.php';

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    if ($conexion) {
        $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $u = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($u && password_verify($pass, $u['password'])) {
            $_SESSION['usuario_id'] = $u['id'];
            $_SESSION['nombre'] = $u['nombre'];
            $_SESSION['rol'] = $u['rol'];
            
            // Redirigimos antes de mostrar cualquier HTML
            header("Location: /index.php");
            exit;
        }
    }
    $msg = "<div class='mensaje mensaje-error'>❌ Email o contraseña incorrectos (o error de conexión)</div>";
}

// El header se incluye DESPUÉS de la lógica de redirección
include 'includes/header.php';
?>

<h2 class="titulo-seccion">🔐 Iniciar Sesión</h2>
<?= $msg ?>

<form method="POST">
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Contraseña</label>
    <input type="password" name="password" required>
    <button type="submit">Ingresar</button>
</form>

<?php include 'includes/footer.php'; ?>
