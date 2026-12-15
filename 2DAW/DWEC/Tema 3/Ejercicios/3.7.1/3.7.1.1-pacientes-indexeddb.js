// Persistencia mediante IndexedDB (3.5.1 adaptado de la versión localStorage 3.7.2)
let db;

const modal = document.getElementById('modal-paciente');
const form = document.getElementById('form-paciente');
const tabla = document.querySelector('#tabla-pacientes tbody');

// Abrir / crear la base de datos
const dbRequest = indexedDB.open('PacientesDB', 1);

dbRequest.onupgradeneeded = (e) => {
  const baseDatos = e.target.result;
  if (!baseDatos.objectStoreNames.contains('pacientes')) {
    // id generado automáticamente (autoIncrement), almacenado en la propia clave
    baseDatos.createObjectStore('pacientes', { keyPath: 'id', autoIncrement: true });
  }
};

dbRequest.onsuccess = (e) => {
  db = e.target.result;
  cargarYPintar();
};

dbRequest.onerror = () => console.error('Error al abrir IndexedDB');

function cargarYPintar() {
  const tx = db.transaction('pacientes', 'readonly');
  const store = tx.objectStore('pacientes');
  const req = store.getAll();
  req.onsuccess = (e) => {
    tabla.replaceChildren();
    e.target.result.forEach(pintarFila);
  };
}

function pintarFila(paciente) {
  const fila = document.createElement('tr');
  fila.innerHTML = `
    <td>${paciente.id}</td>
    <td>${paciente.nombre}</td>
    <td>${paciente.especialidad}</td>
    <td>${paciente.fecha}</td>
  `;
  tabla.append(fila);
}

document.getElementById('btn-abrir-modal').addEventListener('click', () => {
  modal.showModal();
});

form.addEventListener('close', () => {
  if (form.returnValue !== 'guardar') {
    form.reset();
    return;
  }

  const nuevoPaciente = {
    nombre: document.getElementById('nombre').value,
    especialidad: document.getElementById('especialidad').value,
    fecha: document.getElementById('fecha').value,
  };

  const tx = db.transaction('pacientes', 'readwrite');
  tx.objectStore('pacientes').add(nuevoPaciente);
  tx.oncomplete = () => {
    cargarYPintar();
    if (Notification.permission === 'granted') {
      new Notification('Cita guardada', {
        body: `${nuevoPaciente.nombre} — ${nuevoPaciente.fecha}`,
      });
    }
  };

  form.reset();
});

if (Notification.permission === 'default') {
  Notification.requestPermission();
}
