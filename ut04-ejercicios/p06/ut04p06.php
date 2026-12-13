<?php
/**
 * PLANTILLA · UT04 · P06: Panel con autenticación HTTP Basic
 * Busca los comentarios TODO para saber dónde tienes que escribir el código PHP.
 */

date_default_timezone_set('Europe/Madrid');

// TODO 1: usuarios autorizados: usuario => hash de la contraseña.
//         Genera los hashes con crear-hash.php:  php crear-hash.php "Tecnico#2026"
$usuarios = [
    'tecnico' => '$2y$10$OYJRMAN5F.UYT5pHIC6gluSCEtnDVoiFBeL4b4iW6W8wbxSeJWoc.',   // Tecnico#2026
    'jefa'    => '$2y$10$mPSrOeivJp10dEzq2gldDOj18itxXJIpw6mGB4g6rnVht.OMI7Fqe',   // Jefa#2026
];

function h(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// TODO 2: lee $_SERVER['PHP_AUTH_USER'] y $_SERVER['PHP_AUTH_PW'] y comprueba la contraseña
//         con password_verify(). Si no son válidas, envía la cabecera
//         WWW-Authenticate: Basic realm="Panel del servidor", el código 401, un mensaje y exit.
$usuario = $_SERVER['PHP_AUTH_USER'] ?? null;
$clave   = $_SERVER['PHP_AUTH_PW'] ?? null;

if ($usuario === null) {
    $cabecera = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (stripos($cabecera, 'Basic ') === 0) {
        $partes = explode(':', (string) base64_decode(substr($cabecera, 6)), 2);
        if (count($partes) === 2) {
            [$usuario, $clave] = $partes;
        }
    }
}

if ($usuario === null || $clave === null || !isset($usuarios[$usuario])
    || !password_verify($clave, $usuarios[$usuario])) {
    header('WWW-Authenticate: Basic realm="Panel del servidor"');
    http_response_code(401);
    echo '<h1>401 · Acceso no autorizado</h1><p>Necesitas un usuario y una contraseña válidos.</p>';
    exit;
}

// TODO 3: prepara los datos del panel: usuario, fecha y hora, PHP_VERSION,
//         $_SERVER['SERVER_SOFTWARE'] y $_SERVER['REMOTE_ADDR']
$datosPanel = [
    'Usuario identificado'  => $usuario,
    'Fecha y hora'          => date('d/m/Y H:i:s'),
    'Versión de PHP'        => PHP_VERSION,
    'Software del servidor' => $_SERVER['SERVER_SOFTWARE'] ?? 'desconocido',
    'IP del cliente'        => $_SERVER['REMOTE_ADDR'] ?? 'desconocida',
];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UT04 · P06: Panel del servidor</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<section class="section">
    <div class="container" style="max-width: 600px;">
        <div class="box">
            <h1 class="title"><i class="fa fa-server"></i> Panel del servidor</h1>
            <!-- TODO 4: genera las filas recorriendo los datos y escápalos -->
            <table class="table is-fullwidth">
                <?php foreach ($datosPanel as $etiqueta => $valor): ?>
                    <tr><th><?= h($etiqueta) ?></th><td><?= h((string) $valor) ?></td></tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</section>
</body>

</html>
<?php
/*
 * RESPUESTAS
 *
 * 1. Valor de Authorization y resultado de atob():
 *    Authorization: Basic dGVjbmljbzpUZWNuaWNvIzIwMjY=
 *    atob('dGVjbmljbzpUZWNuaWNvIzIwMjY=') da "tecnico:Tecnico#2026".
 *    Base64 no es cifrado: se ven el usuario y la contraseña. Por eso Basic necesita HTTPS.
 *
 * 2. ¿Cómo se cierra la sesión? ¿Qué pasa al cerrar la pestaña y volver a entrar?
 *    No hay botón de cerrar sesión: el navegador guarda las credenciales y las envía
 *    en cada petición. Si cierro la pestaña y vuelvo a entrar, entro sin que me las pida.
 *    Solo se cierra cerrando el navegador entero.
 *
 * 3. Código de estado con -u y sin -u:
 *    Con -u 'tecnico:Tecnico#2026': 200 OK.
 *    Sin -u: 401 Unauthorized (con la cabecera WWW-Authenticate).
 */
