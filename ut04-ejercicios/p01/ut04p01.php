<?php
/**
 * PLANTILLA · UT04 · P01: Contador de visitas con cookies
 * Busca los comentarios TODO para saber dónde tienes que escribir el código PHP.
 * Recuerda: setcookie() y header() van ANTES de cualquier salida (antes del DOCTYPE).
 */

date_default_timezone_set('Europe/Madrid');

const DURACION_COOKIE = 30 * 24 * 60 * 60;

function opcionesCookie(int $caducidad): array
{
    return ['expires' => $caducidad, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax'];
}

function h(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

// TODO 1: si llega un POST con accion = 'olvidar', borra las cookies 'visitas' y 'ultima_visita'
//         (caducidad en el pasado, misma ruta) y redirige a esta misma página. No olvides exit.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'olvidar') {
    setcookie('visitas', '', opcionesCookie(time() - 3600));
    setcookie('ultima_visita', '', opcionesCookie(time() - 3600));
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// TODO 2: lee las cookies y valídalas con filter_var():
//         - 'visitas' debe ser un entero >= 0 (si no, 0)
//         - 'ultima_visita' debe ser un entero positivo (si no, null)
$visitasPrevias = filter_var($_COOKIE['visitas'] ?? null, FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 0]]);
if (!is_int($visitasPrevias)) {
    $visitasPrevias = 0;
}

$ultimaVisitaLeida = filter_var($_COOKIE['ultima_visita'] ?? null, FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]);
if (!is_int($ultimaVisitaLeida)) {
    $ultimaVisitaLeida = null;
}

// TODO 3: calcula $visitaActual y guarda las dos cookies durante 30 días.
//         Usa las opciones 'path' => '/', 'httponly' => true y 'samesite' => 'Lax'.
$visitaCalculada = $visitasPrevias + 1;
setcookie('visitas', (string) $visitaCalculada, opcionesCookie(time() + DURACION_COOKIE));
setcookie('ultima_visita', (string) time(), opcionesCookie(time() + DURACION_COOKIE));

$visitaActual = $visitaCalculada;       // TODO: sustituye por el valor calculado
$ultimaVisita = $ultimaVisitaLeida;     // TODO: sustituye por el valor leído de la cookie
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UT04 · P01: Contador de visitas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<section class="section">
    <div class="container" style="max-width: 550px;">
        <div class="box has-text-centered">
            <h1 class="title"><i class="fa fa-eye"></i> Contador de visitas</h1>

            <!-- TODO 4: muestra un mensaje u otro según sea la primera visita o no -->
            <?php if ($visitaActual === 1): ?>
                <p class="is-size-4">¡Bienvenido! Es la primera vez que entras.</p>
            <?php else: ?>
                <p class="is-size-4">Es tu visita número <strong><?= h((string) $visitaActual) ?></strong>.</p>
                <?php if ($ultimaVisita !== null): ?>
                    <p class="mt-2">Tu última visita fue el <strong><?= h(date('d/m/Y \a \l\a\s H:i', $ultimaVisita)) ?></strong>.</p>
                <?php endif; ?>
            <?php endif; ?>

            <form method="post" class="mt-5">
                <input type="hidden" name="accion" value="olvidar">
                <button class="button is-danger is-light">
                    <span class="icon"><i class="fa fa-trash"></i></span>
                    <span>Olvidarme</span>
                </button>
            </form>
        </div>
    </div>
</section>
</body>

</html>
