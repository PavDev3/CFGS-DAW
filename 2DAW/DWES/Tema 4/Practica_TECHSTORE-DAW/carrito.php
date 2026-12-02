<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// TODO (UT4): Verificar sesión activa

$alerta = '';
$tipo_alerta = 'alerta-ok';

// TODO (UT3/UT4): Procesar acciones POST:
// 1. Vaciar carrito o eliminar línea
// 2. Confirmar pedido:
//    - Validar token CSRF recibido por POST frente a $_SESSION['token'].
//    - Si no existe o no coincide, mostrar error de seguridad ("Token CSRF inválido o ausente").
//    - Si coincide, descontar el stock en $_SESSION['catalogo'], vaciar $_SESSION['carrito'] y confirmar pedido.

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
            </tr>
        </thead>
        <tbody>
            <?php
            // TODO (UT3): Recorrer $_SESSION['carrito'] y mostrar las filas de productos.
            // Si está vacío, mostrar una fila indicando que no hay productos.
            ?>
        </tbody>
    </table>

    <!-- TODO (UT3): Mostrar el total calculado usando procesarTotalCarrito() -->
    <h3>Total Pedido: 0.00 €</h3>

    <!-- Formulario protegido con Token CSRF (UT4) -->
    <form method="POST" action="carrito.php" style="margin-top: 1.5rem;">
        <input type="hidden" name="accion" value="confirmar">
        <!-- TODO (UT4): Inyectar aquí el campo hidden 'token' con el valor de $_SESSION['token'] -->
        
        <button type="submit" class="btn btn-primary">Confirmar y Pagar Pedido</button>
    </form>
</div>
</body>
</html>