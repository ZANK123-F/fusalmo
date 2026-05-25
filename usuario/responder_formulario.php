<?php
/**
 * Responder Formulario - Vista Pública Estilo Google Forms
 * Sistema de Formularios Dinámicos FUSALMO
 */

require_once '../init.php';
requerirAutenticacion();

$db = obtenerConexionDB();

// Obtener ID del formulario
$formularioId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$formularioId) {
    redireccionar('usuario/formularios_disponibles.php');
    exit;
}

// Obtener información del formulario
$stmt = $db->prepare("SELECT * FROM formularios WHERE id = ? AND estado = 'activo'");
$stmt->execute([$formularioId]);
$formulario = $stmt->fetch();

if (!$formulario) {
    redireccionar('usuario/formularios_disponibles.php');
    exit;
}

// Procesar envío del formulario
$errores = [];
$exito = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $respuestas = $_POST['respuesta'] ?? [];
    
    // Obtener todas las preguntas obligatorias
    $stmt = $db->prepare("SELECT p.*, s.nombre as seccion_nombre
                          FROM preguntas p
                          JOIN secciones s ON p.seccion_id = s.id
                          WHERE s.formulario_id = ? AND p.estado = 'activo' AND p.es_obligatoria = 1");
    $stmt->execute([$formularioId]);
    $preguntasObligatorias = $stmt->fetchAll();
    
    // Validar preguntas obligatorias
    foreach ($preguntasObligatorias as $pregunta) {
        $valor = $respuestas[$pregunta['id']] ?? '';
        
        if (is_array($valor)) {
            if (empty(array_filter($valor))) {
                $errores[$pregunta['id']] = 'Este campo es obligatorio';
            }
        } else {
            if (trim($valor) === '') {
                $errores[$pregunta['id']] = 'Este campo es obligatorio';
            }
        }
    }
    
    if (empty($errores)) {
        try {
            $db->beginTransaction();
            
            // Crear registro de respuesta
            $stmt = $db->prepare("INSERT INTO respuestas_formulario (formulario_id, usuario_id, fecha_registro) VALUES (?, ?, NOW())");
            $stmt->execute([$formularioId, $_SESSION['usuario_id']]);
            $respuestaFormularioId = $db->lastInsertId();
            
            // Guardar cada respuesta
            foreach ($respuestas as $preguntaId => $valor) {
                // Si es imagen, procesarla
                if (isset($_FILES['respuesta']['name'][$preguntaId]) && !empty($_FILES['respuesta']['name'][$preguntaId])) {
                    $archivo = [
                        'name' => $_FILES['respuesta']['name'][$preguntaId],
                        'type' => $_FILES['respuesta']['type'][$preguntaId],
                        'tmp_name' => $_FILES['respuesta']['tmp_name'][$preguntaId],
                        'error' => $_FILES['respuesta']['error'][$preguntaId],
                        'size' => $_FILES['respuesta']['size'][$preguntaId]
                    ];
                    
                    if ($archivo['error'] === UPLOAD_ERR_OK) {
                        $valor = imagenABase64($archivo);
                    }
                }
                
                // Si es array (checkbox), convertir a JSON
                if (is_array($valor)) {
                    $valor = json_encode($valor);
                }
                
                if ($valor !== '' && $valor !== null) {
                    $stmt = $db->prepare("INSERT INTO respuestas_detalle (respuesta_formulario_id, pregunta_id, valor_respuesta) VALUES (?, ?, ?)");
                    $stmt->execute([$respuestaFormularioId, $preguntaId, $valor]);
                }
            }
            
            // Registrar acción
            registrarAccion('responder_formulario', 'respuestas_formulario', $respuestaFormularioId, 
                          'Respuesta enviada al formulario: ' . $formulario['nombre']);
            
            $db->commit();
            $exito = true;
            
        } catch (Exception $e) {
            $db->rollBack();
            $errores['general'] = 'Error al guardar las respuestas: ' . $e->getMessage();
        }
    }
}

