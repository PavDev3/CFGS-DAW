# Trabajo Bootstrap — Tienda de cómics

**Trabajo en equipo** (la tarea permite pareja): Pablo Núñez + [NACH089](https://github.com/NACH089) — repositorio
de referencia del compañero: <https://github.com/NACH089/CFGS-DAW/tree/main/Dise%C3%B1oInterfacesWeb/TrabajoBootstrap>.
Mismo código en ambos repos porque es una única entrega conjunta, no dos trabajos independientes.

Desplegado en: <https://comic.pablonunez.dev>

Web sencilla de venta de cómics con 4 pestañas, hecha con **Bootstrap 5.3.3** por CDN y un `estilos.css` mínimo.

## Pestañas

| Pestaña | Contenido | Componentes Bootstrap |
| --- | --- | --- |
| Colección | Carrusel + tarjetas de cómics | `carousel`, `card`, `row-cols-*` |
| Carrito | Productos añadidos | `table`, `table-hover`, `img-thumbnail`, `btn` |
| Envío | Formulario de datos | `row`/`col-*`, `form-control`, `btn` |
| Factura | Resumen de compra | `table-bordered`, `badge`, utilidades de texto |

## Secciones Bootstrap usadas (referencia Eniun)

| Sección Eniun | Clases usadas en este trabajo | Dónde |
| --- | --- | --- |
| Sistema de columnas y contenedores | `container`, `row`, `col`, `col-md-*`, `col-12`, `row-cols-1`, `row-cols-md-3`, `g-3` | Layout general, cards y formulario |
| Texto, tipografía y colores | `display-6`, `h4`/`h5`, `fw-bold`, `small`, `text-body-secondary`, `text-end`, `text-center`, `bg-light`, `text-bg-success` | Títulos, textos secundarios y estado |
| Tablas | `table`, `table-hover`, `table-bordered`, `table-dark`, `table-light`, `table-responsive`, `align-middle` | Carrito y factura |
| Imágenes | `img-fluid`, `img-thumbnail`, `card-img-top`, `d-block`, `w-100` | Carrusel, cards y miniaturas del carrito |
| Botones | `btn`, `btn-sm`, `btn-dark`, `btn-outline-dark`, `btn-outline-danger`, `btn-outline-secondary` | Acciones en todas las pestañas |

## Atributos `data-bs-*`

- `data-bs-toggle="tab"` + `data-bs-target="#..."`: cambia de pestaña.
- `data-bs-ride="carousel"`: arranca el carrusel.
- `data-bs-target="#comicCarousel"` + `data-bs-slide="prev|next"`: controla el carrusel.

## Carrito funcional

- Botones `Añadir` con `data-price`: leen título e imagen de su `card`.
- Script al final de `index.html`: agrupa por título, suma cantidades y recalcula el total.
- `Quitar` elimina la línea; el carrito muestra `img-thumbnail` con la imagen del cómic.

## Flujo de compra

- `Tramitar pedido` usa `bootstrap.Tab` para abrir la pestaña Envío.
- `Guardar envío` valida los campos (`novalidate` + `was-validated`) y muestra `alert alert-success`.
- El aviso incluye `Ver factura`: usa `bootstrap.Tab` para abrir la factura ya rellena.
- Al guardar, `pintarFactura()` rellena fecha, cliente, líneas del carrito y total (con 3 € de envío).

## Portadas

- Imágenes reales de las portadas desde Open Library (`covers.openlibrary.org`): Watchmen, Maus y Akira.

## CSS propio (`estilos.css`)

- Carrusel y cards usan `object-fit: contain` para mostrar la portada vertical completa.
- El carrusel tiene fondo oscuro y el título queda debajo de la imagen.
- Miniaturas del carrito en vertical (48×64).
