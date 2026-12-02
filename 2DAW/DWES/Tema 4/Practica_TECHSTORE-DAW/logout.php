<?php
// TODO (UT4): Implementar cierre de sesión completo según apuntes:
// 1. session_start()
// 2. Vaciar $_SESSION = array()
// 3. session_destroy()
// 4. Eliminar cookie de sesión con setcookie(session_name(), '', time() - 1000, '/')
// 5. Redirigir a index.php
session_start();

$_SESSION = array();
session_destroy();

setcookie(session_name(), '', time() - 1000, '/');

header('Location: index.php');
exit;