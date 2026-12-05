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
      <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
    crossorigin="anonymous">
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="pagina-acceso">
    <header class="encabezado">
        <div class="encabezado-interior">
            <img src="imagenes/logo-tecnostock-nuevo.png"
     alt="TecnoStock"
     class="logo">
            <p class="lema">Tu inventario, en orden</p>
        </div>
    </header>

    <main class="contenedor acceso">
        <span class="etiqueta-acceso">Gestión de inventario</span>

        <h1>Iniciar sesión</h1>
        <p class="descripcion-acceso">
            Ingresa a tu cuenta para administrar tus productos
            y movimientos de stock.
        </p>

        <?php if ($error !== ''): ?>
            <p class="mensaje-error" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form action="iniciar_sesion.php"
              method="post"
              class="formulario">
            <div class="campo">
                <label for="correo">Correo electrónico</label>
                <input type="email"
                       id="correo"
                       name="correo"
                       maxlength="150"
                       autocomplete="username"
                       placeholder="Ingresa tu correo"
                       required
                       value="<?= htmlspecialchars(
                           $correo,
                           ENT_QUOTES,
                           'UTF-8'
                       ) ?>">
            </div>

            <div class="campo">
                <label for="clave">Contraseña</label>
                <input type="password"
                       id="clave"
                       name="clave"
                       autocomplete="current-password"
                       placeholder="Ingresa tu contraseña"
                       required>
            </div>

            <button type="submit" class="boton-ingresar">
                Ingresar
            </button>
        </form>
    </main>
</body>
</html>

