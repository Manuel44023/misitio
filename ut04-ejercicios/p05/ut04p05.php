<?php
/**
 * PLANTILLA · UT04 · P05: Inscripción en tres pasos
 * Busca los comentarios TODO para saber dónde tienes que escribir el código PHP.
 * El paso actual llega por GET (?paso=1, 2 o 3) y los datos se guardan en $_SESSION['inscripcion'].
 */

// TODO 1: inicia la sesión de forma segura
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

$cursos = [
    'php'   => 'Iniciación a PHP',
    'git'   => 'Git y GitHub',
    'bulma' => 'Maquetación con Bulma',
    'ci4'   => 'CodeIgniter 4',
];
$modalidades = ['presencial' => 'Presencial', 'linea' => 'En línea'];
$titulosPasos = [1 => 'Datos personales', 2 => 'Curso', 3 => 'Confirmación'];

function h(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function irAPaso(int $paso): never
{
    header('Location: ' . $_SERVER['PHP_SELF'] . '?paso=' . $paso);
    exit;
}

function claseError(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? ' is-danger' : '';
}

// TODO 2: escribe primerPasoPendiente(array $datos): int
//         Devuelve 1 si faltan nombre o email, 2 si faltan curso o modalidad y 3 en otro caso.
function primerPasoPendiente(array $datos): int
{
    if (empty($datos['nombre']) || empty($datos['email'])) {
        return 1;
    }
    if (empty($datos['curso']) || empty($datos['modalidad'])) {
        return 2;
    }
    return 3;
}

$datos = $_SESSION['inscripcion'] ?? [];

$numeroFinal = $_SESSION['numero_inscripcion'] ?? null;
unset($_SESSION['numero_inscripcion']);

// TODO 3: lee el paso de $_GET y valídalo (1 a 3). Si es posterior al primer paso pendiente,
//         redirige a ese paso (control del flujo).
$pasoLeido = filter_input(INPUT_GET, 'paso', FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1, 'max_range' => 3]]);
if (!is_int($pasoLeido)) {
    $pasoLeido = 1;
}
$pendiente = primerPasoPendiente($datos);
if ($pasoLeido > $pendiente) {
    irAPaso($pendiente);
}

