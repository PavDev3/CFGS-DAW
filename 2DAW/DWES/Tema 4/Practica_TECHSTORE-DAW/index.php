<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';

$error = false;
$usuario_previo = $_COOKIE['ultimo_usuario'] ?? '';

// TODO (UT3/UT4): Comprobar si $_SERVER['REQUEST_METHOD'] == 'POST'
// 1. Filtrar 'usuario' y 'clave' con filter_input(INPUT_POST, ...)
// 2. Validar contra $usuarios_base
// 3. Si es correcto: guardar usuario en $_SESSION['usuario'], inicializar $_SESSION['catalogo'] = $catalogo_base,
//    inicializar $_SESSION['carrito'] = [], generar $_SESSION['token'] = hash('sha256', ...),
//    guardar cookie 'ultimo_usuario' y redirigir con header('Location: catalogo.php')
// 4. Si falla: $error = true
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = filter_input(INPUT_POST, 'usuario');
    $clave = filter_input(INPUT_POST, 'clave');

    if (isset($usuarios_base[$usuario]) && $usuarios_base[$usuario]['clave'] === $clave) {
        $_SESSION['usuario'] = [
            'nombre' => $usuario,
            'rol' => $usuarios_base[$usuario]['rol']
        ];
        $_SESSION['catalogo'] = $catalogo_base;
        $_SESSION['carrito'] = [];
        $_SESSION['token'] = hash('sha256', uniqid((string) mt_rand(), true));

        setcookie('ultimo_usuario', $usuario, time() + (30 * 24 * 60 * 60), '/');

        header('Location: catalogo.php');
        exit;
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - TechStore DAW</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="login-box">
    <h2>Acceso a TechStore DAW</h2>

    <?php if (filter_input(INPUT_GET, 'redirigido')): ?>
        <div class="alerta alerta-error">Haga login para continuar.</div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alerta alerta-error">Revise usuario y contraseña.</div>
    <?php endif; ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <label for="usuario">Usuario</label>
        <input type="text" id="usuario" name="usuario" value="<?php echo htmlspecialchars($usuario_previo); ?>" required>

        <label for="clave">Contraseña</label>
        <input type="password" id="clave" name="clave" required>

        <button type="submit" class="btn btn-primary" style="width:100%">Entrar</button>
    </form>
</div>
</body>
</html>