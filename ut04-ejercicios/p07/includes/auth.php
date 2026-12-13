<?php
/**
 * PLANTILLA · UT04 · P07 · Funciones de sesión, autenticación y seguridad
 * Se incluye al principio de todas las páginas, antes de cualquier salida.
 * Documenta cada función con PHPDoc.
 */

date_default_timezone_set('Europe/Madrid');

const INACTIVIDAD_MAXIMA = 10 * 60;   // segundos sin peticiones antes de cerrar la sesión
const MAX_INTENTOS = 5;               // fallos seguidos antes de bloquear el login
const TIEMPO_BLOQUEO = 2 * 60;        // segundos de bloqueo

// TODO: inicia la sesión (si no lo está) con cookie_httponly, cookie_samesite Lax y use_strict_mode
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

/**
 * Escapa un texto para mostrarlo en HTML.
 */
function h(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Guarda un mensaje para mostrarlo en la siguiente petición.
 */
function flash(string $tipo, string $texto): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'texto' => $texto];
}

/**
 * Devuelve los mensajes pendientes y los borra de la sesión.
 */
function obtenerFlash(): array
{
    $mensajes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $mensajes;
}

/**
 * Devuelve los datos del usuario identificado o null si no hay nadie.
 */
function usuarioActual(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

/**
 * Si no hay ningún usuario identificado, redirige al login (¡con exit!).
 */
function requiereLogin(): void
{
    header('Cache-Control: no-store');

    if (usuarioActual() === null) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Exige estar identificado y tener un rol concreto. Si no se tiene, responde 403.
 */
function requiereRol(string $rol): void
{
    requiereLogin();

    if (usuarioActual()['rol'] !== $rol) {
        http_response_code(403);
        $titulo = 'Acceso denegado';
        require __DIR__ . '/cabecera.php';
        echo '<div class="notification is-danger">';
        echo '<h1 class="title">403 · Acceso denegado</h1>';
        echo '<p>No tienes permiso para ver esta página.</p>';
        echo '<p class="mt-3"><a class="button is-light" href="panel.php">Volver al panel</a></p>';
        echo '</div>';
        require __DIR__ . '/pie.php';
        exit;
    }
}

/**
 * Cierra la sesión por completo: datos, cookie del navegador y fichero del servidor.
 */
function cerrarSesion(): void
{
    $_SESSION = [];

    $parametros = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 3600,
        'path'     => $parametros['path'],
        'domain'   => $parametros['domain'],
        'secure'   => $parametros['secure'],
        'httponly' => $parametros['httponly'],
        'samesite' => $parametros['samesite'],
    ]);

    session_destroy();
}

/**
 * Devuelve el token anti-CSRF de la sesión; lo crea si no existe.
 */
function tokenCsrf(): string
{
    $_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

/**
 * Detiene la petición (código 400) si el token enviado no coincide con el de la sesión.
 */
function comprobarCsrf(): void
{
    $enviado = $_POST['csrf'] ?? '';

    if (!is_string($enviado) || !hash_equals(tokenCsrf(), $enviado)) {
        http_response_code(400);
        exit('Petición no válida. Recarga la página e inténtalo de nuevo.');
    }
}

// TODO: comprueba la inactividad en cada petición. Si hay usuario y han pasado más de
//       INACTIVIDAD_MAXIMA segundos desde $_SESSION['ultimo_acceso'], cierra la sesión y
//       redirige a login.php?motivo=caducada. Si no, actualiza $_SESSION['ultimo_acceso'].
if (usuarioActual() !== null) {
    $ultimoAcceso = $_SESSION['ultimo_acceso'] ?? time();

    if (time() - $ultimoAcceso > INACTIVIDAD_MAXIMA) {
        cerrarSesion();
        header('Location: login.php?motivo=caducada');
        exit;
    }

    $_SESSION['ultimo_acceso'] = time();
}
