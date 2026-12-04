# Tarea 3.7. Mecanismos de persistencia y almacenamiento en el cliente web

**Cierre:** viernes 4 de diciembre, 00:00. Enunciado completo en [`Enunciado_3.7.pdf`](./Enunciado_3.7.pdf).

## Actividad 3.7.1 - Utilidades de cookies

Código en [`utilidades-cookies.js`](./utilidades-cookies.js) (biblioteca con `setCookie`, `getCookie`, `deleteCookie`) y página de prueba en [`3.7.1-demo-cookies.html`](./3.7.1-demo-cookies.html) / [`3.7.1-demo-cookies.js`](./3.7.1-demo-cookies.js) que guarda, lee y borra la cookie `alumnoActual`.

## Actividad 3.7.2 - Persistencia en la ficha de pacientes (3.5.1)

Código en [`3.7.2-pacientes-persistente.html`](./3.7.2-pacientes-persistente.html) / [`3.7.2-pacientes-persistente.js`](./3.7.2-pacientes-persistente.js).

Persistencia elegida: **localStorage** (para que los pacientes no se pierdan al cerrar el navegador). El modal `<dialog>` da de alta pacientes en la tabla igual que en la 3.5.1; cada paciente nuevo se añade al array guardado en `localStorage` serializado con `JSON.stringify()`, y al cargar la página se reconstruye la tabla con `JSON.parse()`.

## Actividad 3.7.3 - Lista de tareas pendientes

Código en [`3.7.3-lista-tareas.html`](./3.7.3-lista-tareas.html) / [`3.7.3-lista-tareas.js`](./3.7.3-lista-tareas.js).

Las tareas se guardan como array en `localStorage` (clave `tareasPendientes`). Al recargar la página se reconstruyen con `JSON.parse()`. El botón "Limpiar Todo" hace `removeItem()` y `replaceChildren()`.

## Actividad 3.7.4 - Carrito reactivo multi-pestaña

Código en [`3.7.4-carrito-multipestana.html`](./3.7.4-carrito-multipestana.html) / [`3.7.4-carrito-multipestana.js`](./3.7.4-carrito-multipestana.js).

Cada producto añadido se guarda en `localStorage` (clave `carrito_tienda`) y se repinta el importe total y el nº de artículos. Con `window.addEventListener("storage", ...)` cualquier pestaña abierta de la misma tienda se sincroniza al instante si se añade o se vacía el carrito desde otra pestaña.

## Actividad 3.7.5 - Banner de consentimiento RGPD

Código en [`banner_cookies.html`](./banner_cookies.html) / [`banner_cookies.js`](./banner_cookies.js).

- Al cargar, comprueba si existe la cookie `rgpd_consentimiento`; si no existe, muestra el banner.
- "Aceptar Todas" crea `rgpd_consentimiento=aceptado; max-age=2592000; path=/; SameSite=Lax` (30 días).
- "Rechazar" crea `rgpd_consentimiento=rechazado; path=/; SameSite=Lax` sin `max-age` (cookie de sesión).
- "Restablecer Consentimiento" borra la cookie (`max-age=0`) y vuelve a mostrar el banner, para poder probarlo varias veces.

## Actividad 3.7.6 - Asistente de matrícula multipaso

Código en [`3.7.6-matricula-multipaso.html`](./3.7.6-matricula-multipaso.html) / [`3.7.6-matricula-multipaso.js`](./3.7.6-matricula-multipaso.js).

- Paso 1 (nombre y DNI): al pulsar "Siguiente" valida que no estén vacíos y guarda los datos en `sessionStorage` (clave `matricula_paso1`) antes de pasar al paso 2.
- Paso 2 (checkboxes de módulos): "Atrás" recupera los datos del paso 1 desde `sessionStorage`; "Confirmar Matrícula" muestra el resumen y vacía `sessionStorage` con `removeItem()`.
- Si se refresca la página (F5) a mitad del proceso, el script detecta los datos guardados en `sessionStorage` y restaura directamente el paso 2 sin perder lo ya introducido.
