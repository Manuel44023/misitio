<?php
/**
 * PLANTILLA · UT04 · P07 · Administración: solo el rol admin
 */
require __DIR__ . '/includes/auth.php';
// TODO 1: protege la página: sin sesión → login; sin rol admin → 403
requiereRol('admin');

$usuarios = require __DIR__ . '/datos/usuarios.php';
$titulo = 'Administración';
require __DIR__ . '/includes/cabecera.php';
?>
<h1 class="title"><i class="fa fa-users"></i> Usuarios de la intranet</h1>
<table class="table is-fullwidth is-striped">
    <thead>
    <tr><th>Usuario</th><th>Nombre</th><th>Rol</th></tr>
    </thead>
    <tbody>
    <!-- TODO 2: una fila por usuario (nunca el hash) -->
    <?php foreach ($usuarios as $login => $datos) : ?>
    <tr><td><?= h($login) ?></td><td><?= h($datos['nombre']) ?></td><td><span class="tag is-info is-light"><?= h($datos['rol']) ?></span></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/includes/pie.php'; ?>