// TODO 4: procesa el POST:
//         - accion = 'cancelar': borra $_SESSION['inscripcion'] y vuelve al paso 1
//         - paso 1: valida nombre (2-60 caracteres) y email; si todo va bien, guarda y ve al paso 2
//         - paso 2: valida curso y modalidad con lista blanca; si todo va bien, guarda y ve al paso 3
//         - paso 3 con accion = 'confirmar': genera un número de inscripción, borra los datos
//           y muestra el mensaje final
$errores = [];
$valores = $datos;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'cancelar') {
        unset($_SESSION['inscripcion']);
        irAPaso(1);
    }

    if ($pasoLeido === 1) {
        $valores['nombre'] = trim((string) ($_POST['nombre'] ?? ''));
        $valores['email']  = trim((string) ($_POST['email'] ?? ''));
        $largo = mb_strlen($valores['nombre']);
        if ($largo < 2 || $largo > 60) {
            $errores['nombre'] = 'El nombre debe tener entre 2 y 60 caracteres.';
        }
        if (filter_var($valores['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errores['email'] = 'Escribe un correo electrónico válido.';
        }
        if (!$errores) {
            $_SESSION['inscripcion']['nombre'] = $valores['nombre'];
            $_SESSION['inscripcion']['email']  = $valores['email'];
            irAPaso(2);
        }
    } elseif ($pasoLeido === 2) {
        $valores['curso']     = (string) ($_POST['curso'] ?? '');
        $valores['modalidad'] = (string) ($_POST['modalidad'] ?? '');
        if (!array_key_exists($valores['curso'], $cursos)) {
            $errores['curso'] = 'Elige uno de los cursos de la lista.';
        }
        if (!array_key_exists($valores['modalidad'], $modalidades)) {
            $errores['modalidad'] = 'Elige la modalidad.';
        }
        if (!$errores) {
            $_SESSION['inscripcion']['curso']     = $valores['curso'];
            $_SESSION['inscripcion']['modalidad'] = $valores['modalidad'];
            irAPaso(3);
        }
    } elseif ($pasoLeido === 3 && $accion === 'confirmar') {
        $_SESSION['numero_inscripcion'] = 'INS-' . date('Y') . '-' . random_int(10000, 99999);
        unset($_SESSION['inscripcion']);
        irAPaso(1);
    }
}

$paso = $pasoLeido;   // TODO: sustituye por el paso validado
$progreso = [1 => 0, 2 => 50, 3 => 100][$paso];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UT04 · P05: Inscripción en tres pasos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<section class="section">
    <div class="container" style="max-width: 600px;">
        <h1 class="title"><i class="fa fa-sun-o"></i> Cursos de verano 2027</h1>

        <?php if ($numeroFinal !== null): ?>
            <!-- MENSAJE FINAL (tras confirmar) -->
            <div class="notification is-success mt-4">
                <p class="is-size-5"><i class="fa fa-check-circle"></i> ¡Inscripción completada!</p>
                <p>Tu número de inscripción es <strong><?= h($numeroFinal) ?></strong>.</p>
            </div>
            <a class="button is-link" href="?paso=1">Hacer otra inscripción</a>
        <?php else: ?>

        <!-- TODO 5: marca como activo (is-active) el paso actual y ajusta la barra de progreso -->
        <div class="tabs is-toggle is-fullwidth is-small mb-2">
            <ul>
                <?php foreach ($titulosPasos as $n => $titulo): ?>
                    <li class="<?= $n === $paso ? 'is-active' : '' ?>"><a><?= h("$n · $titulo") ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <progress class="progress is-link is-small" value="<?= $progreso ?>" max="100"><?= $progreso ?> %</progress>

        <div class="box">
            <!-- TODO 6: muestra solo el bloque del paso actual. Rellena los campos con lo que haya
                         en la sesión y muestra los errores debajo de cada campo (clase is-danger). -->
            <form method="post" novalidate>
                <?php if ($paso === 1): ?>
                    <!-- PASO 1 -->
                    <div class="field">
                        <label class="label" for="nombre">Nombre y apellidos</label>
                        <input class="input<?= claseError($errores, 'nombre') ?>" id="nombre" name="nombre"
                               value="<?= h($valores['nombre'] ?? '') ?>">
                        <?php if (isset($errores['nombre'])): ?>
                            <p class="help is-danger"><?= h($errores['nombre']) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="field">
                        <label class="label" for="email">Correo electrónico</label>
                        <input class="input<?= claseError($errores, 'email') ?>" type="email" id="email" name="email"
                               value="<?= h($valores['email'] ?? '') ?>">
                        <?php if (isset($errores['email'])): ?>
                            <p class="help is-danger"><?= h($errores['email']) ?></p>
                        <?php endif; ?>
                    </div>

                <?php elseif ($paso === 2): ?>
                    <!-- PASO 2 -->
                    <div class="field">
                        <label class="label" for="curso">Curso</label>
                        <div class="select is-fullwidth<?= claseError($errores, 'curso') ?>">
                            <select id="curso" name="curso">
                                <option value="">Elige un curso…</option>
                                <?php foreach ($cursos as $clave => $nombreCurso): ?>
                                    <option value="<?= h($clave) ?>" <?= ($valores['curso'] ?? '') === $clave ? 'selected' : '' ?>>
                                        <?= h($nombreCurso) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if (isset($errores['curso'])): ?>
                            <p class="help is-danger"><?= h($errores['curso']) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="field">
                        <label class="label">Modalidad</label>
                        <?php foreach ($modalidades as $clave => $nombreModalidad): ?>
                            <label class="radio mr-3">
                                <input type="radio" name="modalidad" value="<?= h($clave) ?>"
                                    <?= ($valores['modalidad'] ?? '') === $clave ? 'checked' : '' ?>>
                                <?= h($nombreModalidad) ?>
                            </label>
                        <?php endforeach; ?>
                        <?php if (isset($errores['modalidad'])): ?>
                            <p class="help is-danger"><?= h($errores['modalidad']) ?></p>
                        <?php endif; ?>
                    </div>

                <?php else: ?>
                    <!-- PASO 3 -->
                    <h2 class="subtitle">Revisa tus datos</h2>
                    <table class="table is-fullwidth">
                        <tr><th>Nombre</th><td><?= h($datos['nombre']) ?></td></tr>
                        <tr><th>Correo</th><td><?= h($datos['email']) ?></td></tr>
                        <tr><th>Curso</th><td><?= h($cursos[$datos['curso']]) ?></td></tr>
                        <tr><th>Modalidad</th><td><?= h($modalidades[$datos['modalidad']]) ?></td></tr>
                    </table>
                <?php endif; ?>

                <div class="field is-grouped is-grouped-right mt-5">
                    <!-- "Atrás" es un enlace al paso anterior (no aparece en el paso 1) -->
                    <?php if ($paso > 1): ?>
                        <p class="control"><a class="button" href="?paso=<?= $paso - 1 ?>"><i class="fa fa-arrow-left mr-2"></i> Atrás</a></p>
                    <?php endif; ?>
                    <!-- En los pasos 1 y 2, "Siguiente"; en el 3, "Confirmar" -->
                    <?php if ($paso < 3): ?>
                        <p class="control"><button class="button is-link" name="accion" value="siguiente">Siguiente <i class="fa fa-arrow-right ml-2"></i></button></p>
                    <?php else: ?>
                        <p class="control"><button class="button is-success" name="accion" value="confirmar"><i class="fa fa-check mr-2"></i> Confirmar</button></p>
                    <?php endif; ?>
                </div>
            </form>

            <!-- Cancelar va en su propio formulario POST -->
            <form method="post">
                <input type="hidden" name="accion" value="cancelar">
                <button class="button is-danger is-light is-small">Cancelar inscripción</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</section>
</body>

</html>
