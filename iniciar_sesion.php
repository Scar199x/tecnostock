<?php
session_start();

if (isset($_SESSION['id_usuario'])) {
    header('Location: listar_productos.php');
    exit;
}

require_once __DIR__ . '/conexion.php';

$error = '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim(filter_input(INPUT_POST, 'correo') ?? '');
    $clave = filter_input(INPUT_POST, 'clave') ?? '';

    if (
        !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
        $clave === ''
    ) {
        $error = 'Ingresa un correo válido y tu contraseña.';
    } else {
        $sentencia = $pdo->prepare(
            'SELECT id_usuario, nombre, clave
             FROM usuario
             WHERE correo = :correo AND estado = 1'
        );

        $sentencia->execute(['correo' => $correo]);
        $usuario = $sentencia->fetch();

        if (
            $usuario &&
            password_verify($clave, $usuario['clave'])
        ) {
            session_regenerate_id(true);

            $_SESSION['id_usuario'] = (int)$usuario['id_usuario'];
            $_SESSION['nombre_usuario'] = $usuario['nombre'];

            header('Location: listar_productos.php', true, 303);
            exit;
        }

        $error = 'Correo o contraseña incorrectos.';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | TecnoStock</title>
</head>
<body>
    <h1>Iniciar sesión en TecnoStock</h1>

    <?php if ($error !== ''): ?>
        <p role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form action="iniciar_sesion.php" method="post">
        <p>
            <label for="correo">Correo:</label>

            <input type="email"
                   id="correo"
                   name="correo"
                   maxlength="150"
                   autocomplete="username"
                   required
                   value="<?= htmlspecialchars(
                       $correo,
                       ENT_QUOTES,
                       'UTF-8'
                   ) ?>">
        </p>

        <p>
            <label for="clave">Contraseña:</label>

            <input type="password"
                   id="clave"
                   name="clave"
                   autocomplete="current-password"
                   required>
        </p>

        <button type="submit">Ingresar</button>
    </form>
</body>
</html> 