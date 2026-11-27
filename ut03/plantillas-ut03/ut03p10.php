<?php
// Suma todas las notas con un foreach y divide entre el número de alumnos
function calcular_media(array $alumnos): float
{
    $suma = 0;
    foreach ($alumnos as $nota) {
        $suma += $nota;
    }
    return $suma / count($alumnos);
}

// Empezamos con una nota imposible (-1) y nos quedamos con la mayor
function obtener_maximo(array $alumnos): array
{
    $maximo = ['nombre' => '', 'nota' => -1];
    foreach ($alumnos as $nombre => $nota) {
        if ($nota > $maximo['nota']) {
            $maximo = ['nombre' => $nombre, 'nota' => $nota];
        }
    }
    return $maximo;
}

// Empezamos con una nota imposible (11) y nos quedamos con la menor
function obtener_minimo(array $alumnos): array
{
    $minimo = ['nombre' => '', 'nota' => 11];
    foreach ($alumnos as $nombre => $nota) {
        if ($nota < $minimo['nota']) {
            $minimo = ['nombre' => $nombre, 'nota' => $nota];
        }
    }
    return $minimo;
}

$nombres = ['Ana', 'Pedro', 'María', 'Carlos'];
$notas = ['8.5', '4', '9', '6.5'];
$alumnos = [];
$error = false;
$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($enviado) {
    $recibidosNombres = $_POST['nombres'] ?? [];
    $recibidasNotas = $_POST['notas'] ?? [];
    if (is_array($recibidosNombres) && is_array($recibidasNotas)
        && count($recibidosNombres) === 4 && count($recibidasNotas) === 4) {
        $nombres = $recibidosNombres;
        $notas = $recibidasNotas;
        for ($i = 0; $i < 4; $i++) {
            $nombre = is_string($nombres[$i] ?? null) ? trim($nombres[$i]) : '';
            $nota = $notas[$i] ?? '';
            if ($nombre === '' || !is_numeric($nota) || $nota < 0 || $nota > 10) {
                $error = true;
            } else {
                $alumnos[$nombre] = (float) $nota;
            }
        }
    } else {
        $error = true;
    }
    if (count($alumnos) !== 4) {
        $error = true;
    }
    if ($error) {
        $alumnos = [];
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UT03 · P10: Gestión de calificaciones</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<!--
    PLANTILLA · UT03 · P10: Gestión de calificaciones
    Solo contiene la estructura HTML y los estilos. Busca los comentarios TODO
    para saber dónde tienes que añadir el código PHP.
    Página autoprocesada: el formulario se envía a sí misma (action="").
    TODO (PHP, antes del DOCTYPE): recoge y valida los datos cuando la petición sea POST.
-->
<section class="section">
    <div class="container" style="max-width: 650px;">
        <div class="box">
            <h1 class="title has-text-centered">
                <i class="fa fa-graduation-cap"></i> Gestión de calificaciones
            </h1>

            <?php if ($error): ?>
                <div class="notification is-danger">Revisa que haya 4 alumnos, nombres y notas entre 0 y 10.</div>
            <?php endif; ?>

            <form action="" method="POST">
                <!-- Puedes dejar las 4 filas así o generarlas con un bucle for -->
                <div class="columns is-mobile mb-0">
                    <div class="column">
                        <div class="control has-icons-left">
                            <input class="input" type="text" name="nombres[]" placeholder="Nombre alumno 1" value="<?php echo htmlspecialchars((string) ($nombres[0] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                            <span class="icon is-small is-left"><i class="fa fa-user"></i></span>
                        </div>
                    </div>
                    <div class="column is-4">
                        <div class="control has-icons-left">
                            <input class="input" type="number" step="0.1" min="0" max="10" name="notas[]" value="<?php echo htmlspecialchars((string) ($notas[0] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="Nota" required>
                            <span class="icon is-small is-left"><i class="fa fa-star"></i></span>
                        </div>
                    </div>
                </div>
                <div class="columns is-mobile mb-0">
                    <div class="column">
                        <div class="control has-icons-left">
                            <input class="input" type="text" name="nombres[]" placeholder="Nombre alumno 2" value="<?php echo htmlspecialchars((string) ($nombres[1] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                            <span class="icon is-small is-left"><i class="fa fa-user"></i></span>
                        </div>
                    </div>
                    <div class="column is-4">
                        <div class="control has-icons-left">
                            <input class="input" type="number" step="0.1" min="0" max="10" name="notas[]" value="<?php echo htmlspecialchars((string) ($notas[1] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="Nota" required>
                            <span class="icon is-small is-left"><i class="fa fa-star"></i></span>
                        </div>
                    </div>
                </div>
                <div class="columns is-mobile mb-0">
                    <div class="column">
                        <div class="control has-icons-left">
                            <input class="input" type="text" name="nombres[]" placeholder="Nombre alumno 3" value="<?php echo htmlspecialchars((string) ($nombres[2] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                            <span class="icon is-small is-left"><i class="fa fa-user"></i></span>
                        </div>
                    </div>
                    <div class="column is-4">
                        <div class="control has-icons-left">
                            <input class="input" type="number" step="0.1" min="0" max="10" name="notas[]" value="<?php echo htmlspecialchars((string) ($notas[2] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="Nota" required>
                            <span class="icon is-small is-left"><i class="fa fa-star"></i></span>
                        </div>
                    </div>
                </div>
                <div class="columns is-mobile mb-0">
                    <div class="column">
                        <div class="control has-icons-left">
                            <input class="input" type="text" name="nombres[]" placeholder="Nombre alumno 4" value="<?php echo htmlspecialchars((string) ($nombres[3] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
                            <span class="icon is-small is-left"><i class="fa fa-user"></i></span>
                        </div>
                    </div>
                    <div class="column is-4">
                        <div class="control has-icons-left">
                            <input class="input" type="number" step="0.1" min="0" max="10" name="notas[]" value="<?php echo htmlspecialchars((string) ($notas[3] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="Nota" required>
                            <span class="icon is-small is-left"><i class="fa fa-star"></i></span>
                        </div>
                    </div>
                </div>
                <div class="field mt-4">
                    <button class="button is-link is-fullwidth" type="submit"><i class="fa fa-cogs mr-2"></i> Procesar calificaciones</button>
                </div>
            </form>

            <?php if ($enviado && !$error): ?>
            <?php
            $media = calcular_media($alumnos);
            $maximo = obtener_maximo($alumnos);
            $minimo = obtener_minimo($alumnos);
            ?>
            <hr>
            <h2 class="title is-5">Resumen de calificaciones</h2>
            <div class="columns has-text-centered">
                <div class="column">
                    <div class="notification is-info is-light py-2">
                        <p class="heading">Nota media</p>
                        <p class="title is-4"><?php echo number_format($media, 2, ',', '.'); ?></p>
                    </div>
                </div>
                <div class="column">
                    <div class="notification is-success is-light py-2">
                        <p class="heading">Nota más alta</p>
                        <p class="subtitle is-6 mb-1"><strong><?php echo htmlspecialchars($maximo['nombre'], ENT_QUOTES, 'UTF-8'); ?></strong></p>
                        <p class="title is-5"><?php echo number_format($maximo['nota'], 1, ',', '.'); ?></p>
                    </div>
                </div>
                <div class="column">
                    <div class="notification is-danger is-light py-2">
                        <p class="heading">Nota más baja</p>
                        <p class="subtitle is-6 mb-1"><strong><?php echo htmlspecialchars($minimo['nombre'], ENT_QUOTES, 'UTF-8'); ?></strong></p>
                        <p class="title is-5"><?php echo number_format($minimo['nota'], 1, ',', '.'); ?></p>
                    </div>
                </div>
            </div>

            <table class="table is-bordered is-fullwidth">
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th class="has-text-centered">Nota</th>
                        <th class="has-text-centered">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alumnos as $nombre => $nota): ?>
                        <?php $aprobado = $nota >= 5; ?>
                        <tr class="<?php echo $aprobado ? 'has-background-success-light' : 'has-background-danger-light'; ?>">
                            <td><strong><?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                            <td class="has-text-centered"><?php echo number_format($nota, 1, ',', '.'); ?></td>
                            <td class="has-text-centered"><span class="tag <?php echo $aprobado ? 'is-success' : 'is-danger'; ?>"><?php echo $aprobado ? 'Aprobado' : 'Suspenso'; ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
</section>
</body>

</html>
