<?php


require_once '../init.php';
requerirAdministrador();

$db = obtenerConexionDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formularioId = intval($_POST['id'] ?? 0);
    
    if ($formularioId > 0) {
        $stmt = $db->prepare("UPDATE formularios SET estado = 'activo' WHERE id = ?");
        $stmt->execute([$formularioId]);
        
        registrarAccion('Publicar formulario', 'formularios', $formularioId, 'Formulario publicado');
        
        $_SESSION['mensaje_exito'] = 'Formulario publicado exitosamente';
    }
}

header("Location: formularios.php");
exit();
?>
