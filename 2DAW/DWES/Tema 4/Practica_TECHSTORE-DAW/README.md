# Proyecto DWES - TechStore DAW (UT3 + UT4)

## Objetivo
Desarrollar el **backend completo en PHP** de una tienda online de componentes informáticos sin base de datos, utilizando **arrays multidimensionales, funciones propias, manejo de excepciones, formularios filtrados, cookies, sesiones y protección CSRF**.

La maquetación HTML y CSS ya viene dada. Vuestro trabajo consiste en implementar toda la lógica de servidor siguiendo los comentarios `// TODO:` repartidos por los archivos.

## Credenciales de prueba a implementar (`includes/datos.php`)
* **Administrador:** `admin` / `1234` (Rol: `admin`)
* **Cliente 1:** `usuario` / `1234` (Rol: `cliente`)
* **Cliente 2:** `editor` / `1234` (Rol: `cliente`)

## Requisitos Técnicos Obligatorios

### Bloque UT3: Estructuras, Arrays, Funciones y Formularios
1. **Arrays (`includes/datos.php`)**: Definir el array asociativo multidimensional de `$usuarios` y el catálogo inicial de `$productos` (mínimo 6 productos de 3 categorías distintas: *Procesadores*, *Gráficas*, *Periféricos*).
2. **Librería (`includes/funciones.php`)**:
   * Incluir mediante `require_once`.
   * Crear `calcularPrecioConIVA($precio, $iva = 0.21)` usando parámetro por defecto.
   * Crear `actualizarCarrito(&$carrito, $idProducto, $cantidad, $stockMax)` usando **paso por referencia** (`&`).
   * Crear una función que admita un **callback** (función como argumento) para aplicar filtros o descuentos al carrito.
3. **Errores y Excepciones**:
   * Activar `error_reporting(E_ALL)` en los scripts principales.
   * Usar `try / catch / finally` lanzando `new Exception(...)` si se intenta añadir más cantidad que el stock disponible o valores no válidos.
4. **Formularios seguros**:
   * `index.php` debe procesar el login en el mismo fichero (`$_SERVER["REQUEST_METHOD"] == "POST"` y `htmlspecialchars($_SERVER["PHP_SELF"])`).
   * **Prohibido** leer `$_POST` o `$_GET` directamente: usar `filter_input()` o `filter_input_array()`.

### Bloque UT4: Cookies, Sesiones y Tokens CSRF
1. **Cookies (`setcookie`)**:
   * **Idioma (`es` / `en`)** y **Tema (`claro` / `oscuro`)** persistentes durante 7 días (`path = '/'`).
   * **Contador de visitas** a la tienda (con casting `(int)`) y enlace para resetear las preferencias/cookies.
2. **Sesiones (`$_SESSION`)**:
   * Proteger `catalogo.php`, `carrito.php` y `admin.php`. Si no hay sesión, redirigir a `index.php?redirigido=true` antes de imprimir cualquier HTML.
   * Guardar el catálogo en `$_SESSION['catalogo']` al hacer login para que los cambios de stock realizados por el `admin` en `admin.php` persistan durante la sesión.
   * Restringir `admin.php` exclusivamente al rol `admin`.
   * En `logout.php`, vaciar `$_SESSION`, ejecutar `session_destroy()` y caducar la cookie `session_name()`.
3. **Seguridad CSRF**:
   * Generar al hacer login un token `hash('sha256', ...)` en `$_SESSION['token']`.
   * Enviarlo oculto en el formulario de confirmar compra de `carrito.php` y validarlo antes de procesar el pedido.

## Flujo de trabajo Git
1. Clona este repositorio.
2. Crea una rama con tu nombre: `git checkout -b apellido-nombre` (ya tenemos una carpeta para cada uno)
3. Realiza *commits* descriptivos al finalizar cada bloque funcional.
4. Sube junto al código una carpeta `/memoria` con un PDF (máx. 3 páginas) incluyendo capturas de:
   * DevTools (*Aplicación -> Cookies*) mostrando creación, modificación y borrado.
   * El fichero `sess_*` en el directorio temporal del servidor (`xampp/tmp`) antes y después del `logout.php`.
   * El bloqueo de seguridad al alterar o borrar el campo `token` en el formulario del carrito.
