<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ut03p08.php');
    exit;
}

$apuesta = $_POST['partido'] ?? [];
$filas = [];
$aciertos = 0;
$opciones = ['1', 'X', '2'];
for ($i = 1; $i <= 10; $i++) {
    $tuResultado = $apuesta[$i] ?? '';
    if (!is_string($tuResultado) || !in_array($tuResultado, $opciones, true)) {
        $tuResultado = '';
    }
    // Simulamos el resultado real con rand(): posición 0, 1 o 2 del array
    $salio = $opciones[rand(0, 2)];
    $acertado = $tuResultado !== '' && $tuResultado === $salio;
    if ($acertado) {
        $aciertos++;
    }
    $filas[] = ['partido' => $i, 'tu' => $tuResultado, 'salio' => $salio, 'acertado' => $acertado];
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UT03 · P08: Resultados de la quiniela</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<!--
    PLANTILLA · UT03 · P08: Resultados de la quiniela
    Solo contiene la estructura HTML y los estilos. Busca los comentarios TODO
    para saber dónde tienes que añadir el código PHP.
    Escrutinio de la quiniela enviada desde ut03p08.php.
-->
<section class="section">
    <div class="container" style="max-width: 700px;">
        <div class="card">
            <header class="card-header has-background-dark">
                <p class="card-header-title has-text-white">
                    <i class="fa fa-trophy mr-2"></i> La quiniela · Resultados
                </p>
            </header>
            <div class="card-content">
                <table class="table is-bordered is-striped is-hoverable is-fullwidth has-text-centered">
                    <thead>
                        <tr class="has-background-grey-dark">
                            <th class="has-text-white">PARTIDO</th>
                            <th class="has-text-white">TU RESULTADO</th>
                            <th class="has-text-white">HA SALIDO</th>
                            <th class="has-text-white">¿HAS ACERTADO?</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($filas as $fila): ?>
                            <tr>
                                <td><strong>Partido <?php echo $fila['partido']; ?></strong></td>
                                <td><?php if ($fila['tu'] === ''): ?><span class="tag is-warning">SIN MARCAR</span><?php else: ?><span class="tag is-info"><?php echo htmlspecialchars($fila['tu'], ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?></td>
                                <td><span class="tag is-dark"><?php echo htmlspecialchars($fila['salio'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                                <td><?php if ($fila['acertado']): ?><span class="tag is-success"><i class="fa fa-check mr-1"></i> SÍ</span><?php else: ?><span class="tag is-danger"><i class="fa fa-times mr-1"></i> NO</span><?php endif; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="notification is-primary has-text-centered mt-4">
                    <p class="is-size-4"><strong><i class="fa fa-star mr-2"></i> HAS TENIDO <?php echo $aciertos; ?> ACIERTOS</strong></p>
                </div>

                <a href="ut03p08.php" class="button is-danger is-outlined is-fullwidth">
                    <i class="fa fa-refresh mr-2"></i> Volver a jugar
                </a>
            </div>
        </div>
    </div>
</section>
</body>

</html>
