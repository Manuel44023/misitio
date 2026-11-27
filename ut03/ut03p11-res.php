<?php
require_once __DIR__ . '/datos.php';

$categoria = $_GET['categoria'] ?? '';
if (!is_string($categoria) || ($categoria !== '' && !in_array($categoria, $categorias, true))) {
    $categoria = '';
}
$minimo = $_GET['precio_min'] ?? '';
$maximo = $_GET['precio_max'] ?? '';
$minimo = is_string($minimo) && is_numeric($minimo) ? (float) $minimo : null;
$maximo = is_string($maximo) && is_numeric($maximo) ? (float) $maximo : null;
$soloStock = ($_GET['solo_stock'] ?? '') === '1';

$encontrados = array_filter($productos, function ($producto) use ($categoria, $minimo, $maximo, $soloStock) {
    return ($categoria === '' || $producto['categoria'] === $categoria)
        && ($minimo === null || $producto['precio'] >= $minimo)
        && ($maximo === null || $producto['precio'] <= $maximo)
        && (!$soloStock || $producto['stock'] > 0);
});
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UT03 · P11: Resultados de la búsqueda</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<!--
    PLANTILLA · UT03 · P11: Resultados de la búsqueda
    Solo contiene la estructura HTML y los estilos. Busca los comentarios TODO
    para saber dónde tienes que añadir el código PHP.
    Muestra los productos que cumplen los filtros recibidos por GET.
-->
<section class="section">
    <div class="container" style="max-width: 900px;">
        <div class="level">
            <div class="level-left">
                <h1 class="title"><i class="fa fa-cubes"></i> Resultados de productos</h1>
            </div>
            <div class="level-right">
                <a href="ut03p11.php" class="button is-light"><i class="fa fa-arrow-left mr-2"></i> Nueva búsqueda</a>
            </div>
        </div>

        <div class="notification is-info is-light">
            <p><strong>Filtros aplicados:</strong></p>
            <ul>
                <li>Categoría: <strong><?php echo htmlspecialchars($categoria !== '' ? $categoria : 'Todas', ENT_QUOTES, 'UTF-8'); ?></strong></li>
                <li>Rango de precio: <strong><?php echo $minimo === null ? 'Sin mínimo' : number_format($minimo, 2, ',', '.') . ' €'; ?> - <?php echo $maximo === null ? 'Sin máximo' : number_format($maximo, 2, ',', '.') . ' €'; ?></strong></li>
                <li>Disponibilidad: <strong><?php echo $soloStock ? 'Solo en stock' : 'Todos los productos'; ?></strong></li>
            </ul>
        </div>

        <?php if ($encontrados): ?>
        <div class="box">
            <table class="table is-striped is-hoverable is-fullwidth">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th class="has-text-right">Precio</th>
                        <th class="has-text-centered">Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($encontrados as $producto): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                            <td><span class="tag is-link is-light"><?php echo htmlspecialchars($producto['categoria'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                            <td class="has-text-right"><?php echo number_format($producto['precio'], 2, ',', '.'); ?> €</td>
                            <td class="has-text-centered">
                                <?php if ($producto['stock'] > 0): ?>
                                    <span class="tag is-success"><?php echo (int) $producto['stock']; ?> uds.</span>
                                <?php else: ?>
                                    <span class="tag is-danger">Sin stock</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>

        <div class="notification is-warning is-light">
            <i class="fa fa-info-circle mr-2"></i> No hay productos que cumplan los filtros.
        </div>
        <?php endif; ?>
    </div>
</section>
</body>

</html>
