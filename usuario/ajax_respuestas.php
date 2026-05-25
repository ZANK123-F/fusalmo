<?php
/**
 * AJAX para obtener detalles de respuestas - Usuario
 * Sistema de Formularios Dinámicos FUSALMO
 */

require_once '../init.php';
requerirAutenticacion();

header('Content-Type: application/json');

$respuestaId = intval($_GET['id'] ?? 0);

$respuesta = ['exito' => false, 'datos' => []];

if ($respuestaId > 0) {
    try {
        $db = obtenerConexionDB();
        
        $stmt = $db->prepare("SELECT rd.valor_respuesta, p.texto_pregunta 
                              FROM respuestas_detalle rd
                              JOIN preguntas p ON rd.pregunta_id = p.id
                              WHERE rd.respuesta_formulario_id = ?
                              ORDER BY p.orden");
        $stmt->execute([$respuestaId]);
        $detalles = $stmt->fetchAll();
        
        foreach ($detalles as $detalle) {
            $respuesta['datos'][] = [
                'pregunta' => $detalle['texto_pregunta'],
                'respuesta' => $detalle['valor_respuesta']
            ];
        }
        
        $respuesta['exito'] = true;
    } catch (Exception $e) {
        $respuesta['mensaje'] = $e->getMessage();
    }
}

echo json_encode($respuesta);
?>
