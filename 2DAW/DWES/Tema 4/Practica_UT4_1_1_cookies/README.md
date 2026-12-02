# Práctica de clase UT4_1_1 - Gestión de consentimiento de cookies

Desarrollo web en entorno servidor (DWES), UT4: Cookies y sesiones. Individual, 45-60 min.
Cierre en Moodle: **martes, 3 de diciembre de 2026, 23:59**.

Enunciado completo en `Practica_UT4_1_1_cookies.pdf` (descargado de Moodle). Código de
partida con los 3 TODO en `politica_cookies.php` (el mismo nombre que pide la entrega).

Resumen funcional: banner de cookies con `setcookie()`/`$_COOKIE`, aceptar por POST,
revocar por GET (`?revocar=1`), persistencia 30 días. Ampliación opcional: botón
"Rechazar" con cookie `'no'` de 1 día.

## Resuelto

Los 3 TODO completados en `politica_cookies.php`:

1. `?revocar=1` por GET: `setcookie('cookies_aceptadas', '', time() - 3600, '/')` + redirigir.
2. Formulario `aceptar` por POST: `setcookie('cookies_aceptadas', 'si', time() + 30*24*60*60, '/')` + redirigir.
3. `$aceptadas = isset($_COOKIE['cookies_aceptadas'])`.

No se ha hecho la ampliación opcional (botón "Rechazar"), solo lo pedido como obligatorio.
Entregado en Moodle.

## Nota sobre la otra entrega de esta unidad

**Práctica de TECHSTORE-DAW** (misma UT4, cierra el **viernes 11 de diciembre, 00:00**) no
tiene ningún enunciado ni documento adjunto en Moodle — la descripción de la tarea está
vacía y no hay ningún recurso aparte (URL, PDF) con ese nombre en el índice del curso.
Probablemente se explicó en clase; pendiente de preguntar al profesor o revisar apuntes
propios antes de poder empezarla.
