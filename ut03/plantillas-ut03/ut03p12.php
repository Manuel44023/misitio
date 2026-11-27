<?php
function h(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

function fmt(float $valor): string
{
    return number_format($valor, 1, ',', '.');
}

function marcado(string $grupo, string $opcion, array $valores): string
{
    return ($valores[$grupo] ?? '') === $opcion ? 'checked' : '';
}

$esperanza = ['hombre' => 81.4, 'mujer' => 86.5];
$preguntas = [
    'tabaco' => ['titulo' => '¿Fumas o has fumado?', 'ayuda' => 'Cuenta cigarrillos, puros y pipa.', 'opciones' => [
        'nunca' => ['texto' => 'Nunca he fumado', 'ajuste' => 0],
        'ex_antes' => ['texto' => 'Lo dejé antes de los 40', 'ajuste' => -1],
        'ex_despues' => ['texto' => 'Lo dejé a los 40 o después', 'ajuste' => -3],
        'actual' => ['texto' => 'Fumo actualmente', 'ajuste' => -10],
    ]],
    'actividad' => ['titulo' => '¿Cuánta actividad física haces a la semana?', 'ayuda' => 'Minutos de actividad moderada o intensa.', 'opciones' => [
        'menos_15' => ['texto' => 'Menos de 15 min', 'ajuste' => -1.8],
        '15_149' => ['texto' => 'De 15 a 149 min', 'ajuste' => 0],
        '150_449' => ['texto' => 'De 150 a 449 min', 'ajuste' => 1.6],
        '450_mas' => ['texto' => '450 min o más', 'ajuste' => 2.7],
    ]],
    'alcohol' => ['titulo' => '¿Cuántas bebidas alcohólicas tomas a la semana?', 'ayuda' => 'Cuenta bebidas estándar.', 'opciones' => [
        '0_10' => ['texto' => 'De 0 a 10', 'ajuste' => 0],
        '11_20' => ['texto' => 'De 11 a 20', 'ajuste' => -0.5],
        '21_35' => ['texto' => 'De 21 a 35', 'ajuste' => -1.5],
        'mas_35' => ['texto' => 'Más de 35', 'ajuste' => -4.5],
    ]],
    'alimentacion' => ['titulo' => '¿Cómo es tu alimentación habitual?', 'ayuda' => '', 'opciones' => [
        'procesada' => ['texto' => 'Procesada', 'ajuste' => -2],
        'mixta' => ['texto' => 'Mixta', 'ajuste' => 0],
        'mediterranea' => ['texto' => 'Mediterránea', 'ajuste' => 2.5],
    ]],
    'imc' => ['titulo' => '¿Cuánto mides y cuánto pesas?', 'ayuda' => 'Indica tu altura y peso para calcular el IMC.', 'opciones' => [
        'bajo' => ['texto' => 'IMC menor de 18,5', 'ajuste' => -2],
        'normal' => ['texto' => 'IMC menor de 25', 'ajuste' => 0],
        'sobrepeso' => ['texto' => 'IMC menor de 30', 'ajuste' => -0.5],
        'obesidad1' => ['texto' => 'IMC menor de 35', 'ajuste' => -3],
        'obesidad2' => ['texto' => 'IMC menor de 40', 'ajuste' => -6],
        'obesidad3' => ['texto' => 'IMC de 40 o más', 'ajuste' => -9],
    ]],
];

// Por defecto, en cada pregunta se marca la primera opción (break sale tras la primera vuelta)
$selecciones = [];
foreach ($preguntas as $id => $pregunta) {
    foreach ($pregunta['opciones'] as $clave => $opcion) {
        $selecciones[$id] = $clave;
        break;
    }
}
$sexo = 'hombre';
$altura = '172';
$peso = '70';
$errores = [];
$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($enviado) {
    $sexoRecibido = $_POST['sexo'] ?? '';
    if (is_string($sexoRecibido) && array_key_exists($sexoRecibido, $esperanza)) {
        $sexo = $sexoRecibido;
    } else {
        $errores[] = 'Sexo no válido; se ha usado Hombre.';
    }

    foreach ($preguntas as $id => $pregunta) {
        if ($id === 'imc') {
            continue;
        }
        $respuesta = $_POST[$id] ?? '';
        if (is_string($respuesta) && array_key_exists($respuesta, $pregunta['opciones'])) {
            $selecciones[$id] = $respuesta;
        } else {
            $errores[] = 'Opción no válida en ' . $pregunta['titulo'] . '; se usa la primera opción.';
        }
    }

    $alturaRecibida = $_POST['altura'] ?? '';
    $pesoRecibido = $_POST['peso'] ?? '';
    if (is_string($alturaRecibida) && is_numeric($alturaRecibida) && $alturaRecibida >= 120 && $alturaRecibida <= 220) {
        $altura = $alturaRecibida;
    } else {
        $errores[] = 'Altura no válida; se han usado 172 cm.';
    }
    if (is_string($pesoRecibido) && is_numeric($pesoRecibido) && $pesoRecibido >= 30 && $pesoRecibido <= 250) {
        $peso = $pesoRecibido;
    } else {
        $errores[] = 'Peso no válido; se han usado 70 kg.';
    }

    $imc = (float) $peso / (((float) $altura / 100) ** 2);
    $tramos = [
        ['max' => 18.5, 'clave' => 'bajo'],
        ['max' => 25, 'clave' => 'normal'],
        ['max' => 30, 'clave' => 'sobrepeso'],
        ['max' => 35, 'clave' => 'obesidad1'],
        ['max' => 40, 'clave' => 'obesidad2'],
        ['max' => 999, 'clave' => 'obesidad3'], // 999: cualquier IMC mayor entra aquí
    ];
    foreach ($tramos as $tramo) {
        if ($imc < $tramo['max']) {
            $selecciones['imc'] = $tramo['clave'];
            break;
        }
    }

    $desglose = [];
    foreach ($preguntas as $id => $pregunta) {
        $opcion = $pregunta['opciones'][$selecciones[$id]];
        $desglose[] = ['nombre' => $pregunta['titulo'], 'opcion' => $opcion['texto'], 'ajuste' => $opcion['ajuste']];
    }
    // Sumamos todos los ajustes
    $suma = 0;
    foreach ($desglose as $factor) {
        $suma += $factor['ajuste'];
    }
    $estimacion = $esperanza[$sexo] + $suma;
    $peor = null;
    foreach ($desglose as $factor) {
        if ($factor['ajuste'] < 0 && ($peor === null || $factor['ajuste'] < $peor['ajuste'])) {
            $peor = $factor;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UT03 · P12: Calculadora de esperanza de vida</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<!--
    PLANTILLA · UT03 · P12: Calculadora de esperanza de vida
    Solo contiene la estructura HTML y los estilos. Busca los comentarios TODO
    para saber dónde tienes que añadir el código PHP.
    Un único fichero: formulario, validación, cálculo y resultado.
    TODO (PHP): guarda preguntas, opciones y ajustes en un array multidimensional y genera el formulario a partir de él.
-->
<section class="section">
    <div class="container" style="max-width: 960px;">
    <main>
        <header class="block mb-6">
            <span class="tag is-primary is-light is-uppercase has-text-weight-semibold mb-2">
                <i class="fa fa-info-circle mr-1"></i>Estimación orientativa
            </span>
            <h1 class="title is-2">¿Cuántos años voy a vivir?</h1>
            <p class="subtitle is-6 has-text-grey mt-2">
                Cinco preguntas sobre hábitos con efecto medido en estudios de gran tamaño. El resultado es una media
                para personas con tu perfil, no un pronóstico individual. <strong>Es un ejercicio de programación,
                no un consejo médico.</strong>
            </p>
        </header>

        <?php if ($errores): ?>
        <div class="notification is-danger is-light" role="alert">
            <div class="content">
                <ul>
                    <?php foreach ($errores as $error): ?><li><?php echo h($error); ?></li><?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <form method="post" action="#resultado">
            <fieldset class="box mb-5">
                <legend class="label is-medium mb-2">
                    <span class="tag is-info is-light mr-2">Punto de partida</span>¿Cuál es tu sexo?
                </legend>
                <p class="help mb-3">Se usa solo para el punto de partida: la esperanza de vida al nacer en España (INE, 2024).</p>
                <div class="columns is-multiline">
                    <?php foreach ($esperanza as $clave => $anos): ?>
                    <div class="column is-6">
                        <label class="radio box p-3 is-flex is-align-items-center mb-0" for="sexo-<?php echo h($clave); ?>">
                            <input type="radio" id="sexo-<?php echo h($clave); ?>" name="sexo" value="<?php echo h($clave); ?>" class="mr-2" <?php echo $sexo === $clave ? 'checked' : ''; ?>>
                            <span><strong><?php echo ucfirst($clave); ?></strong> <span class="has-text-grey">(<?php echo fmt($anos); ?> años)</span></span>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <?php $numeroPregunta = 0; ?>
            <?php foreach ($preguntas as $id => $pregunta): ?>
            <?php $numeroPregunta++; ?>
            <?php if ($id !== 'imc'): ?>
            <fieldset class="box mb-5">
                <legend class="label is-medium mb-2">
                    <span class="tag is-info is-light mr-2">Pregunta <?php echo $numeroPregunta; ?> de 5</span><?php echo h($pregunta['titulo']); ?>
                </legend>
                <p class="help mb-3"><?php echo h($pregunta['ayuda']); ?></p>
                <div class="columns is-multiline">
                    <?php foreach ($pregunta['opciones'] as $clave => $opcion): ?>
                    <div class="column is-6">
                        <label class="radio box p-3 is-flex is-align-items-center mb-0" for="<?php echo h($id . '-' . $clave); ?>">
                            <input type="radio" id="<?php echo h($id . '-' . $clave); ?>" name="<?php echo h($id); ?>" value="<?php echo h($clave); ?>" class="mr-2" <?php echo marcado($id, $clave, $selecciones); ?>>
                            <span><?php echo h($opcion['texto']); ?></span>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </fieldset>
            <?php else: ?>
            <fieldset class="box mb-5">
                <legend class="label is-medium mb-2">
                    <span class="tag is-info is-light mr-2">Pregunta <?php echo $numeroPregunta; ?> de 5</span><?php echo h($pregunta['titulo']); ?>
                </legend>
                <p class="help mb-3"><?php echo h($pregunta['ayuda']); ?></p>
                <div class="columns">
                    <div class="column">
                        <div class="field">
                            <label class="label" for="altura">Altura (cm)</label>
                            <div class="control has-icons-left">
                                <input class="input" id="altura" name="altura" type="text" inputmode="numeric" value="<?php echo h($altura); ?>">
                                <span class="icon is-small is-left"><i class="fa fa-arrows-v"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="column">
                        <div class="field">
                            <label class="label" for="peso">Peso (kg)</label>
                            <div class="control has-icons-left">
                                <input class="input" id="peso" name="peso" type="text" inputmode="decimal" value="<?php echo h($peso); ?>">
                                <span class="icon is-small is-left"><i class="fa fa-balance-scale"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </fieldset>
            <?php endif; ?>
            <?php endforeach; ?>

            <button type="submit" class="button is-primary is-medium">
                <i class="fa fa-calculator mr-2"></i>Ver mi resultado
            </button>
        </form>

        <?php if ($enviado): ?>
        <section class="box mt-6" id="resultado">
            <div class="block">
                <span class="tag is-primary is-medium mb-2">Tu estimación</span>
                <div class="is-flex is-align-items-baseline">
                    <strong class="is-size-1 has-text-primary"><?php echo fmt($estimacion); ?></strong>
                    <span class="is-size-4 has-text-grey ml-2">años</span>
                </div>
                <p class="has-text-grey is-size-7 mt-1">Punto de partida (<?php echo h(ucfirst($sexo)); ?>, España) <?php echo fmt($esperanza[$sexo]); ?> <?php echo $suma >= 0 ? '+' : '−'; ?><?php echo fmt(abs($suma)); ?> por tus hábitos<?php if (isset($imc)): ?> · IMC: <?php echo fmt($imc); ?><?php endif; ?></p>
            </div>

            <div class="block">
                <h2 class="title is-4">Qué suma y qué resta cada hábito</h2>
                <?php foreach ($desglose as $factor): ?>
                <?php
                $clase = $factor['ajuste'] > 0 ? 'is-success' : ($factor['ajuste'] < 0 ? 'is-danger' : 'is-light');
                $signo = $factor['ajuste'] > 0 ? '+' : ($factor['ajuste'] < 0 ? '−' : '');
                ?>
                <div class="mb-3">
                    <div class="is-flex is-justify-content-space-between is-align-items-center mb-1">
                        <span class="has-text-weight-semibold"><i class="fa fa-minus mr-2"></i><?php echo h($factor['nombre']); ?>
                            <span class="has-text-grey has-text-weight-normal is-size-7 ml-2"><?php echo h($factor['opcion']); ?></span></span>
                        <span class="tag <?php echo $clase; ?>"><?php echo $signo . fmt(abs($factor['ajuste'])); ?> años</span>
                    </div>
                    <progress class="progress <?php echo $clase === 'is-light' ? 'is-info' : $clase; ?> is-small" value="<?php echo min(100, abs($factor['ajuste']) * 10); ?>" max="100"></progress>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="notification is-info is-light mt-4">
                <i class="fa fa-exclamation-triangle mr-2"></i>
                <?php if ($peor !== null): ?>
                    <strong>Lo que más te resta es <?php echo h($peor['nombre']); ?> (−<?php echo fmt(abs($peor['ajuste'])); ?> años).</strong>
                <?php else: ?>
                    <strong>Ningún factor resta años.</strong>
                <?php endif; ?>
            </div>
        </section>
        <?php endif; ?>

        <section class="box mt-6">
            <h2 class="title is-5">Fuentes</h2>
            <div class="content is-small">
                <ol>
                    <li>Instituto Nacional de Estadística (INE). Esperanza de vida al nacimiento por sexo, España, 2024.</li>
                    <li>Jha P, et al. 21st-century hazards of smoking and benefits of cessation in the United States. N Engl J Med. 2013.</li>
                    <li>Moore SC, et al. Leisure time physical activity of moderate to vigorous intensity and mortality. PLoS Med. 2012.</li>
                    <li>Wood AM, et al. Risk thresholds for alcohol consumption. Lancet. 2018.</li>
                    <li>Prospective Studies Collaboration. Body-mass index and cause-specific mortality in 900,000 adults. Lancet. 2009.</li>
                    <li>Fadnes LT, et al. Estimating impact of food choices on life expectancy. PLoS Med. 2022.</li>
                </ol>
            </div>
        </section>
    </main>
    </div>
</section>
</body>

</html>
