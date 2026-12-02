<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// TODO (UT4): Verificar sesión activa; si no existe, redirigir a index.php?redirigido=true

// TODO (UT4): Gestionar parámetros GET para cambiar cookies ('lang', 'tema', 'reset_cookies')
// y actualizar el contador de visitas mediante setcookie()

$mensaje = '';
$error_msg = '';

// TODO (UT3/UT4): Si llega petición POST para añadir al carrito:
// Filtrar 'id_producto' y 'cantidad' con filter_input().
// Usar bloque try / catch / finally llamando a actualizarCarrito() y capturando Exception en $error_msg.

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
        <!-- PLANTILLA DE TARJETA (Integrar dentro del foreach PHP):
        <div class="card">
            <div>
                <span class="badge">CATEGORÍA</span>
                <h3>NOMBRE DEL PRODUCTO</h3>
                <p>Precio (IVA incl.): <strong>0.00 €</strong></p>
                <p>Stock disponible: <strong>0</strong> uds.</p>
            </div>
            <form method="POST" action="catalogo.php">
                <input type="hidden" name="id_producto" value="ID_AQUI">
                <input type="number" name="cantidad" value="1" min="1">
                <button type="submit" class="btn btn-primary" style="width:100%">Añadir al carrito</button>
            </form>
        </div>
        -->
    </div>
</div>
</body>
</html>