<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// TODO (UT4): Verificar sesión activa Y comprobar que $_SESSION['usuario']['rol'] === 'admin'.
// Si es 'cliente', redirigir a catalogo.php

// TODO (UT3/UT4): Procesar formulario POST para actualizar el stock de un producto en $_SESSION['catalogo']
// Validar con filter_input y lanzar/capturar excepción si el stock es negativo.

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Panel de Administración - Gestión de Stock</h1>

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
        </tbody>
    </table>
</div>
</body>
</html>