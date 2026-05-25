<?php


require_once 'init.php';

if (estaLogueado()) {
    if (esAdministrador()) {
        redireccionar('admin/dashboard.php');
    } else {
        redireccionar('usuario/dashboard.php');
    }
} else {
    redireccionar('login.php');
}
?>
