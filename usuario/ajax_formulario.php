<?php
/**
 * AJAX para operaciones de formulario
 * Sistema de Formularios Dinámicos FUSALMO
 */

require_once '../init.php';
requerirAutenticacion();

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$accion = $input['accion'] ?? '';
$formularioId = intval($input['formulario_id'] ?? 0);

$db = obtenerConexionDB();

$respuesta = ['exito' => false, 'mensaje' => '', 'datos' => null];

try {
    switch ($accion) {
        case 'actualizar_formulario':
            $campos = [];
            $valores = [];
            
            if (isset($input['nombre'])) {
                $campos[] = 'nombre = ?';
                $valores[] = $input['nombre'];
            }
            if (isset($input['descripcion'])) {
                $campos[] = 'descripcion = ?';
                $valores[] = $input['descripcion'];
            }
            if (isset($input['estado'])) {
                $campos[] = 'estado = ?';
                $valores[] = $input['estado'];
            }
            if (isset($input['color'])) {
                $campos[] = 'color = ?';
                $valores[] = $input['color'];
            }
            
            if (!empty($campos)) {
                $valores[] = $formularioId;
                $sql = "UPDATE formularios SET " . implode(', ', $campos) . " WHERE id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute($valores);
                $respuesta['exito'] = true;
                $respuesta['mensaje'] = 'Formulario actualizado';
            }
            break;

        case 'agregar_seccion':
            $nombre = $input['nombre'] ?? 'Nueva Sección';
            
            // Obtener el siguiente orden
            $stmt = $db->prepare("SELECT MAX(orden) as max_orden FROM secciones WHERE formulario_id = ?");
            $stmt->execute([$formularioId]);
            $maxOrden = $stmt->fetch()['max_orden'] ?? 0;
            
            $stmt = $db->prepare("INSERT INTO secciones (formulario_id, nombre, orden) VALUES (?, ?, ?)");
            $stmt->execute([$formularioId, $nombre, $maxOrden + 1]);
            
            $respuesta['exito'] = true;
            $respuesta['datos'] = ['id' => $db->lastInsertId()];
            break;

        case 'actualizar_seccion':
            $seccionId = intval($input['seccion_id'] ?? 0);
            $campo = $input['campo'] ?? '';
            $valor = $input['valor'] ?? '';
            
            $camposPermitidos = ['nombre', 'descripcion', 'orden', 'es_condicional', 'pregunta_referencia_id', 'respuesta_condicion', 'estado'];
            
            if ($seccionId > 0 && in_array($campo, $camposPermitidos)) {
                $stmt = $db->prepare("UPDATE secciones SET $campo = ? WHERE id = ?");
                $stmt->execute([$valor, $seccionId]);
                $respuesta['exito'] = true;
            }
            break;

        case 'eliminar_seccion':
            $seccionId = intval($input['seccion_id'] ?? 0);
            
            if ($seccionId > 0) {
                $stmt = $db->prepare("DELETE FROM secciones WHERE id = ?");
                $stmt->execute([$seccionId]);
                $respuesta['exito'] = true;
            }
            break;

        case 'agregar_pregunta':
            $seccionId = intval($input['seccion_id'] ?? 0);
            $tipoCampo = $input['tipo_campo'] ?? 'texto_corto';
            
            // Obtener el siguiente orden
            $stmt = $db->prepare("SELECT MAX(orden) as max_orden FROM preguntas WHERE seccion_id = ?");
            $stmt->execute([$seccionId]);
            $maxOrden = $stmt->fetch()['max_orden'] ?? 0;
            
            // Opciones por defecto para campos con opciones
            $opciones = null;
            if (in_array($tipoCampo, ['seleccion', 'casilla_verificacion', 'opcion_multiple'])) {
                $opciones = json_encode(['Opción 1', 'Opción 2', 'Opción 3']);
            }
            
            $stmt = $db->prepare("INSERT INTO preguntas (seccion_id, texto_pregunta, tipo_campo, opciones_respuesta, orden) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$seccionId, 'Nueva pregunta', $tipoCampo, $opciones, $maxOrden + 1]);
            
            $respuesta['exito'] = true;
            $respuesta['datos'] = ['id' => $db->lastInsertId()];
            break;

        case 'actualizar_pregunta':
            $preguntaId = intval($input['pregunta_id'] ?? 0);
            $campo = $input['campo'] ?? '';
            $valor = $input['valor'] ?? '';
            
            $camposPermitidos = ['texto_pregunta', 'descripcion_ayuda', 'tipo_campo', 'es_obligatoria', 'es_condicional', 'pregunta_referencia_id', 'respuesta_condicion', 'accion_condicion', 'estado'];
            
            if ($preguntaId > 0 && in_array($campo, $camposPermitidos)) {
                $stmt = $db->prepare("UPDATE preguntas SET $campo = ? WHERE id = ?");
                $stmt->execute([$valor, $preguntaId]);
                $respuesta['exito'] = true;
            }
            break;

        case 'eliminar_pregunta':
            $preguntaId = intval($input['pregunta_id'] ?? 0);
            
            if ($preguntaId > 0) {
                $stmt = $db->prepare("DELETE FROM preguntas WHERE id = ?");
                $stmt->execute([$preguntaId]);
                $respuesta['exito'] = true;
            }
            break;

        case 'agregar_opcion':
            $preguntaId = intval($input['pregunta_id'] ?? 0);
            
            $stmt = $db->prepare("SELECT opciones_respuesta FROM preguntas WHERE id = ?");
            $stmt->execute([$preguntaId]);
            $pregunta = $stmt->fetch();
            
            $opciones = json_decode($pregunta['opciones_respuesta'], true) ?? [];
            $opciones[] = 'Nueva opción';
            
            $stmt = $db->prepare("UPDATE preguntas SET opciones_respuesta = ? WHERE id = ?");
            $stmt->execute([json_encode($opciones), $preguntaId]);
            
            $respuesta['exito'] = true;
            break;

        case 'actualizar_opcion':
            $preguntaId = intval($input['pregunta_id'] ?? 0);
            $index = intval($input['index'] ?? 0);
            $valor = $input['valor'] ?? '';
            
            $stmt = $db->prepare("SELECT opciones_respuesta FROM preguntas WHERE id = ?");
            $stmt->execute([$preguntaId]);
            $pregunta = $stmt->fetch();
            
            $opciones = json_decode($pregunta['opciones_respuesta'], true) ?? [];
            if (isset($opciones[$index])) {
                $opciones[$index] = $valor;
                
                $stmt = $db->prepare("UPDATE preguntas SET opciones_respuesta = ? WHERE id = ?");
                $stmt->execute([json_encode($opciones), $preguntaId]);
            }
            
            $respuesta['exito'] = true;
            break;

        case 'eliminar_opcion':
            $preguntaId = intval($input['pregunta_id'] ?? 0);
            $index = intval($input['index'] ?? 0);
            
            $stmt = $db->prepare("SELECT opciones_respuesta FROM preguntas WHERE id = ?");
            $stmt->execute([$preguntaId]);
            $pregunta = $stmt->fetch();
            
            $opciones = json_decode($pregunta['opciones_respuesta'], true) ?? [];
            if (isset($opciones[$index])) {
                array_splice($opciones, $index, 1);
                
                $stmt = $db->prepare("UPDATE preguntas SET opciones_respuesta = ? WHERE id = ?");
                $stmt->execute([json_encode($opciones), $preguntaId]);
            }
            
            $respuesta['exito'] = true;
            break;

        case 'actualizar_programas':
            $programas = $input['programas'] ?? [];
            
            // Eliminar programas actuales
            $stmt = $db->prepare("DELETE FROM formularios_programas WHERE formulario_id = ?");
            $stmt->execute([$formularioId]);
            
            // Insertar nuevos
            if (!empty($programas)) {
                $stmt = $db->prepare("INSERT INTO formularios_programas (formulario_id, programa_id) VALUES (?, ?)");
                foreach ($programas as $progId) {
                    $stmt->execute([$formularioId, intval($progId)]);
                }
            }
            
            $respuesta['exito'] = true;
            break;

        default:
            $respuesta['mensaje'] = 'Acción no válida';
    }
} catch (Exception $e) {
    $respuesta['mensaje'] = 'Error: ' . $e->getMessage();
}

echo json_encode($respuesta);
?>