// Obtener secciones
$stmt = $db->prepare("SELECT * FROM secciones WHERE formulario_id = ? AND estado = 'activo' ORDER BY orden");
$stmt->execute([$formularioId]);
$secciones = $stmt->fetchAll();

// Función para obtener preguntas de una sección
function obtenerPreguntasSeccion($db, $seccionId) {
    $stmt = $db->prepare("SELECT * FROM preguntas WHERE seccion_id = ? AND estado = 'activo' ORDER BY orden");
    $stmt->execute([$seccionId]);
    return $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo sanitizar($formulario['nombre']); ?> - FUSALMO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/estilos.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .formulario-publico-container {
            max-width: 680px;
            margin: 0 auto;
            padding: 20px;
        }
        .barra-navegacion {
            background: rgba(255,255,255,0.95);
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .barra-navegacion a {
            color: var(--morado-principal);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }
        .formulario-publico-header {
            background: linear-gradient(135deg, var(--form-color) 0%, color-mix(in srgb, var(--form-color) 80%, black) 100%);
            color: white;
            padding: 30px;
            border-radius: 12px 12px 0 0;
        }
        .formulario-publico-header h1 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        .formulario-publico-header p {
            opacity: 0.9;
        }
        .barra-progreso-superior {
            height: 8px;
            background-color: #E4FDE8;
            border-radius: 0 0 12px 12px;
            overflow: hidden;
            margin-bottom: 24px;
        }
        .barra-progreso-superior .progreso {
            height: 100%;
            background-color: var(--morado-principal);
            transition: width 0.3s ease;
        }
        .seccion-formulario {
            background: white;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-left: 4px solid var(--morado-principal);
        }
        .seccion-titulo {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--morado-principal);
            margin-bottom: 8px;
        }
        .seccion-descripcion {
            color: #666;
            margin-bottom: 20px;
        }
        .pregunta-item {
            padding: 20px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .pregunta-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .pregunta-texto {
            font-size: 1rem;
            font-weight: 500;
            color: #333;
            margin-bottom: 12px;
        }
        .pregunta-texto .requerido {
            color: #dc3545;
            margin-left: 4px;
        }
        .campo-respuesta input[type="text"],
        .campo-respuesta input[type="email"],
        .campo-respuesta input[type="tel"],
        .campo-respuesta input[type="number"],
        .campo-respuesta input[type="date"],
        .campo-respuesta textarea,
        .campo-respuesta select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        .campo-respuesta input:focus,
        .campo-respuesta textarea:focus,
        .campo-respuesta select:focus {
            border-color: var(--morado-principal);
            box-shadow: 0 0 0 3px rgba(45, 14, 90, 0.1);
            outline: none;
        }
        .campo-respuesta textarea {
            min-height: 100px;
            resize: vertical;
        }
        .opciones-grupo {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .opcion-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .opcion-item:hover {
            background-color: #f8f9fa;
            border-color: var(--morado-principal);
        }
        .opcion-item input {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        .opcion-item span {
            flex: 1;
        }
        .error-campo {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 8px;
        }
        .tiene-error input,
        .tiene-error textarea,
        .tiene-error select {
            border-color: #dc3545 !important;
        }
        .botones-formulario {
            display: flex;
            justify-content: space-between;
            padding: 24px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-top: 16px;
        }
        .subir-imagen {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .subir-imagen:hover {
            border-color: var(--morado-principal);
            background-color: #f8f9fa;
        }
        .subir-imagen input[type="file"] {
            display: none;
        }
        .subir-imagen svg {
            color: #999;
            margin-bottom: 10px;
        }
        .imagen-preview {
            max-width: 200px;
            margin-top: 15px;
            border-radius: 8px;
        }
        .exito-container {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .exito-container svg {
            color: #28a745;
            margin-bottom: 20px;
        }
        .exito-container h2 {
            color: #28a745;
            margin-bottom: 10px;
        }
        @media (max-width: 768px) {
            .botones-formulario {
                flex-direction: column;
                gap: 15px;
            }
            .botones-formulario .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="formulario-publico-container">
        <div class="barra-navegacion">
            <a href="<?php echo SITE_URL; ?>/usuario/formularios_disponibles.php">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Volver a formularios
            </a>
            <span style="color: #666; font-size: 0.9rem;">
                <?php echo sanitizar($_SESSION['usuario_nombre']); ?>
            </span>
        </div>

        <?php if ($exito): ?>
            <div class="exito-container">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <h2>¡Respuesta enviada!</h2>
                <p>Tu respuesta ha sido registrada exitosamente.</p>
                <div style="margin-top: 30px; display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                    <a href="formularios_disponibles.php" class="btn btn-primario">Ver otros formularios</a>
                    <a href="mis_respuestas.php" class="btn btn-secundario">Ver mis respuestas</a>
                </div>
            </div>
        <?php else: ?>
            <?php $colorHeader = $formulario['color'] ?? '#673AB7'; ?>
            <style>:root { --form-color: <?php echo $colorHeader; ?>; }</style>
            <div class="formulario-publico-header">
                <h1><?php echo sanitizar($formulario['nombre']); ?></h1>
                <?php if (!empty($formulario['descripcion'])): ?>
                    <p><?php echo nl2br(sanitizar($formulario['descripcion'])); ?></p>
                <?php endif; ?>
            </div>
            
            <div class="barra-progreso-superior">
                <div class="progreso" id="progresoFormulario" style="width: 0%"></div>
            </div>
            
            <?php if (!empty($errores['general'])): ?>
                <div class="alerta alerta-error" style="margin-bottom: 16px; background: white; border-radius: 8px; padding: 15px;">
                    <?php echo $errores['general']; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" id="formularioRespuesta">
                <?php foreach ($secciones as $seccion): 
                    $preguntas = obtenerPreguntasSeccion($db, $seccion['id']);
                    
                    $attrCondicional = '';
                    if ($seccion['es_condicional'] && $seccion['pregunta_referencia_id']) {
                        $attrCondicional = ' data-condicional="true" data-pregunta-ref="' . $seccion['pregunta_referencia_id'] . '" data-respuesta-cond="' . sanitizar($seccion['respuesta_condicion']) . '"';
                    }
                ?>
                <div class="seccion-formulario" id="seccion-<?php echo $seccion['id']; ?>"<?php echo $attrCondicional; ?>>
                    <h3 class="seccion-titulo"><?php echo sanitizar($seccion['nombre']); ?></h3>
                    <?php if (!empty($seccion['descripcion'])): ?>
                        <p class="seccion-descripcion"><?php echo nl2br(sanitizar($seccion['descripcion'])); ?></p>
                    <?php endif; ?>
                    
                    <?php foreach ($preguntas as $pregunta): 
                        $opciones = !empty($pregunta['opciones_respuesta']) ? json_decode($pregunta['opciones_respuesta'], true) : [];
                        if (!is_array($opciones)) $opciones = [];
                        $tieneError = isset($errores[$pregunta['id']]);
                        $valorActual = $_POST['respuesta'][$pregunta['id']] ?? '';
                        
                        $attrPregCondicional = '';
                        if ($pregunta['es_condicional'] && $pregunta['pregunta_referencia_id']) {
                            $attrPregCondicional = ' data-condicional="true" data-pregunta-ref="' . $pregunta['pregunta_referencia_id'] . '" data-respuesta-cond="' . sanitizar($pregunta['respuesta_condicion']) . '" data-accion="' . ($pregunta['accion_condicion'] ?? 'mostrar') . '"';
                        }
                    ?>
                    <div class="pregunta-item" id="pregunta-<?php echo $pregunta['id']; ?>"<?php echo $attrPregCondicional; ?>>
                        <div class="pregunta-texto">
                            <?php echo sanitizar($pregunta['texto_pregunta']); ?>
                            <?php if ($pregunta['es_obligatoria']): ?>
                                <span class="requerido">*</span>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (!empty($pregunta['descripcion_ayuda'])): ?>
                            <p style="color: #666; font-size: 0.9rem; margin-bottom: 12px;"><?php echo sanitizar($pregunta['descripcion_ayuda']); ?></p>
                        <?php endif; ?>
                        
                        <div class="campo-respuesta <?php echo $tieneError ? 'tiene-error' : ''; ?>">
                            <?php switch ($pregunta['tipo_campo']):
                                case 'texto_corto': ?>
                                    <input type="text" name="respuesta[<?php echo $pregunta['id']; ?>]" 
                                           value="<?php echo sanitizar($valorActual); ?>"
                                           placeholder="Tu respuesta"
                                           class="campo-control"
                                           data-pregunta-id="<?php echo $pregunta['id']; ?>">
                                    <?php break;
                                    
                                case 'texto_largo': ?>
                                    <textarea name="respuesta[<?php echo $pregunta['id']; ?>]" 
                                              placeholder="Tu respuesta"
                                              class="campo-control"
                                              data-pregunta-id="<?php echo $pregunta['id']; ?>"><?php echo sanitizar($valorActual); ?></textarea>
                                    <?php break;
                                    
                                case 'numero': ?>
                                    <input type="number" name="respuesta[<?php echo $pregunta['id']; ?>]" 
                                           value="<?php echo sanitizar($valorActual); ?>"
                                           placeholder="0"
                                           class="campo-control"
                                           data-pregunta-id="<?php echo $pregunta['id']; ?>">
                                    <?php break;
                                    
                                case 'correo': ?>
                                    <input type="email" name="respuesta[<?php echo $pregunta['id']; ?>]" 
                                           value="<?php echo sanitizar($valorActual); ?>"
                                           placeholder="correo@ejemplo.com"
                                           class="campo-control"
                                           data-pregunta-id="<?php echo $pregunta['id']; ?>">
                                    <?php break;
                                    
                                case 'telefono': ?>
                                    <input type="tel" name="respuesta[<?php echo $pregunta['id']; ?>]" 
                                           value="<?php echo sanitizar($valorActual); ?>"
                                           placeholder="+503 0000-0000"
                                           class="campo-control"
                                           data-pregunta-id="<?php echo $pregunta['id']; ?>">
                                    <?php break;
                                    
                                case 'fecha': ?>
                                    <input type="date" name="respuesta[<?php echo $pregunta['id']; ?>]" 
                                           value="<?php echo sanitizar($valorActual); ?>"
                                           class="campo-control"
                                           data-pregunta-id="<?php echo $pregunta['id']; ?>">
                                    <?php break;
                                    
                                case 'seleccion': ?>
                                    <select name="respuesta[<?php echo $pregunta['id']; ?>]"
                                            class="campo-control"
                                            data-pregunta-id="<?php echo $pregunta['id']; ?>">
                                        <option value="">Selecciona una opción</option>
                                        <?php foreach ($opciones as $opcion): ?>
                                            <option value="<?php echo sanitizar($opcion); ?>" 
                                                    <?php echo $valorActual === $opcion ? 'selected' : ''; ?>>
                                                <?php echo sanitizar($opcion); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php break;
                                    
                                case 'opcion_multiple': ?>
                                    <div class="opciones-grupo">
                                        <?php foreach ($opciones as $opcion): ?>
                                            <label class="opcion-item">
                                                <input type="radio" 
                                                       name="respuesta[<?php echo $pregunta['id']; ?>]" 
                                                       value="<?php echo sanitizar($opcion); ?>"
                                                       class="campo-control"
                                                       data-pregunta-id="<?php echo $pregunta['id']; ?>"
                                                       <?php echo $valorActual === $opcion ? 'checked' : ''; ?>>
                                                <span><?php echo sanitizar($opcion); ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php break;
                                    
                                case 'casilla_verificacion': ?>
                                    <div class="opciones-grupo">
                                        <?php 
                                        $valoresActuales = is_array($valorActual) ? $valorActual : [];
                                        foreach ($opciones as $opcion): ?>
                                            <label class="opcion-item">
                                                <input type="checkbox" 
                                                       name="respuesta[<?php echo $pregunta['id']; ?>][]" 
                                                       value="<?php echo sanitizar($opcion); ?>"
                                                       class="campo-control"
                                                       data-pregunta-id="<?php echo $pregunta['id']; ?>"
                                                       <?php echo in_array($opcion, $valoresActuales) ? 'checked' : ''; ?>>
                                                <span><?php echo sanitizar($opcion); ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php break;
                                    
                                case 'imagen': ?>
                                    <label class="subir-imagen">
                                        <input type="file" 
                                               name="respuesta[<?php echo $pregunta['id']; ?>]" 
                                               accept="image/*"
                                               onchange="previsualizarImagen(this, <?php echo $pregunta['id']; ?>)">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                            <polyline points="21 15 16 10 5 21"></polyline>
                                        </svg>
                                        <p>Clic para subir imagen</p>
                                        <img id="preview-<?php echo $pregunta['id']; ?>" class="imagen-preview" style="display: none;">
                                    </label>
                                    <?php break;
                                    
                            endswitch; ?>
                            
                            <?php if ($tieneError): ?>
                                <div class="error-campo"><?php echo $errores[$pregunta['id']]; ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
                
                <div class="botones-formulario">
                    <a href="formularios_disponibles.php" class="btn btn-secundario">Cancelar</a>
                    <button type="submit" class="btn btn-primario">
                        Enviar respuestas
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
    
    <script>
        function previsualizarImagen(input, preguntaId) {
            const preview = document.getElementById('preview-' + preguntaId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function actualizarProgreso() {
            const campos = document.querySelectorAll('.campo-control');
            let completados = 0;
            let total = 0;
            const contados = new Set();
            
            campos.forEach(campo => {
                const nombre = campo.name;
                if (contados.has(nombre)) return;
                
                if (campo.type === 'radio' || campo.type === 'checkbox') {
                    const grupo = document.querySelectorAll(`[name="${nombre}"]:checked`);
                    if (grupo.length > 0) completados++;
                    contados.add(nombre);
                    total++;
                } else {
                    if (campo.value.trim() !== '') completados++;
                    contados.add(nombre);
                    total++;
                }
            });
            
            const porcentaje = total > 0 ? (completados / total) * 100 : 0;
            document.getElementById('progresoFormulario').style.width = porcentaje + '%';
        }
        
        function evaluarCondicionales() {
            // Secciones condicionales
            document.querySelectorAll('.seccion-formulario[data-condicional="true"]').forEach(seccion => {
                const preguntaRef = seccion.dataset.preguntaRef;
                const respuestaCond = (seccion.dataset.respuestaCond || '').toLowerCase();
                
                let valorActual = obtenerValorCampo(preguntaRef);
                
                seccion.style.display = (valorActual.toLowerCase() === respuestaCond) ? 'block' : 'none';
            });
            
            // Preguntas condicionales
            document.querySelectorAll('.pregunta-item[data-condicional="true"]').forEach(pregunta => {
                const preguntaRef = pregunta.dataset.preguntaRef;
                const respuestaCond = (pregunta.dataset.respuestaCond || '').toLowerCase();
                const accion = pregunta.dataset.accion || 'mostrar';
                
                let valorActual = obtenerValorCampo(preguntaRef);
                const condicionCumplida = valorActual.toLowerCase() === respuestaCond;
                
                if (accion === 'mostrar') {
                    pregunta.style.display = condicionCumplida ? 'block' : 'none';
                } else {
                    pregunta.style.display = condicionCumplida ? 'none' : 'block';
                }
            });
        }
        
        function obtenerValorCampo(preguntaId) {
            const campo = document.querySelector(`[data-pregunta-id="${preguntaId}"]`);
            if (!campo) return '';
            
            if (campo.type === 'radio') {
                const checked = document.querySelector(`[data-pregunta-id="${preguntaId}"]:checked`);
                return checked ? checked.value : '';
            }
            return campo.value || '';
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            actualizarProgreso();
            evaluarCondicionales();
            
            document.querySelectorAll('.campo-control').forEach(campo => {
                campo.addEventListener('change', function() {
                    actualizarProgreso();
                    evaluarCondicionales();
                });
                campo.addEventListener('input', actualizarProgreso);
            });
        });
    </script>
</body>
</html>
