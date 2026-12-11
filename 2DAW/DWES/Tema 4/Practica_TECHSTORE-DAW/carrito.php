<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// TODO (UT4): Verificar sesión activa
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

$alerta = '';
$tipo_alerta = 'alerta-ok';
if (!isset($_SESSION['tipo_envio']) || !in_array($_SESSION['tipo_envio'], ['estandar', 'urgente'], true)) {
    $_SESSION['tipo_envio'] = 'estandar';
}

// TODO (UT3/UT4): Procesar acciones POST:
// 1. Vaciar carrito o eliminar línea
// 2. Confirmar pedido:
//    - Validar token CSRF recibido por POST frente a $_SESSION['token'].
//    - Si no existe o no coincide, mostrar error de seguridad ("Token CSRF inválido o ausente").
//    - Si coincide, descontar el stock en $_SESSION['catalogo'], vaciar $_SESSION['carrito'] y confirmar pedido.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = filter_input(INPUT_POST, 'accion');

    if ($accion === 'vaciar') {
        $_SESSION['carrito'] = [];
        $alerta = 'Carrito vaciado.';
    } elseif ($accion === 'eliminar') {
        $idEliminar = filter_input(INPUT_POST, 'id_producto');
        unset($_SESSION['carrito'][$idEliminar]);
        $alerta = 'Producto eliminado del carrito.';
    } elseif ($accion === 'envio') {
        $tipoEnvio = filter_input(INPUT_POST, 'tipo_envio');
        if (in_array($tipoEnvio, ['estandar', 'urgente'], true)) {
            $_SESSION['tipo_envio'] = $tipoEnvio;
        }
    } elseif ($accion === 'confirmar') {
        $tokenRecibido = filter_input(INPUT_POST, 'token');

        if (!isset($_SESSION['token']) || $tokenRecibido !== $_SESSION['token']) {
            $alerta = 'Token CSRF inválido o ausente.';
            $tipo_alerta = 'alerta-error';
        } else {
            try {
                foreach ($_SESSION['carrito'] as $idProducto => $cantidad) {
                    $producto = $_SESSION['catalogo'][$idProducto] ?? null;
                    if ($producto === null || $cantidad > $producto['stock']) {
                        $nombreProducto = $producto['nombre'] ?? 'Producto desconocido';
                        throw new Exception('Stock insuficiente para el producto: ' . $nombreProducto);
                    }
                }

                foreach ($_SESSION['carrito'] as $idProducto => $cantidad) {
                    $_SESSION['catalogo'][$idProducto]['stock'] -= $cantidad;
                }
                $_SESSION['carrito'] = [];
                $_SESSION['tipo_envio'] = 'estandar';
                $alerta = 'Pedido confirmado correctamente.';
            } catch (Exception $e) {
                $alerta = $e->getMessage();
                $tipo_alerta = 'alerta-error';
            }
        }
    }
}

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Resumen del Carrito</h1>

    <?php if ($alerta): ?>
        <div class="alerta <?php echo $tipo_alerta; ?>"><?php echo $alerta; ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio Unit. (IVA)</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
            // TODO (UT3): Recorrer $_SESSION['carrito'] y mostrar las filas de productos.
            // Si está vacío, mostrar una fila indicando que no hay productos.
            ?>
            <?php if (empty($_SESSION['carrito'])): ?>
                <tr><td colspan="5">No hay productos en el carrito.</td></tr>
            <?php else: ?>
                <?php foreach ($_SESSION['carrito'] as $idProducto => $cantidad): ?>
                    <?php $prod = $_SESSION['catalogo'][$idProducto]; $precioIva = calcularPrecioConIVA($prod['precio']); ?>
                    <tr>
                        <td><?php echo $prod['nombre']; ?></td>
                        <td><?php echo number_format($precioIva, 2); ?> €</td>
                        <td><?php echo $cantidad; ?></td>
                        <td><?php echo number_format($precioIva * $cantidad, 2); ?> €</td>
                        <td>
                            <form method="POST" action="carrito.php">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id_producto" value="<?php echo $idProducto; ?>">
                                <button type="submit" class="btn btn-danger">Quitar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <form method="POST" action="carrito.php">
        <input type="hidden" name="accion" value="vaciar">
        <button type="submit" class="btn btn-danger">Vaciar carrito</button>
    </form>

    <!-- Total de productos y gastos de envío -->
    <?php $total = procesarTotalCarrito($_SESSION['carrito'], $_SESSION['catalogo'], function ($t) { return $t; }); ?>
    <h3>Total Pedido: <?php echo number_format($total, 2); ?> €</h3>

    <form method="POST" action="carrito.php">
        <input type="hidden" name="accion" value="envio">
        <label for="tipo_envio">Tipo de envío:</label>
        <select id="tipo_envio" name="tipo_envio">
            <option value="estandar" <?php echo $_SESSION['tipo_envio'] === 'estandar' ? 'selected' : ''; ?>>Estándar</option>
            <option value="urgente" <?php echo $_SESSION['tipo_envio'] === 'urgente' ? 'selected' : ''; ?>>Urgente</option>
        </select>
        <button type="submit" class="btn btn-primary">Guardar envío</button>
    </form>

    <?php
    $gastosEnvio = empty($_SESSION['carrito']) ? 0 : ($_SESSION['tipo_envio'] === 'urgente' ? 10 : 5);
    $totalFinal = $total + $gastosEnvio;
    ?>
    <p>Gastos de envío: <?php echo $gastosEnvio == 0 ? 'GRATIS' : number_format($gastosEnvio, 2) . ' €'; ?></p>
    <h3>Total Final: <?php echo number_format($totalFinal, 2); ?> €</h3>

    <!-- Formulario protegido con Token CSRF (UT4) -->
    <form method="POST" action="carrito.php" style="margin-top: 1.5rem;">
        <input type="hidden" name="accion" value="confirmar">
        <!-- TODO (UT4): Inyectar aquí el campo hidden 'token' con el valor de $_SESSION['token'] -->
        <input type="hidden" name="token" value="<?php echo $_SESSION['token'] ?? ''; ?>">

        <button type="submit" class="btn btn-primary">Confirmar y Pagar Pedido</button>
    </form>
</div>
</body>
</html>