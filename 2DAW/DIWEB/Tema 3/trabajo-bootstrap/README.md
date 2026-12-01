# Trabajo Bootstrap — origen de cada parte

`index.html` mezcla 4 plantillas (carrusel, blog, pricing y checkout) de `bootstrap-5.3.9-examples/` (Bootstrap por CDN, CSS propio en `estilos.css`).

| Parte    | Ejemplo origen        | Dónde está en el origen                                            | Dónde está en `index.html` |
| -------- | --------------------- | ------------------------------------------------------------------ | -------------------------- |
| Carrusel | `carousel/index.html` | `<div id="myCarousel" class="carousel slide">` (líneas 233-361)    | líneas 12-33               |
| Blog     | `blog/index.html`     | tarjeta `row g-0 border rounded overflow-hidden` (líneas ~299-340) | líneas 37-44               |
| Pricing  | `pricing/index.html`  | `row row-cols-1 row-cols-md-3` con `card` (líneas 258-325)         | líneas 47-75               |
| Carrito  | `checkout/index.html` | `h4` "Your cart" + `ul.list-group` (líneas 211-249)                | líneas 77-99               |

## Atributos `data-bs-*` (están en la plantilla `carousel`)

Son atributos que lee el JavaScript de Bootstrap (`bootstrap.bundle.min.js`), sin escribir JS propio:

- `data-bs-ride="carousel"` (origen línea 233): el carrusel avanza solo.
- `data-bs-target="#myCarousel"` (origen líneas 340-355): a qué carrusel afecta el botón (el `id`).
- `data-bs-slide="prev|next"` (origen líneas 340-355): flecha anterior o siguiente.

## CSS propio (`estilos.css`)

- `.carousel-item { height }` → de `carousel/carousel.css`.
- `.slide-1/.slide-2` → colores de fondo propios en lugar de imágenes.
