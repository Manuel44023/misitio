<?php
// Calcula la letra correspondiente al número del DNI.
function calcularLetraDNI(int $numero): string
{
    $letras = 'TRWAGMYFPDXBNJZSQVHLCKE';
    return $letras[$numero % 23];
}

$numero = '';
$error = false;
$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = $_POST['numero'] ?? '';
    $numeroValidado = filter_var($numero, FILTER_VALIDATE_INT);

    if ($numeroValidado === false || $numeroValidado <= 0) {
        $error = true;
    } else {
        $resultado = str_pad((string) $numeroValidado, 8, '0', STR_PAD_LEFT) . calcularLetraDNI($numeroValidado);
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UT03 · P03: Calculadora de la letra del DNI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<!--
    PLANTILLA · UT03 · P03: Calculadora de la letra del DNI
    Solo contiene la estructura HTML y los estilos. Busca los comentarios TODO
    para saber dónde tienes que añadir el código PHP.
    Página autoprocesada: el formulario se envía a sí misma (action="").
    TODO (PHP, antes del DOCTYPE): recoge y valida los datos cuando la petición sea POST.
    TODO: escribe la función calcularLetraDNI(int $numero): string.
-->
<section class="section">
    <div class="container" style="max-width: 550px;">
        <div class="box">
            <h1 class="title has-text-centered">
                <i class="fa fa-id-card"></i> Calculadora de la letra del DNI
            </h1>

            <?php if ($error): ?>
                <div class="notification is-danger">Introduce un número entero positivo.</div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="field">
                    <label class="label" for="numero">Número de DNI (sin letra):</label>
                    <div class="control has-icons-left">
                        <input class="input" type="number" id="numero" name="numero" placeholder="12345678" value="<?php echo htmlspecialchars((string) $numero, ENT_QUOTES, 'UTF-8'); ?>" required>
                        <span class="icon is-small is-left"><i class="fa fa-hashtag"></i></span>
                    </div>
                </div>
                <div class="field is-grouped mt-4">
                    <div class="control is-expanded">
                        <button class="button is-link is-fullwidth" type="submit"><i class="fa fa-calculator mr-2"></i> Calcular</button>
                    </div>
                    <div class="control">
                        <a href="" class="button is-light">Borrar</a>
                    </div>
                </div>
            </form>

            <?php if ($resultado !== null): ?>
                <div class="notification is-info is-light mt-4 has-text-centered">
                    <p class="is-size-5">DNI completo: <strong><?php echo htmlspecialchars($resultado, ENT_QUOTES, 'UTF-8'); ?></strong></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
</body>

</html>
