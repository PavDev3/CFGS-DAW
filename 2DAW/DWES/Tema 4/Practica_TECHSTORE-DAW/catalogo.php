<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// TODO (UT4): Verificar sesión activa; si no existe, redirigir a index.php?redirigido=true
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

// TODO (UT4): Gestionar parámetros GET para cambiar cookies ('lang', 'tema', 'reset_cookies')
// y actualizar el contador de visitas mediante setcookie()
$lang = filter_input(INPUT_GET, 'lang');
if ($lang) {
    setcookie('idioma', $lang, time() + (7 * 24 * 60 * 60), '/');
}

$temaNuevo = filter_input(INPUT_GET, 'tema');
if ($temaNuevo) {
    setcookie('tema', $temaNuevo, time() + (7 * 24 * 60 * 60), '/');
}

if (filter_input(INPUT_GET, 'reset_cookies')) {
    setcookie('idioma', '', time() - 3600, '/');
    setcookie('tema', '', time() - 3600, '/');
    setcookie('visitas', '', time() - 3600, '/');
}

$visitasActuales = isset($_COOKIE['visitas']) ? (int) $_COOKIE['visitas'] : 0;
$visitasActuales++;
setcookie('visitas', $visitasActuales, time() + (7 * 24 * 60 * 60), '/');

$mensaje = '';
$error_msg = '';

// TODO (UT3/UT4): Si llega petición POST para añadir al carrito:
// Filtrar 'id_producto' y 'cantidad' con filter_input().
// Usar bloque try / catch / finally llamando a actualizarCarrito() y capturando Exception en $error_msg.
if ($_SERVER['REQUEST_METHOD'] == 'POST' && filter_input(INPUT_POST, 'id_producto')) {
    $idProducto = filter_input(INPUT_POST, 'id_producto');
    $cantidad = (int) filter_input(INPUT_POST, 'cantidad');

    try {
        $stockMax = $_SESSION['catalogo'][$idProducto]['stock'] ?? 0;
        actualizarCarrito($_SESSION['carrito'], $idProducto, $cantidad, $stockMax);
        $mensaje = 'Producto añadido al carrito.';
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    } finally {
        // Se deja constancia del intento aunque falle, no hace falta nada mas aqui
    }
}

// TODO (UT3): Filtrar parámetro GET 'categoria' para filtrar los productos mostrados
$categoria_filtro = filter_input(INPUT_GET, 'categoria') ?? 'Todas';

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Catálogo de Productos</h1>

    <?php if ($mensaje): ?><div class="alerta alerta-ok"><?php echo $mensaje; ?></div><?php endif; ?>
    <?php if ($error_msg): ?><div class="alerta alerta-error"><?php echo $error_msg; ?></div><?php endif; ?>

    <form method="GET" action="catalogo.php" style="max-width: 300px;">
        <label>Filtrar por categoría:</label>
        <select name="categoria" onchange="this.form.submit()">
            <option value="Todas">Todas</option>
            <option value="Procesadores" <?php if($categoria_filtro=='Procesadores') echo 'selected'; ?>>Procesadores</option>
            <option value="Graficas" <?php if($categoria_filtro=='Graficas') echo 'selected'; ?>>Gráficas</option>
            <option value="Perifericos" <?php if($categoria_filtro=='Perifericos') echo 'selected'; ?>>Periféricos</option>
        </select>
    </form>

    <div class="grid">
        <?php
        // TODO (UT3): Recorrer $_SESSION['catalogo'] con foreach ($id => $prod)
        // Aplicar filtro de categoría y pintar cada tarjeta HTML como el siguiente ejemplo:
        ?>
        <?php foreach ($_SESSION['catalogo'] as $id => $prod): ?>
            <?php if ($categoria_filtro === 'Todas' || $prod['categoria'] === $categoria_filtro): ?>
                <div class="card">
                    <div>
                        <span class="badge"><?php echo $prod['categoria']; ?></span>
                        <h3><?php echo $prod['nombre']; ?></h3>
                        <p>Precio (IVA incl.): <strong><?php echo number_format(calcularPrecioConIVA($prod['precio']), 2); ?> €</strong></p>
                        <p>Stock disponible: <strong><?php echo $prod['stock']; ?></strong> uds.</p>
                    </div>
                    <form method="POST" action="catalogo.php">
                        <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
                        <input type="number" name="cantidad" value="1" min="1">
                        <button type="submit" class="btn btn-primary" style="width:100%">Añadir al carrito</button>
                    </form>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>