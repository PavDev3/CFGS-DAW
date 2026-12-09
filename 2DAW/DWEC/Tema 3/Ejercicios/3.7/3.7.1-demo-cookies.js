const resultado = document.getElementById("resultado");

document.getElementById("btnGuardar").addEventListener("click", () => {
  setCookie("alumnoActual", "Pablo Núñez", 7);
  resultado.textContent = getCookie("alumnoActual");
});

document.getElementById("btnLeer").addEventListener("click", () => {
  resultado.textContent = getCookie("alumnoActual") ?? "no existe";
});

document.getElementById("btnBorrar").addEventListener("click", () => {
  deleteCookie("alumnoActual");
  resultado.textContent = "borrada";
});
