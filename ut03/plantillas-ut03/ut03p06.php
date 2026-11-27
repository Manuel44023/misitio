<?php
// Comprobamos los dos números que llegan del formulario.
$total = $_POST['num_casillas'] ?? '12';
$porFila = $_POST['casillas_por_fila'] ?? '5';
$error = false;
$mostrarTabla = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($mostrarTabla) {
    $totalValidado = filter_var($total, FILTER_VALIDATE_INT);
    $filaValidada = filter_var($porFila, FILTER_VALIDATE_INT);
    if ($totalValidado === false || $filaValidada === false || $totalValidado < 1 || $filaValidada < 1) {
        $error = true;
    } else {
        $total = $totalValidado;
        $porFila = $filaValidada;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UT03 · P06: Tabla numerada dinámica</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<!--
    PLANTILLA · UT03 · P06: Tabla numerada dinámica
    Solo contiene la estructura HTML y los estilos. Busca los comentarios TODO
    para saber dónde tienes que añadir el código PHP.
    Página autoprocesada: el formulario se envía a sí misma (action="").
    TODO (PHP, antes del DOCTYPE): recoge y valida los datos cuando la petición sea POST.
-->
<section class="section">
    <div class="container" style="max-width: 650px;">
        <div class="box">
            <h1 class="title has-text-centered">
                <i class="fa fa-table"></i> Tabla numerada dinámica
            </h1>

            <?php if ($error): ?>
                <div class="notification is-danger">Los dos valores deben ser números enteros mayores que cero.</div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="columns">
                    <div class="column">
                <div class="field">
                    <label class="label" for="num_casillas">Número de casillas:</label>
                    <div class="control has-icons-left">
                        <input class="input" type="number" id="num_casillas" name="num_casillas" value="<?php echo htmlspecialchars((string) $total, ENT_QUOTES, 'UTF-8'); ?>" min="1" required>
                        <span class="icon is-small is-left"><i class="fa fa-th"></i></span>
                    </div>
                </div>
                    </div>
                    <div class="column">
                <div class="field">
                    <label class="label" for="casillas_por_fila">Casillas por fila:</label>
                    <div class="control has-icons-left">
                        <input class="input" type="number" id="casillas_por_fila" name="casillas_por_fila" value="<?php echo htmlspecialchars((string) $porFila, ENT_QUOTES, 'UTF-8'); ?>" min="1" required>
                        <span class="icon is-small is-left"><i class="fa fa-arrows-h"></i></span>
                    </div>
                </div>
                    </div>
                </div>
                <div class="field">
                    <button class="button is-info is-fullwidth" type="submit"><i class="fa fa-pencil mr-2"></i> Dibujar</button>
                </div>
            </form>

            <hr>
            <h2 class="subtitle is-5 has-text-centered">Tabla numerada</h2>
            <?php if ($mostrarTabla && !$error): ?>
                <div class="table-container">
                    <table class="table is-bordered is-striped is-fullwidth has-text-centered">
                        <tbody>
                            <?php
                            for ($i = 1; $i <= $total; $i++) {
                                if (($i - 1) % $porFila === 0) {
                                    echo '<tr>';
                                }
                                echo '<td><strong>' . $i . '</strong></td>';
                                if ($i % $porFila === 0 || $i === $total) {
                                    if ($i === $total) {
                                        $huecos = ($porFila - ($i % $porFila)) % $porFila;
                                        for ($j = 0; $j < $huecos; $j++) {
                                            echo '<td class="has-background-light"></td>';
                                        }
                                    }
                                    echo '</tr>';
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
</body>

</html>
