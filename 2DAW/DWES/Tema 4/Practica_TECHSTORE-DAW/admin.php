<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// TODO (UT4): Verificar sesión activa Y comprobar que $_SESSION['usuario']['rol'] === 'admin'.
// Si es 'cliente', redirigir a catalogo.php
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header('Location: catalogo.php');
    exit;
}

$error_msg = '';

// TODO (UT3/UT4): Procesar formulario POST para actualizar el stock de un producto en $_SESSION['catalogo']
// Validar con filter_input y lanzar/capturar excepción si el stock es negativo.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idProducto = filter_input(INPUT_POST, 'id_producto');
    $nuevoStock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

    try {
        if ($nuevoStock === false || $nuevoStock < 0) {
            throw new Exception('El stock no puede ser negativo.');
        }
        $_SESSION['catalogo'][$idProducto]['stock'] = $nuevoStock;
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    }
}

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Panel de Administración - Gestión de Stock</h1>

    <?php if ($error_msg): ?>
        <div class="alerta alerta-error"><?php echo $error_msg; ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Stock Actual</th>
                <th>Actualizar Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // TODO (UT3): Recorrer $_SESSION['catalogo'] y mostrar formulario por fila para modificar el stock
            ?>
            <?php foreach ($_SESSION['catalogo'] as $id => $prod): ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $prod['nombre']; ?></td>
                    <td><?php echo $prod['categoria']; ?></td>
                    <td><?php echo $prod['stock']; ?></td>
                    <td>
                        <form method="POST" action="admin.php" style="display:flex; gap:8px;">
                            <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
                            <input type="number" name="stock" value="<?php echo $prod['stock']; ?>" min="0" style="width:80px;">
                            <button type="submit" class="btn btn-primary">Actualizar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>