<?php
/**
 * PLANTILLA · UT04 · P02: Preferencias de aspecto
 * Busca los comentarios TODO para saber dónde tienes que escribir el código PHP.
 */

// Valores permitidos (lista blanca) y valores por defecto
$permitidos = [
    'tema'   => ['claro', 'oscuro'],
    'letra'  => ['pequena', 'normal', 'grande'],
    'idioma' => ['es', 'en'],
];
$porDefecto = ['tema' => 'claro', 'letra' => 'normal', 'idioma' => 'es'];

// Tamaño base de la página para cada opción de letra
$tamanos = ['pequena' => '14px', 'normal' => '16px', 'grande' => '18px'];

// Textos de la página. TODO: completa el idioma inglés con las mismas claves.
$textos = [
    'es' => [
        'titulo'      => 'Preferencias',
        'intro'       => 'Elige cómo quieres ver esta página. Lo recordaremos durante un año.',
        'tema'        => 'Tema',
        'claro'       => 'Claro',
        'oscuro'      => 'Oscuro',
        'letra'       => 'Tamaño de letra',
        'pequena'     => 'Pequeña',
        'normal'      => 'Normal',
        'grande'      => 'Grande',
        'idioma'      => 'Idioma',
        'guardar'     => 'Guardar',
        'restablecer' => 'Restablecer',
        'guardado'    => 'Preferencias guardadas.',
        'borrado'     => 'Se han restablecido las preferencias por defecto.',
    ],
    'en' => [
        'titulo' => 'Preferences',
        // TODO
        'intro'       => 'Choose how you want to see this page. We will remember it for a year.',
        'tema'        => 'Theme',
        'claro'       => 'Light',
        'oscuro'      => 'Dark',
        'letra'       => 'Font size',
        'pequena'     => 'Small',
        'normal'      => 'Normal',
        'grande'      => 'Large',
        'idioma'      => 'Language',
        'guardar'     => 'Save',
        'restablecer' => 'Reset',
        'guardado'    => 'Preferences saved.',
        'borrado'     => 'Default preferences have been restored.',
    ],
];

$nombresIdioma = ['es' => 'Español', 'en' => 'English'];

function h(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function opcionesCookie(int $caducidad): array
{
    return ['expires' => $caducidad, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax'];
}

// TODO 1: escribe la función validarPreferencias($datos, $permitidos, $porDefecto): array
//         Devuelve un array con las tres claves; cada valor que no esté en su lista blanca
//         (o que falte) se sustituye por su valor por defecto.
function validarPreferencias(mixed $datos, array $permitidos, array $porDefecto): array
{
    if (!is_array($datos)) {
        $datos = [];
    }
    $resultado = [];
    foreach ($porDefecto as $clave => $valorDefecto) {
        $valor = $datos[$clave] ?? null;
        $resultado[$clave] = (is_string($valor) && in_array($valor, $permitidos[$clave], true))
            ? $valor
            : $valorDefecto;
    }
    return $resultado;
}

// TODO 2: si llega un POST:
//         - con accion = 'restablecer': borra la cookie y redirige con ?borrado=1
//         - si no: valida $_POST, guarda la cookie 'preferencias' con json_encode()
//           durante un año (httponly y samesite Lax) y redirige con ?guardado=1
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['accion'] ?? '') === 'restablecer') {
        setcookie('preferencias', '', opcionesCookie(time() - 3600));
        header('Location: ' . $_SERVER['PHP_SELF'] . '?borrado=1');
        exit;
    }
    $nuevas = validarPreferencias($_POST, $permitidos, $porDefecto);
    setcookie('preferencias', json_encode($nuevas), opcionesCookie(time() + 365 * 24 * 60 * 60));
    header('Location: ' . $_SERVER['PHP_SELF'] . '?guardado=1');
    exit;
}

// TODO 3: lee la cookie con json_decode(..., true) y valídala con tu función.
$leidas = json_decode($_COOKIE['preferencias'] ?? '', true);
$prefs = validarPreferencias($leidas, $permitidos, $porDefecto);            // TODO: sustituye por las preferencias leídas
$t = $textos[$prefs['idioma']];  // textos del idioma elegido

$aviso = null;
if (isset($_GET['guardado'])) {
    $aviso = $t['guardado'];
} elseif (isset($_GET['borrado'])) {
    $aviso = $t['borrado'];
}
?>
<!DOCTYPE html>
<!-- TODO 4: aplica el idioma (lang), el tema (data-theme="light" o "dark") y el tamaño de letra (style) -->
<html lang="<?= h($prefs['idioma']) ?>" data-theme="<?= $prefs['tema'] === 'oscuro' ? 'dark' : 'light' ?>" style="font-size: <?= h($tamanos[$prefs['letra']]) ?>;">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UT04 · P02: <?= h($t['titulo']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<section class="section">
    <div class="container" style="max-width: 550px;">
        <div class="box">
            <!-- TODO 5: muestra todos los textos desde $t, escapados -->
            <h1 class="title"><i class="fa fa-sliders"></i> <?= h($t['titulo']) ?></h1>
            <p class="mb-4"><?= h($t['intro']) ?></p>

            <!-- TODO 6: aviso si llega ?guardado=1 o ?borrado=1 -->
            <?php if ($aviso !== null): ?>
                <div class="notification is-success is-light"><?= h($aviso) ?></div>
            <?php endif; ?>

            <form method="post">
                <!-- TODO 7: genera las opciones con foreach desde $permitidos y marca las actuales
                             (checked / selected) para que el formulario sea persistente -->
                <div class="field">
                    <label class="label"><?= h($t['tema']) ?></label>
                    <div class="control">
                        <?php foreach ($permitidos['tema'] as $valor): ?>
                            <label class="radio mr-3"><input type="radio" name="tema" value="<?= h($valor) ?>" <?= $prefs['tema'] === $valor ? 'checked' : '' ?>> <?= h($t[$valor]) ?></label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="field">
                    <label class="label" for="letra"><?= h($t['letra']) ?></label>
                    <div class="select is-fullwidth">
                        <select name="letra" id="letra">
                            <?php foreach ($permitidos['letra'] as $valor): ?>
                                <option value="<?= h($valor) ?>" <?= $prefs['letra'] === $valor ? 'selected' : '' ?>><?= h($t[$valor]) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label class="label" for="idioma"><?= h($t['idioma']) ?></label>
                    <div class="select is-fullwidth">
                        <select name="idioma" id="idioma">
                            <?php foreach ($permitidos['idioma'] as $valor): ?>
                                <option value="<?= h($valor) ?>" <?= $prefs['idioma'] === $valor ? 'selected' : '' ?>><?= h($nombresIdioma[$valor]) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="field is-grouped mt-5">
                    <div class="control">
                        <button class="button is-link" name="accion" value="guardar">
                            <span class="icon"><i class="fa fa-save"></i></span><span><?= h($t['guardar']) ?></span>
                        </button>
                    </div>
                    <div class="control">
                        <button class="button is-light" name="accion" value="restablecer">
                            <span class="icon"><i class="fa fa-undo"></i></span><span><?= h($t['restablecer']) ?></span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
</body>

</html>
