<?php


require_once 'init.php';

if (estaLogueado()) {
    registrarAccion('Cierre de sesión', 'usuarios', $_SESSION['usuario_id'], 'Usuario cerró sesión');
}


session_destroy();


header("Location: login.php");
exit();
?>
