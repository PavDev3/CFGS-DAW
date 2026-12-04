const CLAVE = "carrito_tienda";
const cuerpoTabla = document.querySelector("#tablaCarrito tbody");
const numArticulos = document.getElementById("numArticulos");
const importeTotal = document.getElementById("importeTotal");

function cargarCarrito() {
  const guardado = localStorage.getItem(CLAVE);
  return guardado ? JSON.parse(guardado) : [];
}

function guardarCarrito(carrito) {
  localStorage.setItem(CLAVE, JSON.stringify(carrito));
}

function pintarCarrito() {
  const carrito = cargarCarrito();

  cuerpoTabla.replaceChildren();
  let total = 0;

  carrito.forEach((producto) => {
    const fila = document.createElement("tr");
    fila.innerHTML = `<td>${producto.nombre}</td><td>${producto.precio.toFixed(2)} €</td>`;
    cuerpoTabla.append(fila);
    total += producto.precio;
  });

  numArticulos.textContent = carrito.length;
  importeTotal.textContent = total.toFixed(2);
}

document.querySelectorAll("button[data-id]").forEach((boton) => {
  boton.addEventListener("click", () => {
    const carrito = cargarCarrito();
    carrito.push({
      id: Number(boton.dataset.id),
      nombre: boton.dataset.nombre,
      precio: Number(boton.dataset.precio),
    });
    guardarCarrito(carrito);
    pintarCarrito();
  });
});

document.getElementById("btnVaciar").addEventListener("click", () => {
  localStorage.removeItem(CLAVE);
  pintarCarrito();
});

// Sincroniza el carrito al instante si se modifica desde otra pestaña
window.addEventListener("storage", (evento) => {
  if (evento.key === CLAVE) {
    pintarCarrito();
  }
});

pintarCarrito();
