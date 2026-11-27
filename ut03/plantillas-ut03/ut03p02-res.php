<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ut03p02.php');
    exit;
}

$tokenSesion = $_POST['token_sesion'] ?? '';
$cadena = $_POST['cadena'] ?? '';
$sexo = $_POST['sexo'] ?? '';
$extras = $_POST['extras'] ?? [];
$password = $_POST['password'] ?? '';
$color = $_POST['color'] ?? '';
$idiomas = $_POST['idiomas'] ?? [];
$comentario = $_POST['comentario'] ?? '';

$nombreFichero = $_FILES['fichero']['name'] ?? '';
$tamanoFichero = $_FILES['fichero']['size'] ?? 0;
$tipoFichero = $_FILES['fichero']['type'] ?? '';

// Juntamos los extras en un texto con un foreach y el operador .=
$textoExtras = '';
foreach ($extras as $extra) {
    $textoExtras .= $extra . ' ';
}
if ($textoExtras === '') {
    $textoExtras = 'Ninguno';
}

// Lo mismo con los idiomas
$textoIdiomas = '';
foreach ($idiomas as $idioma) {
    $textoIdiomas .= $idioma . ' ';
}
if ($textoIdiomas === '') {
    $textoIdiomas = 'Ninguno';
}

// Enmascaramos la contraseña: un • por cada carácter
$passwordEnmascarada = '';
for ($i = 0; $i < mb_strlen($password); $i++) {
    $passwordEnmascarada .= '•';
}
if ($passwordEnmascarada === '') {
    $passwordEnmascarada = 'Sin contraseña';
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UT03 · P02: Datos recibidos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<!--
    PLANTILLA · UT03 · P02: Datos recibidos
    Solo contiene la estructura HTML y los estilos. Busca los comentarios TODO
    para saber dónde tienes que añadir el código PHP.
    Muestra en una tabla todo lo que llega desde ut03p02.php.
-->
<section class="section">
    <div class="container" style="max-width: 800px;">
        <!-- TODO (PHP, antes del DOCTYPE):
             1. Si no se ha llegado por POST, redirige a ut03p02.php.
             2. Recoge cada campo de $_POST (los checkbox y el select múltiple llegan como array: usa ?? []).
             3. Del fichero muestra nombre, tamaño y tipo a partir de $_FILES['fichero'].
             4. La contraseña se muestra enmascarada (•••). -->
        <div class="card">
            <header class="card-header has-background-success">
                <p class="card-header-title has-text-white">
                    <i class="fa fa-database mr-2"></i> Datos recibidos del formulario
                </p>
            </header>
            <div class="card-content">
                <table class="table is-bordered is-striped is-hoverable is-fullwidth">
                    <thead>
                        <tr class="has-background-link-light">
                            <th>Elemento</th>
                            <th>Valor recibido</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Campo oculto (HIDDEN)</strong></td>
                            <td><code><?php echo htmlspecialchars($tokenSesion); ?></code></td>
                        </tr>
                        <tr>
                            <td><strong>Cadena a buscar (TEXT)</strong></td>
                            <td><?php echo htmlspecialchars($cadena); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Sexo (RADIO)</strong></td>
                            <td><?php echo htmlspecialchars($sexo); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Extras (CHECKBOX)</strong></td>
                            <td><?php echo htmlspecialchars($textoExtras); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Fichero (FILE)</strong></td>
                            <td>
                                <?php if ($nombreFichero !== ''): ?>
                                    Archivo: <strong><?php echo htmlspecialchars($nombreFichero); ?></strong>
                                    (<?php echo htmlspecialchars((string) $tamanoFichero); ?> bytes,
                                    tipo: <?php echo htmlspecialchars($tipoFichero); ?>)
                                <?php else: ?>
                                    No se ha seleccionado ningún fichero
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Contraseña (PASSWORD)</strong></td>
                            <td><?php echo htmlspecialchars($passwordEnmascarada); ?> <em>(enmascarada)</em></td>
                        </tr>
                        <tr>
                            <td><strong>Color (SELECT simple)</strong></td>
                            <td><span class="tag is-info"><?php echo htmlspecialchars($color); ?></span></td>
                        </tr>
                        <tr>
                            <td><strong>Idiomas (SELECT múltiple)</strong></td>
                            <td><?php echo htmlspecialchars($textoIdiomas); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Comentario (TEXTAREA)</strong></td>
                            <td><?php echo nl2br(htmlspecialchars($comentario)); ?></td>
                        </tr>
                    </tbody>
                </table>
                <a href="ut03p02.php" class="button is-link is-outlined is-fullwidth">
                    <i class="fa fa-arrow-left mr-2"></i> Volver al formulario
                </a>
            </div>
        </div>
    </div>
</section>
</body>

</html>
