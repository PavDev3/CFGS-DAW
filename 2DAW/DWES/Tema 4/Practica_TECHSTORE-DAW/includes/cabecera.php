<?php
// TODO (UT4): Leer cookies 'idioma' (por defecto 'es'), 'tema' (por defecto 'claro') y 'visitas'
$idioma = $_COOKIE['idioma'] ?? 'es';
$tema = $_COOKIE['tema'] ?? 'claro';
$visitas = isset($_COOKIE['visitas']) ? (int) $_COOKIE['visitas'] : 1;
$t = $textos[$idioma];
?>
<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <title>TechStore DAW</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="<?php echo $tema; ?>">
<header>
    <div>
        <strong>TechStore DAW</strong> | 
        <span><?php echo $t['bienvenida']; ?>: <strong><?php echo $_SESSION['usuario']['nombre'] ?? 'Invitado'; ?></strong></span>
        <span class="badge"><?php echo $_SESSION['usuario']['rol'] ?? ''; ?></span>
        <small>(<?php echo $t['visitas']; ?>: <?php echo $visitas; ?>)</small>
    </div>

    <nav>
        <!-- TODO (UT4): Enlaces o botones para cambiar cookie de idioma (es/en), tema (claro/oscuro) y resetear cookies -->
        <a href="catalogo.php?lang=es">ES</a>
        <a href="catalogo.php?lang=en">EN</a>
        <a href="catalogo.php?tema=claro">☀️</a>
        <a href="catalogo.php?tema=oscuro">🌙</a>
        <a href="catalogo.php?reset_cookies=1">Reset Cookies</a>
        |
        <a href="catalogo.php"><?php echo $t['catalogo']; ?></a>
        <a href="carrito.php"><?php echo $t['carrito']; ?> (<?php echo isset($_SESSION['carrito']) ? array_sum($_SESSION['carrito']) : 0; ?>)</a>
        
        <?php if (isset($_SESSION['usuario']) && $_SESSION['usuario']['rol'] === 'admin'): ?>
            <a href="admin.php"><?php echo $t['admin']; ?></a>
        <?php endif; ?>
        
        <a href="logout.php" class="btn-danger"><?php echo $t['salir']; ?></a>
    </nav>
</header>