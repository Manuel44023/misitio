<?php
/**
 * PLANTILLA · UT04 · P04: Carrito de la compra con sesiones
 * Busca los comentarios TODO para saber dónde tienes que escribir el código PHP.
 */

// TODO 1: inicia la sesión (cookie_httponly, cookie_samesite Lax y use_strict_mode)
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

$catalogo = require __DIR__ . '/catalogo.php';

const MAX_POR_PRODUCTO = 20;

// TODO 2: escribe las funciones h(), euros() (formato 1.234,56 €), flash() y obtenerFlash()
function h(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

function euros(float $euros): string
{
    $resultado = number_format($euros, 2, ',', '.');
    return $resultado . ' €';
}

function flash(string $tipo, string $texto): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'texto' => $texto];
}

function obtenerFlash(): array
{
    $mensajes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $mensajes;
}

// TODO 3: si $_SESSION['carrito'] no existe, créalo como array vacío (código => unidades)
$_SESSION['carrito'] = $_SESSION['carrito'] ?? [];

// TODO 4: procesa las acciones POST ('anadir', 'quitar', 'vaciar'):
//         - valida el código con la lista blanca (claves de $catalogo)
//         - valida la cantidad con filter_input() (entero de 1 a 10)
//         - máximo 20 unidades por producto
//         - guarda un mensaje flash y redirige a esta misma página (POST/Redirect/GET)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $codigo = $_POST['codigo'] ?? '';

    $codigoValido = is_string($codigo) && array_key_exists($codigo, $catalogo);

    switch ($accion) {
        case 'anadir':
            $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1, 'max_range' => 10],
            ]);

            if (!$codigoValido) {
                flash('danger', 'El producto no existe.');
            } elseif ($cantidad === false || $cantidad === null) {
                flash('danger', 'La cantidad debe ser un número entero entre 1 y 10.');
            } else {
                $nombre = $catalogo[$codigo]['nombre'];
                $actual = $_SESSION['carrito'][$codigo] ?? 0;
                $nueva  = min($actual + $cantidad, MAX_POR_PRODUCTO);
                $_SESSION['carrito'][$codigo] = $nueva;

                $anadidas = $nueva - $actual;
                if ($anadidas === 0) {
                    flash('warning', 'Ya tienes el máximo de ' . MAX_POR_PRODUCTO . " unidades de $nombre.");
                } else {
                    flash('success', "Has añadido $anadidas × $nombre.");
                }
            }
            break;

        case 'quitar':
            if ($codigoValido && isset($_SESSION['carrito'][$codigo])) {
                unset($_SESSION['carrito'][$codigo]);
                flash('info', "Has quitado {$catalogo[$codigo]['nombre']} del carrito.");
            }
            break;

        case 'vaciar':
            $_SESSION['carrito'] = [];
            flash('info', 'Has vaciado el carrito.');
            break;

        default:
            flash('danger', 'Acción no válida.');
    }

    header('Location: ' . $_SERVER['SCRIPT_NAME']);
    exit;
}

// TODO 5: prepara los datos para la vista: líneas del carrito, total y número total de unidades
$totalUnidades = 0;
$total = 0.0;
$lineasCarrito = [];

foreach ($_SESSION['carrito'] as $codigo => $cantidad) {
    if (!isset($catalogo[$codigo])) {
        continue;
    }
    $subtotal = $cantidad * $catalogo[$codigo]['precio'];
    $totalUnidades += $cantidad;
    $total += $subtotal;

    $lineasCarrito[$codigo] = [
        'nombre'   => $catalogo[$codigo]['nombre'],
        'precio'   => $catalogo[$codigo]['precio'],
        'cantidad' => $cantidad,
        'subtotal' => $subtotal,
    ];
}

$mensajes = obtenerFlash();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UT04 · P04: Carrito de la compra</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<nav class="navbar is-dark">
    <div class="navbar-brand">
        <span class="navbar-item has-text-weight-bold"><i class="fa fa-desktop mr-2"></i> TecnoAlbares</span>
    </div>
    <div class="navbar-end">
        <span class="navbar-item">
            <i class="fa fa-shopping-cart mr-2"></i>
            <span class="tag is-warning is-rounded"><?= $totalUnidades ?></span>
        </span>
    </div>
</nav>

<section class="section">
    <div class="container">
        <!-- TODO 6: muestra los mensajes flash -->
        <?php foreach ($mensajes as $mensaje) : ?>
            <div class="notification is-<?= h($mensaje['tipo']) ?> is-light"><?= h($mensaje['texto']) ?></div>
        <?php endforeach; ?>

        <div class="columns">
            <!-- Catálogo -->
            <div class="column is-7">
                <h2 class="title is-4">Catálogo</h2>
                <!-- TODO 7: repite esta caja para cada producto de $catalogo -->
                <?php foreach ($catalogo as $clave => $producto) : ?>
                <div class="box">
                    <form method="post" class="is-flex is-align-items-center is-justify-content-space-between">
                        <div>
                            <p class="has-text-weight-semibold"><?= h($producto['nombre']) ?></p>
                            <p class="has-text-grey"><?= euros($producto['precio']) ?></p>
                        </div>
                        <div class="field has-addons mb-0">
                            <input type="hidden" name="accion" value="anadir">
                            <input type="hidden" name="codigo" value="<?= h($clave) ?>">
                            <div class="control">
                                <input class="input" type="number" name="cantidad" value="1" min="1" max="10" style="width: 5rem;">
                            </div>
                            <div class="control">
                                <button class="button is-link"><i class="fa fa-cart-plus"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Carrito -->
            <div class="column is-5">
                <h2 class="title is-4">Tu carrito</h2>
                <!-- TODO 8: si el carrito está vacío, muestra solo este aviso -->
                <?php if (empty($lineasCarrito)) : ?>
                <div class="notification">Tu carrito está vacío.</div>

                <!-- TODO 9: si no, muestra la tabla con una fila por producto del carrito -->
                <?php else : ?>
                <table class="table is-fullwidth is-striped">
                    <thead>
                    <tr><th>Producto</th><th class="has-text-right">Ud.</th><th class="has-text-right">Subtotal</th><th></th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($lineasCarrito as $codigo => $linea) : ?>
                    <tr>
                        <td><?= h($linea['nombre']) ?><br><small class="has-text-grey"><?= euros($linea['precio']) ?></small></td>
                        <td class="has-text-right"><?= $linea['cantidad'] ?></td>
                        <td class="has-text-right"><?= euros($linea['subtotal']) ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="accion" value="quitar">
                                <input type="hidden" name="codigo" value="<?= h($codigo) ?>">
                                <button class="button is-small is-danger is-light" title="Quitar"><i class="fa fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                    <tr><th>Total</th><th class="has-text-right"><?= $totalUnidades ?></th><th class="has-text-right"><?= euros($total) ?></th><th></th></tr>
                    </tfoot>
                </table>
                <form method="post">
                    <input type="hidden" name="accion" value="vaciar">
                    <button class="button is-light is-fullwidth"><i class="fa fa-times mr-2"></i> Vaciar carrito</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
</body>

</html>
