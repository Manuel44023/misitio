<?php
// Recogemos y validamos los coeficientes del formulario.
$valores = ['a' => '1', 'b' => '-5', 'c' => '6'];
$error = false;
$discriminante = null;
$x1 = null;
$x2 = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($valores as $campo => $valorInicial) {
        $valores[$campo] = $_POST[$campo] ?? '';
        if ($valores[$campo] === '' || filter_var($valores[$campo], FILTER_VALIDATE_FLOAT) === false) {
            $error = true;
        }
    }

    if (!$error) {
        $a = (float) $valores['a'];
        $b = (float) $valores['b'];
        $c = (float) $valores['c'];

        if ($a == 0) {
            $error = true;
        } else {
            $discriminante = ($b * $b) - (4 * $a * $c);
            if ($discriminante >= 0) {
                $x1 = (-$b + sqrt($discriminante)) / (2 * $a);
                $x2 = (-$b - sqrt($discriminante)) / (2 * $a);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UT03 · P04: Ecuación de segundo grado</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<!--
    PLANTILLA · UT03 · P04: Ecuación de segundo grado
    Solo contiene la estructura HTML y los estilos. Busca los comentarios TODO
    para saber dónde tienes que añadir el código PHP.
    Página autoprocesada: el formulario se envía a sí misma (action="").
    TODO (PHP, antes del DOCTYPE): recoge y valida los datos cuando la petición sea POST.
-->
<section class="section">
    <div class="container" style="max-width: 550px;">
        <div class="box">
            <h1 class="title has-text-centered">
                <i class="fa fa-superscript"></i> Ecuación de segundo grado
            </h1>
            <p class="subtitle is-6 has-text-centered">a·x² + b·x + c = 0</p>

            <?php if ($error): ?>
                <div class="notification is-danger">Introduce tres números y asegúrate de que a no sea cero.</div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="field">
                    <label class="label" for="a">Coeficiente a:</label>
                    <div class="control has-icons-left">
                        <input class="input" type="number" id="a" name="a" value="<?php echo htmlspecialchars($valores['a'], ENT_QUOTES, 'UTF-8'); ?>" step="any" required>
                        <span class="icon is-small is-left"><i class="fa fa-hashtag"></i></span>
                    </div>
                </div>
                <div class="field">
                    <label class="label" for="b">Coeficiente b:</label>
                    <div class="control has-icons-left">
                        <input class="input" type="number" id="b" name="b" value="<?php echo htmlspecialchars($valores['b'], ENT_QUOTES, 'UTF-8'); ?>" step="any" required>
                        <span class="icon is-small is-left"><i class="fa fa-hashtag"></i></span>
                    </div>
                </div>
                <div class="field">
                    <label class="label" for="c">Coeficiente c:</label>
                    <div class="control has-icons-left">
                        <input class="input" type="number" id="c" name="c" value="<?php echo htmlspecialchars($valores['c'], ENT_QUOTES, 'UTF-8'); ?>" step="any" required>
                        <span class="icon is-small is-left"><i class="fa fa-hashtag"></i></span>
                    </div>
                </div>
                <div class="field is-grouped mt-4">
                    <div class="control is-expanded">
                        <button class="button is-link is-fullwidth" type="submit"><i class="fa fa-check mr-2"></i> Resolver</button>
                    </div>
                    <div class="control">
                        <a href="" class="button is-light">Borrar</a>
                    </div>
                </div>
            </form>

            <?php if ($discriminante !== null && $discriminante < 0): ?>
                <div class="notification is-warning mt-4">
                    <i class="fa fa-exclamation-triangle mr-2"></i> No existen soluciones reales.
                </div>
            <?php elseif ($x1 !== null && $x2 !== null): ?>
                <div class="notification is-success is-light mt-4">
                    <p class="title is-5">Soluciones reales:</p>
                    <p><strong>x₁ =</strong> <?php echo number_format($x1, 2, ',', '.'); ?></p>
                    <p><strong>x₂ =</strong> <?php echo number_format($x2, 2, ',', '.'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
</body>

</html>
