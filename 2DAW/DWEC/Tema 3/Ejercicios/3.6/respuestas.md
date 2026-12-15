# Tarea 3.6. Documentos compuestos por múltiples ventanas y marcos

**Cierre:** jueves, 17 de diciembre de 2026, 00:00.

## Actividad 3.6.1 — Comunicación contenedor → iframe con `contentDocument`

Archivos: [`3.6.1-index.html`](./3.6.1-index.html) y [`3.6.1-marco.html`](./3.6.1-marco.html).

`index.html` aloja un `<iframe id="marcoTexto" src="3.6.1-marco.html">` junto a un `<input>` y un botón «Enviar al Marco». Al pulsar el botón, el script accede a `iframe.contentDocument.getElementById('salidaMarco')` y escribe el texto en el `<p>` del documento interno. Los dos archivos deben servirse bajo el mismo origen para que `contentDocument` no quede bloqueado por la política de mismo origen.

## Actividad 3.6.5 — Aislamiento defensivo con `iframe sandbox`

Archivos: [`3.6.5-visor_sandboxing.html`](./3.6.5-visor_sandboxing.html) y [`3.6.5-widget_terceros.html`](./3.6.5-widget_terceros.html).

`widget_terceros.html` incluye un `alert()` automático y un botón que intenta `window.top.location = ...` para secuestrar la navegación del contenedor.

`visor_sandboxing.html` ofrece tres modos seleccionables mediante botones:

- **Modo Estricto (`sandbox=""`)**: el iframe recarga con el atributo sandbox vacío. El script del widget no se ejecuta (el `alert` no aparece) y el botón de redirección es inerte. En la consola se puede ver el error de bloqueo de scripts.
- **Modo Scripts (`sandbox="allow-scripts"`)**: JavaScript puede ejecutarse dentro del iframe (el `alert` aparece), pero la redirección de `window.top.location` sigue bloqueada porque `allow-top-navigation` no está incluido.
- **Modo Abierto (sin `sandbox`)**: el iframe tiene acceso completo; el `alert` se ejecuta y el botón puede redirigir la ventana principal, demostrando el riesgo de incrustar contenido externo sin control.

El modo inicial al cargar la página es el estricto.
