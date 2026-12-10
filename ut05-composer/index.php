<?php
require __DIR__ . '/vendor/autoload.php';   // el ÚNICO require que necesitas

use Biblioteca\GeneradorSocios;

$socios = (new GeneradorSocios())->generar(5);
?>
<ul>
<?php foreach ($socios as $s): ?>
    <li><?= htmlspecialchars($s['nombre']) ?> (<?= $s['curso'] ?>)</li>
<?php endforeach; ?>
</ul>
