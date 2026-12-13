<?php
/**
 * PLANTILLA · UT04 · P07 · Panel: cualquier usuario identificado
 */
require __DIR__ . '/includes/auth.php';
// TODO 1: protege la página para cualquier usuario identificado
requiereLogin();
$usuario = usuarioActual();

$titulo = 'Panel';
require __DIR__ . '/includes/cabecera.php';
?>
<!-- TODO 2: muestra los datos del usuario identificado -->
<h1 class="title">Hola, <?= h($usuario['nombre']) ?></h1>
<div class="box">
    <p><strong>Usuario:</strong> <?= h($usuario['login']) ?></p>
    <p><strong>Rol:</strong> <?= h($usuario['rol']) ?></p>
    <p><strong>Sesión iniciada a las:</strong> <?= date('H:i:s', $usuario['inicio']) ?></p>
</div>
<?php require __DIR__ . '/includes/pie.php'; ?>
