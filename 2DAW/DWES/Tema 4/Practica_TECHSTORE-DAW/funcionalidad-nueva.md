# Examen Práctico DWES (UT3 + UT4) — Ampliación TechStore DAW

**Tiempo disponible:** 1 hora 30 minutos  
**Restricción técnica:** Todo debe resolverse en **PHP en el servidor** (sin JavaScript). Debes mantener intactas las funcionalidades previas (login, cookies, token CSRF y descuento por callback).

\---

## Funcionalidad: Gastos de Envío y Control de Stock en Confirmación

### 1\. Función de cálculo de envío (`includes/funciones.php`)

Crea la función `calcularGastosEnvio(array $carrito, float $totalProductos, string $tipoEnvio = 'estandar', float \&$tarifaAplicada = 0.0): float`:

* Si `$carrito` está vacío, devuelve `0.0`.
* Define dentro de la función las tarifas base por unidad en el carrito:

  * `'estandar'`: **3,50 €** por unidad (gratis si `$totalProductos >= 400`).
  * `'urgente'`: **7,00 €** por unidad (gratis si `$totalProductos >= 800`).
* Guarda en la variable pasada por referencia `\&$tarifaAplicada` el precio por unidad correspondiente (`3.50` o `7.00`).
* Si se alcanza el mínimo para envío gratuito, devuelve `0.0`; en caso contrario, devuelve `array\_sum($carrito) \* $tarifaAplicada`.

### 2\. Selector y validación en el carrito (`carrito.php`)

1. **Selección de envío (`POST`):**

   * Añade un formulario en `carrito.php` con un `<select>` para elegir entre `'estandar'` y `'urgente'`, guardándolo en `$\_SESSION\['tipo\_envio']` (por defecto `'estandar'`).
   * Muestra debajo del total de productos: *Gastos de envío* (indicando `"GRATIS"` si es `0 €`) y el *Total Final*.
2. **Comprobación de stock antes de pagar (`accion === 'confirmar'`):**

   * Tras verificar el **token CSRF** y **antes** de descontar unidades, comprueba que todos los productos del carrito tengan stock suficiente en `$\_SESSION\['catalogo']`.
   * Si alguno supera el stock disponible, lanza una `Exception` con el nombre del producto y aborta el pedido sin descontar stock ni vaciar el carrito.
   * Si hay stock suficiente, descuenta las unidades, vacía el carrito y resetea `$\_SESSION\['tipo\_envio']` a `'estandar'`.

\---

## Verificación Técnica (`NOTAS.md` — 2 puntos)

Crea un archivo `NOTAS.md` respondiendo brevemente (2-3 líneas por pregunta) **indicando archivo y número de línea exacto**:

1. ¿En qué línea exacta de `carrito.php` se impide que se descuente stock si uno de los productos del carrito ya no tiene unidades disponibles?
2. ¿Por qué `calcularGastosEnvio()` usa paso por referencia (`\&$tarifaAplicada`) y qué pasaría si eliminas el `\&` de la firma?

\---

## Rúbrica (10 puntos)

* **Función `calcularGastosEnvio()` con valor por defecto y referencia:** 2,5 pts.
* **Persistencia en sesión y desglose en `carrito.php`:** 2,0 pts.
* **Validación atómica de stock + respeto a CSRF y código previo:** 2,0 pts.
* **Respuestas precisas en `NOTAS.md`:** 1,5 pts.

