<?php
/**
 * AJAX Mis Respuestas - Manejo de solicitudes para el usuario
 * Sistema de Formularios Dinámicos FUSALMO
 */

header('Content-Type: application/json');

require_once '../init.php';

// Verificar autenticación para AJAX
if (!estaLogueado()) {
    echo json_encode(['exito' => false, 'mensaje' => 'No autenticado']);
    exit;
}

$db = obtenerConexionDB();
$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

switch ($accion) {
    case 'detalle':
        $respuestaId = (int)($_GET['id'] ?? 0);
        
        // Verificar que la respuesta pertenece al usuario actual
        $stmt = $db->prepare("SELECT rf.*, f.nombre as formulario_nombre 
                              FROM respuestas_formulario rf 
                              JOIN formularios f ON rf.formulario_id = f.id 
                              WHERE rf.id = ? AND rf.usuario_id = ?");
        $stmt->execute([$respuestaId, $_SESSION['usuario_id']]);
        $respuesta = $stmt->fetch();
        
        if (!$respuesta) {
            echo json_encode(['exito' => false, 'mensaje' => 'Respuesta no encontrada']);
            exit;
        }
        
        // Obtener detalles de las respuestas
        $stmt = $db->prepare("SELECT rd.valor_respuesta, p.texto as pregunta, p.tipo_campo as tipo
                              FROM respuestas_detalle rd
                              JOIN preguntas p ON rd.pregunta_id = p.id
                              WHERE rd.respuesta_formulario_id = ?
                              ORDER BY p.orden");
        $stmt->execute([$respuestaId]);
        $detalles = $stmt->fetchAll();
        
        $respuestasFormateadas = [];
        foreach ($detalles as $det) {
            $respuestasFormateadas[] = [
                'pregunta' => $det['pregunta'],
                'valor' => $det['valor_respuesta'],
                'tipo' => $det['tipo']
            ];
        }
        
        echo json_encode([
            'exito' => true,
            'formulario' => $respuesta['formulario_nombre'],
            'fecha' => date('d/m/Y H:i', strtotime($respuesta['fecha_registro'])),
            'respuestas' => $respuestasFormateadas
        ]);
        break;
        
    default:
        echo json_encode(['exito' => false, 'mensaje' => 'Acción no válida']);
}
