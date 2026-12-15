# Tarea 3.7.1. IndexedDB

**Cierre:** jueves, 17 de diciembre de 2026, 00:00.

## Actividad 3.7.1.1 — Persistencia de pacientes mediante IndexedDB

Archivos: [`3.7.1.1-pacientes-indexeddb.html`](./3.7.1.1-pacientes-indexeddb.html) y [`3.7.1.1-pacientes-indexeddb.js`](./3.7.1.1-pacientes-indexeddb.js).

Partiendo del ejercicio 3.5.1 (tabla de pacientes con `<dialog>`) y de la versión con `localStorage` del 3.7.2, se migra la persistencia a **IndexedDB**:

- **Base de datos**: `PacientesDB`, versión 1.
- **Object Store**: `pacientes` con `keyPath: 'id'` y `autoIncrement: true` (el navegador genera el ID automáticamente, equivalente a una clave primaria autoincremental).
- **Alta**: se abre una transacción `readwrite` y se llama a `store.add(paciente)`. El ID asignado por IndexedDB aparece directamente en la fila al recargar el store.
- **Lectura inicial**: transacción `readonly` con `store.getAll()` para pintar toda la tabla al arrancar la página, igual que el `JSON.parse(localStorage.getItem(...))` de la versión anterior pero sin serialización manual.
- **Notificación**: la `Notification API` informa del alta de la cita dentro de `tx.oncomplete`, garantizando que los datos ya están en disco antes de lanzar el aviso.

Diferencia clave respecto a `localStorage`: la escritura es **asíncrona** (no bloquea la interfaz) y `tx.oncomplete` asegura que el commit se ha completado en disco antes de refrescar la tabla.
