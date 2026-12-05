<?php
session_start();

if (isset($_SESSION['id_usuario'])) {
    header('Location: listar_productos.php');
} else {
    header('Location: iniciar_sesion.php');
}

exit; 

