const CLAVE = "tareasPendientes";
const listaTareas = document.getElementById("listaTareas");
const nuevaTarea = document.getElementById("nuevaTarea");

function cargarTareas() {
  const guardadas = localStorage.getItem(CLAVE);
  return guardadas ? JSON.parse(guardadas) : [];
}

function guardarTareas(tareas) {
  localStorage.setItem(CLAVE, JSON.stringify(tareas));
}

function pintarTarea(texto) {
  const item = document.createElement("li");
  item.textContent = texto;
  listaTareas.append(item);
}

document.getElementById("btnAñadir").addEventListener("click", () => {
  if (nuevaTarea.value.trim() === "") return;

  const tareas = cargarTareas();
  tareas.push(nuevaTarea.value);
  guardarTareas(tareas);
  pintarTarea(nuevaTarea.value);
  nuevaTarea.value = "";
});

document.getElementById("btnLimpiar").addEventListener("click", () => {
  localStorage.removeItem(CLAVE);
  listaTareas.replaceChildren();
});

cargarTareas().forEach(pintarTarea);
