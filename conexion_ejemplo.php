// Copiar este archivo como conexion.php
// y completar los datos de acceso a MySQL.

<?php 
$host = '127.0.0.1';
$puerto =3306;
$baseDatos = 'tecnostock';
$usuario = 'root';
$clave = '';

$dsn = "mysql:host=$host;port=$puerto;dbname=$baseDatos;charset=utf8mb4";
try { $pdo = new PDO ($dsn, $usuario, $clave,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, 
PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
PDO::ATTR_EMULATE_PREPARES=>false,]);
}
catch (PDOException $error) {
    http_response_code(500);
    exit('No fue posible conectar con la base de datos.');
}