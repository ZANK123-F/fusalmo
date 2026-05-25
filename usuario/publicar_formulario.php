<?php
/**
 * Publicar Formulario - Usuario
 * Sistema de Formularios Dinámicos FUSALMO
 */

require_once '../init.php';
requerirAutenticacion();

$db = obtenerConexionDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formularioId = intval($_POST['id'] ?? 0);
    
    if ($formularioId > 0) {
        // Verificar que el formulario pertenece al usuario actual
        $stmt = $db->prepare("SELECT id FROM formularios WHERE id = ? AND usuario_creador_id = ?");
        $stmt->execute([$formularioId, $_SESSION['usuario_id']]);
        
        if ($stmt->fetch()) {
            $stmt = $db->prepare("UPDATE formularios SET estado = 'activo' WHERE id = ?");
            $stmt->execute([$formularioId]);
            
            registrarAccion('Publicar formulario', 'formularios', $formularioId, 'Formulario publicado');
            
            $_SESSION['mensaje_exito'] = 'Formulario publicado exitosamente';
        }
    }
}

header("Location: gestion_formularios.php");
exit();
?>
