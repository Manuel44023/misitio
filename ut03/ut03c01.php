<?php
// Si no llega por POST, volvemos al formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ut03c01.html");
    exit();
}

// Recogemos el número y lo convertimos a entero
$numero = (int) ($_POST['numero'] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>

<h2>Tabla del <?= $numero ?></h2>

<!-- Bucle for: una línea por cada multiplicación del 1 al 10 -->
<?php for ($i = 1; $i <= 10; $i++): ?>
    <p><?= $numero ?> x <?= $i ?> = <?= $numero * $i ?></p>
<?php endfor; ?>

<a href="ut03c01.html">Volver</a>

</body>
</html>
