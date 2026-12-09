// Biblioteca modular para la gestión de cookies

function setCookie(nombre, valor, diasExpiracion, ruta = "/") {
  const maxAge = diasExpiracion * 24 * 60 * 60;
  document.cookie = `${nombre}=${encodeURIComponent(valor)}; max-age=${maxAge}; path=${ruta}`;
}

function getCookie(nombre) {
  const cookies = document.cookie.split("; ");

  for (const cookie of cookies) {
    const [clave, valor] = cookie.split("=");
    if (clave === nombre) {
      return valor ? decodeURIComponent(valor) : null;
    }
  }

  return null;
}

function deleteCookie(nombre, ruta = "/") {
  document.cookie = `${nombre}=; max-age=0; path=${ruta}`;
}
