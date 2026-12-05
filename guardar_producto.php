<?php
require_once __DIR__ . '/autenticacion.php';
require_once __DIR__ . '/conexion.php';


if ($_SERVER['REQUEST_METHOD']!== 'POST'){
    http_response_code(405);
    exit('Usar el formulario de nuevo producto');
}

$codigo = strtoupper(trim(filter_input(INPUT_POST, 'codigo')??''));
$nombre = trim(filter_input(INPUT_POST, 'nombre')??'');
$descripcion = trim(filter_input(INPUT_POST, 'descripcion')??'');

$precio = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
$stockActual = filter_input(INPUT_POST, 'stock_actual',FILTER_VALIDATE_INT);
$stockMinimo = filter_input(INPUT_POST, 'stock_minimo',FILTER_VALIDATE_INT);
$idCategoria = filter_input(INPUT_POST, 'id_categoria',FILTER_VALIDATE_INT);

$errores = [];

if (!preg_match('/^[A-Z0-9-]{1,30}$/', $codigo)) {
    $errores[] = 'El código debe tener entre 1 y 30 caracteres: letras, números o guiones.';
}

if (mb_strlen($nombre) < 3 || mb_strlen($nombre) > 100) {
    $errores[] = 'El nombre debe tener entre 3 y 100 caracteres.';
}

if (
    $precio === false
    || $precio === null
    || $precio < 0
    || $precio > 99999999.99
) {
    $errores[] = 'El precio debe ser un número entre 0 y 99999999.99.';
}

foreach ([
    'Stock actual' => $stockActual,
    'Stock mínimo' => $stockMinimo,
] as $campo => $valor) {
    if (!is_int($valor) || $valor < 0 || $valor > 2147483647) {
        $errores[] = "$campo debe ser un entero válido desde cero.";
    }
}

if (!is_int($idCategoria) || $idCategoria < 1) {
    $errores[] = 'Selecciona una categoría válida.';
}

if ($errores) {
    http_response_code(422);

    echo '<meta charset="UTF-8">';
    echo '<h1>Revisa los datos</h1><ul>';

    foreach ($errores as $error) {
        echo '<li>'
            . htmlspecialchars($error, ENT_QUOTES, 'UTF-8')
            . '</li>';
    }

    echo '</ul>';
    echo '<a href="nuevo_producto.php">Volver al formulario</a>';
    exit;
}

try {
    // Comprueba que la categoría exista y esté activa.
    $consulta = $pdo->prepare(
        'SELECT id_categoria
         FROM categoria
         WHERE id_categoria = :id_categoria AND estado = 1'
    );

    $consulta->execute([
        'id_categoria' => $idCategoria,
    ]);

    if (!$consulta->fetch()) {
        http_response_code(422);
        exit('La categoría no existe o está desactivada.');
    }

    $sql = 'INSERT INTO producto
            (codigo, nombre, descripcion, precio,
             stock_actual, stock_minimo, id_categoria, estado)
            VALUES
            (:codigo, :nombre, :descripcion, :precio,
             :stock_actual, :stock_minimo, :id_categoria, 1)';

    $sentencia = $pdo->prepare($sql);

    $sentencia->execute([
        'codigo' => $codigo,
        'nombre' => $nombre,
        'descripcion' => $descripcion !== '' ? $descripcion : null,
        'precio' => $precio,
        'stock_actual' => $stockActual,
        'stock_minimo' => $stockMinimo,
        'id_categoria' => $idCategoria,
    ]);
} catch (PDOException $error) {
    $codigoMySQL = (int) ($error->errorInfo[1] ?? 0);

    if ($codigoMySQL === 1062) {
        http_response_code(409);
        exit('Ya existe un producto con ese código.');
    }

    if ($codigoMySQL === 1452) {
        http_response_code(422);
        exit('La categoría seleccionada no existe.');
    }

    http_response_code(500);
    exit('No se pudo guardar el producto.');
}

header('Location: listar_productos.php?creado=1', true, 303);
exit;

