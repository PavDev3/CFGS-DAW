const CLAVE_PASO1 = "matricula_paso1";

const fase1 = document.getElementById("fase1");
const fase2 = document.getElementById("fase2");
const resumen = document.getElementById("resumen");
const nombre = document.getElementById("nombre");
const dni = document.getElementById("dni");

document.getElementById("btnSiguiente").addEventListener("click", () => {
  if (nombre.value.trim() === "" || dni.value.trim() === "") return;

  sessionStorage.setItem(CLAVE_PASO1, JSON.stringify({ nombre: nombre.value, dni: dni.value }));
  fase1.hidden = true;
  fase2.hidden = false;
});

document.getElementById("btnAtras").addEventListener("click", () => {
  const datosPaso1 = JSON.parse(sessionStorage.getItem(CLAVE_PASO1));
  nombre.value = datosPaso1.nombre;
  dni.value = datosPaso1.dni;
  fase2.hidden = true;
  fase1.hidden = false;
});

document.getElementById("btnConfirmar").addEventListener("click", () => {
  const datosPaso1 = JSON.parse(sessionStorage.getItem(CLAVE_PASO1));
  const modulos = [...document.querySelectorAll('#fase2 input[type="checkbox"]:checked')]
    .map((casilla) => casilla.value);

  document.getElementById("textoResumen").textContent =
    `${datosPaso1.nombre} (DNI ${datosPaso1.dni}) matriculado en: ${modulos.join(", ")}`;

  sessionStorage.removeItem(CLAVE_PASO1);
  fase2.hidden = true;
  resumen.hidden = false;
});

// Si se refresca la página a mitad del proceso, restaura la fase 2 con los datos guardados
const datosGuardados = sessionStorage.getItem(CLAVE_PASO1);
if (datosGuardados) {
  const datosPaso1 = JSON.parse(datosGuardados);
  nombre.value = datosPaso1.nombre;
  dni.value = datosPaso1.dni;
  fase1.hidden = true;
  fase2.hidden = false;
}
