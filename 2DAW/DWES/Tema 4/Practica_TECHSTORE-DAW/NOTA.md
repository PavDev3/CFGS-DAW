# Práctica de TECHSTORE-DAW (UT3 + UT4)

Entrega en Moodle: "Práctica de TECHSTORE-DAW" (curso 5199, Desarrollo web en entorno
servidor). Cierra el **viernes 11 de diciembre de 2026**.

El enunciado no está en Moodle — está en el repositorio de la asignatura que Moodle enlaza
en "WEBS DE REFERENCIA" → **Repositorio DWES 2627**:
<https://github.com/mamagar403-beep/DWES2627>, dentro de `techstore-daw/README.md`.

Copiado aquí tal cual (plantilla sin resolver, maquetación HTML/CSS ya dada):

- `index.php`, `admin.php`, `carrito.php`, `catalogo.php`, `logout.php`
- `includes/cabecera.php`, `includes/datos.php`, `includes/funciones.php`
- `css/estilos.css`
- `README.md` — enunciado completo (arrays, funciones, excepciones, formularios
  filtrados en UT3; cookies, sesiones y token CSRF en UT4), con los `// TODO` repartidos
  por los archivos.

**Importante (flujo de git del profesor):** el repositorio del profesor es compartido por
toda la clase (16 contribuidores), con una rama/carpeta por alumno
(`<Apellido>/techstore-daw/`). La entrega "oficial" según el enunciado del profesor es
hacer fork/rama propia de **ese** repositorio, no de este (`CFGS-DAW`). Esta copia es solo
para tenerlo a mano y trabajar la lógica; falta decidir si el resultado final también se
sube a la rama propia del repositorio del profesor antes de entregar en Moodle.

**Resuelto** — UT3 y UT4 completos, ver commits en la rama `nunez-pablo` del fork:
<https://github.com/PavDev3/dwes2627/tree/nunez-pablo/Pablo/techstore-daw>

PR hacia el repo del profesor (pendiente de que Pablo la abra, la API no permite
abrir PRs contra un repo ajeno): <https://github.com/PavDev3/dwes2627/pull/new/nunez-pablo>

**Pendiente de verdad**: la carpeta `/memoria` con el PDF (máx. 3 páginas) con
capturas de DevTools/cookies y del archivo `sess_*` del servidor, que pide el
enunciado — necesita un PHP corriendo de verdad con navegador, no se puede generar
sin levantarlo.
