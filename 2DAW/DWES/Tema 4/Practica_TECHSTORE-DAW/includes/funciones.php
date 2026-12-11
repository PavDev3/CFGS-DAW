<?php
// TODO (UT3): Función con parámetro por defecto ($iva = 0.21) que devuelva el precio con IVA
function calcularPrecioConIVA($precio, $iva = 0.21) {
    return $precio * (1 + $iva);
}

// TODO (UT3): Función con paso por referencia (&$carrito) para añadir/modificar unidades.
// Debe lanzar una Exception si $cantidad <= 0 o si supera el $stockMax disponible.
function actualizarCarrito(&$carrito, $idProducto, $cantidad, $stockMax) {
    if ($cantidad <= 0) {
        throw new Exception('La cantidad debe ser mayor que 0.');
    }

    $cantidadActual = $carrito[$idProducto] ?? 0;
    $nuevaCantidad = $cantidadActual + $cantidad;

    if ($nuevaCantidad > $stockMax) {
        throw new Exception('No hay stock suficiente de este producto.');
    }

    $carrito[$idProducto] = $nuevaCantidad;
}

// TODO (UT3): Función que reciba una función callback como argumento para calcular totales o aplicar descuentos
function procesarTotalCarrito($carrito, $catalogo, $callbackDescuento) {
    $total = 0;

    foreach ($carrito as $idProducto => $cantidad) {
        if (isset($catalogo[$idProducto])) {
            $precioConIva = calcularPrecioConIVA($catalogo[$idProducto]['precio']);
            $total += $precioConIva * $cantidad;
        }
    }

    return $callbackDescuento($total);
}

function calcularGastosEnvio(array $carrito, float $totalProductos, string $tipoEnvio = 'estandar', float &$tarifaAplicada = 0.0): float {
    if (empty($carrito)) {
        return 0.0;
    }

    $tarifas = [
        'estandar' => ['precio' => 3.50, 'minimoGratis' => 400],
        'urgente' => ['precio' => 7.00, 'minimoGratis' => 800],
    ];

    $tarifa = $tarifas[$tipoEnvio] ?? $tarifas['estandar'];
    $tarifaAplicada = $tarifa['precio'];

    if ($totalProductos >= $tarifa['minimoGratis']) {
        return 0.0;
    }

    return array_sum($carrito) * $tarifaAplicada;
}
