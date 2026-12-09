const banner = document.getElementById("banner-cookies");

function leerCookie(nombre) {
  const cookies = document.cookie.split("; ");
  for (const cookie of cookies) {
    const [clave, valor] = cookie.split("=");
    if (clave === nombre) return valor;
  }
  return null;
}

function comprobarConsentimiento() {
  const consentimiento = leerCookie("rgpd_consentimiento");
  banner.style.display = consentimiento ? "none" : "block";
}

document.getElementById("btnAceptar").addEventListener("click", () => {
  document.cookie = "rgpd_consentimiento=aceptado; max-age=2592000; path=/; SameSite=Lax";
  banner.style.display = "none";
});

document.getElementById("btnRechazar").addEventListener("click", () => {
  // Cookie de sesión: sin max-age, se destruye al cerrar el navegador
  document.cookie = "rgpd_consentimiento=rechazado; path=/; SameSite=Lax";
  banner.style.display = "none";
});

document.getElementById("btnRestablecer").addEventListener("click", () => {
  document.cookie = "rgpd_consentimiento=; max-age=0; path=/";
  comprobarConsentimiento();
});

comprobarConsentimiento();
