// Persistencia elegida: localStorage (los pacientes se mantienen aunque se cierre el navegador)
const CLAVE = "pacientes";

const modal = document.getElementById("modal-paciente");
const form = document.getElementById("form-paciente");
const tabla = document.querySelector("#tabla-pacientes tbody");

document.getElementById("btn-abrir-modal").addEventListener("click", () => {
  modal.showModal();
});

function cargarPacientes() {
  const guardados = localStorage.getItem(CLAVE);
  return guardados ? JSON.parse(guardados) : [];
}

function guardarPacientes(pacientes) {
  localStorage.setItem(CLAVE, JSON.stringify(pacientes));
}

function pintarFila(paciente) {
  const fila = document.createElement("tr");
  fila.innerHTML = `
    <td>${paciente.id}</td>
    <td>${paciente.nombre}</td>
    <td>${paciente.especialidad}</td>
    <td>${paciente.fecha}</td>
  `;
  tabla.append(fila);
}

form.addEventListener("close", () => {
  if (form.returnValue !== "guardar") {
    form.reset();
    return;
  }

  const pacientes = cargarPacientes();
  const nuevoPaciente = {
    id: pacientes.length + 1,
    nombre: document.getElementById("nombre").value,
    especialidad: document.getElementById("especialidad").value,
    fecha: document.getElementById("fecha").value,
  };

  pacientes.push(nuevoPaciente);
  guardarPacientes(pacientes);
  pintarFila(nuevoPaciente);
  form.reset();

  if (Notification.permission === "granted") {
    new Notification("Cita guardada", { body: `${nuevoPaciente.nombre} - ${nuevoPaciente.fecha}` });
  }
});

if (Notification.permission === "default") {
  Notification.requestPermission();
}

cargarPacientes().forEach(pintarFila);
