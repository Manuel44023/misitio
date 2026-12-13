<?php
/**
 * PLANTILLA · UT04 · P07 · Inicio de sesión
 * Busca los comentarios TODO para saber dónde tienes que escribir el código PHP.
 */
require __DIR__ . '/includes/auth.php';
$usuarios = require __DIR__ . '/datos/usuarios.php';

// TODO 1: si ya hay un usuario identificado, redirige a panel.php
if (usuarioActual() !== null) {
    header('Location: panel.php');
    exit;
}

// TODO 2: aviso que llega en la URL: ?motivo=caducada o ?motivo=salida (lista cerrada de textos)
$avisos = [
    'caducada' => 'Tu sesión ha caducado. Vuelve a iniciar sesión.',
    'salida'   => 'Has cerrado la sesión.',
];
$motivo = $_GET['motivo'] ?? '';
$aviso = '';
if (is_string($motivo) && isset($avisos[$motivo])) {
    $aviso = $avisos[$motivo];
}

// TODO 3: comprueba si el formulario está bloqueado ($_SESSION['bloqueado_hasta'])
$bloqueadoHasta = $_SESSION['bloqueado_hasta'] ?? 0;
$bloqueado = time() < $bloqueadoHasta;

// TODO 4: procesa el POST:
//   - comprobarCsrf()
//   - si no está bloqueado y las credenciales son correctas (password_verify):
//       session_regenerate_id(true), guarda login, nombre, rol e inicio en $_SESSION['usuario'],
//       pon a cero los intentos, guarda $_SESSION['ultimo_acceso'] y redirige a panel.php
//   - si no: suma un intento; al llegar a MAX_INTENTOS, bloquea durante TIEMPO_BLOQUEO.
//     El mensaje de error es el mismo para usuario inexistente y contraseña incorrecta.
$error = '';
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarCsrf();

    $login = trim($_POST['usuario'] ?? '');
    $clave = $_POST['clave'] ?? '';

    if (!$bloqueado) {
        $datos = $usuarios[$login] ?? null;

        if ($datos !== null && password_verify($clave, $datos['hash'])) {
            session_regenerate_id(true);

            $_SESSION['usuario'] = [
                'login'  => $login,
                'nombre' => $datos['nombre'],
                'rol'    => $datos['rol'],
                'inicio' => time(),
            ];
            $_SESSION['intentos'] = 0;
            $_SESSION['ultimo_acceso'] = time();

            flash('success', 'Bienvenido, ' . $datos['nombre'] . '.');
            header('Location: panel.php');
            exit;
        }

        $_SESSION['intentos'] = ($_SESSION['intentos'] ?? 0) + 1;
        if ($_SESSION['intentos'] >= MAX_INTENTOS) {
            $_SESSION['bloqueado_hasta'] = time() + TIEMPO_BLOQUEO;
            $_SESSION['intentos'] = 0;
            $bloqueado = true;
        }

        $error = 'Usuario o contraseña incorrectos.';
    }
}

if ($bloqueado) {
    $faltan = $_SESSION['bloqueado_hasta'] - time();
    $error = "Demasiados intentos fallidos. Espera $faltan segundos para volver a intentarlo.";
}

$titulo = 'Iniciar sesión';
require __DIR__ . '/includes/cabecera.php';
?>
<div class="columns is-centered">
    <div class="column is-5">
        <form method="post" class="box" novalidate>
            <h1 class="title"><i class="fa fa-lock"></i> Iniciar sesión</h1>

            <!-- TODO 5: aviso de la URL y mensaje de error (o del tiempo de bloqueo restante) -->
            <?php if ($aviso !== '') : ?>
            <div class="notification is-info is-light"><?= h($aviso) ?></div>
            <?php endif; ?>
            <?php if ($error !== '') : ?>
            <div class="notification is-danger is-light"><?= h($error) ?></div>
            <?php endif; ?>

            <!-- TODO 6: campo oculto con el token CSRF -->
            <input type="hidden" name="csrf" value="<?= h(tokenCsrf()) ?>">

            <div class="field">
                <label class="label" for="usuario">Usuario</label>
                <div class="control has-icons-left">
                    <!-- TODO 7: conserva el usuario escrito (escapado) -->
                    <input class="input" id="usuario" name="usuario" value="<?= h($login) ?>" autocomplete="username" required>
                    <span class="icon is-left"><i class="fa fa-user"></i></span>
                </div>
            </div>
            <div class="field">
                <label class="label" for="clave">Contraseña</label>
                <div class="control has-icons-left">
                    <input class="input" type="password" id="clave" name="clave" autocomplete="current-password" required>
                    <span class="icon is-left"><i class="fa fa-key"></i></span>
                </div>
            </div>
            <!-- TODO 8: desactiva el botón (disabled) mientras dure el bloqueo -->
            <button class="button is-link is-fullwidth" <?= $bloqueado ? 'disabled' : '' ?>>Entrar</button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/pie.php'; ?>
