<?php
/**
 * PLANTILLA · UT04 · P07 · Cierre de sesión
 */
require __DIR__ . '/includes/auth.php';

// TODO: solo por POST y con token CSRF válido.
//       Cierra la sesión por completo y redirige a login.php?motivo=salida
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarCsrf();
    cerrarSesion();
    header('Location: login.php?motivo=salida');
    exit;
}

header('Location: login.php');
exit;
