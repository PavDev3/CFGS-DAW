Crea un archivo NOTAS.md respondiendo brevemente (2-3 líneas por pregunta) indicando archivo y número de línea exacto:

¿En qué línea exacta de carrito.php se impide que se descuente stock si uno de los productos del carrito ya no tiene unidades disponibles?

Linea 50 `   if ($producto === null || $cantidad > $producto['stock']) {`

¿Por qué calcularGastosEnvio() usa paso por referencia (\&$tarifaAplicada) y qué pasaría si eliminas el \& de la firma?

1- Para actualizar la variable del codigo que llamo a la funcion.

2- Si quitas `&` solo se asignara a la variable local de la funcion. Quien lo llamo no recibira la tarifa
