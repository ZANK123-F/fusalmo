<?php
/**
 * Vista Previa del Formulario
 * Sistema de Formularios Dinámicos FUSALMO
 */

require_once '../init.php';
requerirAutenticacion();

define('PAGINA_ACTUAL', 'gestion_formularios');
$tituloPagina = 'Vista Previa';

$db = obtenerConexionDB();

$formularioId = intval($_GET['id'] ?? 0);

if ($formularioId <= 0) {
    redireccionar('usuario/gestion_formularios.php');
}

// Obtener formulario
$stmt = $db->prepare("SELECT * FROM formularios WHERE id = ?");
$stmt->execute([$formularioId]);
$formulario = $stmt->fetch();

if (!$formulario) {
    redireccionar('usuario/gestion_formularios.php');
}

// Obtener secciones con preguntas
$stmt = $db->prepare("SELECT * FROM secciones WHERE formulario_id = ? AND estado = 'activo' ORDER BY orden ASC");
$stmt->execute([$formularioId]);
$secciones = $stmt->fetchAll();

// Obtener preguntas por sección
$preguntasPorSeccion = [];
foreach ($secciones as $seccion) {
    $stmt = $db->prepare("SELECT * FROM preguntas WHERE seccion_id = ? AND estado = 'activo' ORDER BY orden ASC");
    $stmt->execute([$seccion['id']]);
    $preguntasPorSeccion[$seccion['id']] = $stmt->fetchAll();
}

// Verificar si hay errores de validación
$errores = [];
$tienePreguntas = false;

foreach ($secciones as $seccion) {
    $preguntas = $preguntasPorSeccion[$seccion['id']] ?? [];
    if (!empty($preguntas)) {
        $tienePreguntas = true;
    }
    foreach ($preguntas as $pregunta) {
        if (empty($pregunta['tipo_campo'])) {
            $errores[] = "La pregunta '{$pregunta['texto_pregunta']}' no tiene tipo asignado.";
        }
        if ($pregunta['es_condicional'] && empty($pregunta['pregunta_referencia_id'])) {
            $errores[] = "La pregunta '{$pregunta['texto_pregunta']}' tiene condición inválida.";
        }
    }
}

if (!$tienePreguntas) {
    $errores[] = "El formulario no tiene preguntas.";
}

$tiposCampo = TIPOS_CAMPO;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista Previa - <?php echo sanitizar($formulario['nombre']); ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/estilos.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .barra-admin {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: var(--color-principal);
            color: white;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            box-shadow: var(--sombra-media);
        }
        .barra-admin a {
            color: white;
        }
        .formulario-publico {
            margin-top: 60px;
        }
        .campo-preview {
            opacity: 0.7;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="barra-admin">
        <div style="display: flex; align-items: center; gap: 15px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
            <span>Vista Previa del Formulario</span>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="editar_formulario.php?id=<?php echo $formularioId; ?>" class="btn btn-secundario btn-pequeño">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                Editar
            </a>
            <?php if (empty($errores) && $formulario['estado'] !== 'activo'): ?>
            <form method="POST" action="publicar_formulario.php" style="display: inline;">
                <input type="hidden" name="id" value="<?php echo $formularioId; ?>">
                <button type="submit" class="btn btn-exito btn-pequeño">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    Publicar
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="formulario-publico">
        <?php if (!empty($errores)): ?>
        <div class="card" style="max-width: 700px; margin: 0 auto 20px;">
            <div class="card-body">
                <div class="alerta alerta-error" style="margin-bottom: 0;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <div>
                        <strong>Este formulario no puede publicarse:</strong>
                        <ul style="margin: 10px 0 0 20px;">
                            <?php foreach ($errores as $error): ?>
                            <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php $colorHeader = $formulario['color'] ?? '#673AB7'; ?>
        <div class="formulario-publico-header" style="max-width: 700px; margin: 0 auto; background: <?php echo $colorHeader; ?>; border-top: 8px solid <?php echo $colorHeader; ?>;">
            <h1><?php echo sanitizar($formulario['nombre']); ?></h1>
            <p><?php echo sanitizar($formulario['descripcion'] ?? ''); ?></p>
        </div>

        <div class="formulario-publico-body" style="max-width: 700px; margin: 0 auto;">
            <?php foreach ($secciones as $seccion): ?>
            <div class="seccion-publica" data-seccion-id="<?php echo $seccion['id']; ?>"
                 <?php if ($seccion['es_condicional']): ?>
                 data-condicion-pregunta="<?php echo $seccion['pregunta_referencia_id']; ?>"
                 data-condicion-valor="<?php echo sanitizar($seccion['respuesta_condicion']); ?>"
                 <?php endif; ?>>
                
                <h3><?php echo sanitizar($seccion['nombre']); ?></h3>
                <?php if (!empty($seccion['descripcion'])): ?>
                <p><?php echo sanitizar($seccion['descripcion']); ?></p>
                <?php endif; ?>

                <?php 
                $preguntas = $preguntasPorSeccion[$seccion['id']] ?? [];
                foreach ($preguntas as $pregunta): 
                    $opcionesJson = $pregunta['opciones_respuesta'] ?? '[]';
                    $opciones = json_decode($opcionesJson, true);
                    if (!is_array($opciones)) $opciones = [];
                ?>
                <div class="pregunta-publica" data-pregunta-id="<?php echo $pregunta['id']; ?>"
                     <?php if ($pregunta['es_condicional']): ?>
                     data-condicion-pregunta="<?php echo $pregunta['pregunta_referencia_id']; ?>"
                     data-condicion-valor="<?php echo sanitizar($pregunta['respuesta_condicion']); ?>"
                     style="display: none;"
                     <?php endif; ?>>
                    
                    <label>
                        <?php echo sanitizar($pregunta['texto_pregunta']); ?>
                        <?php if ($pregunta['es_obligatoria']): ?>
                        <span class="requerido">*</span>
                        <?php endif; ?>
                    </label>

                    <?php if (!empty($pregunta['descripcion_ayuda'])): ?>
                    <p class="ayuda"><?php echo sanitizar($pregunta['descripcion_ayuda']); ?></p>
                    <?php endif; ?>

                    <div class="campo-preview">
                        <?php switch ($pregunta['tipo_campo']):
                            case 'texto_corto': ?>
                                <input type="text" class="form-control" placeholder="Respuesta corta">
                                <?php break;
                            
                            case 'texto_largo': ?>
                                <textarea class="form-control" rows="3" placeholder="Respuesta larga"></textarea>
                                <?php break;
                            
                            case 'seleccion': ?>
                                <select class="form-control">
                                    <option value="">Seleccione una opción</option>
                                    <?php foreach ($opciones as $opcion): ?>
                                    <option value="<?php echo sanitizar($opcion); ?>"><?php echo sanitizar($opcion); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?php break;
                            
                            case 'opcion_multiple': ?>
                                <div class="radio-grupo">
                                    <?php foreach ($opciones as $opcion): ?>
                                    <label class="radio-item">
                                        <input type="radio" name="pregunta_<?php echo $pregunta['id']; ?>">
                                        <span class="radio-custom"></span>
                                        <span><?php echo sanitizar($opcion); ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                                <?php break;
                            
                            case 'casilla_verificacion': ?>
                                <div class="checkbox-grupo">
                                    <?php foreach ($opciones as $opcion): ?>
                                    <label class="checkbox-item">
                                        <input type="checkbox">
                                        <span class="checkbox-custom">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        </span>
                                        <span><?php echo sanitizar($opcion); ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                                <?php break;
                            
                            case 'imagen': ?>
                                <div style="border: 2px dashed #ddd; padding: 40px; text-align: center; border-radius: 8px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="2">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                        <polyline points="21 15 16 10 5 21"></polyline>
                                    </svg>
                                    <p style="color: #999; margin-top: 10px;">Haga clic para subir una imagen</p>
                                </div>
                                <?php break;
                            
                            case 'fecha': ?>
                                <input type="date" class="form-control">
                                <?php break;
                            
                            case 'numero': ?>
                                <input type="number" class="form-control" placeholder="0">
                                <?php break;
                            
                            case 'correo': ?>
                                <input type="email" class="form-control" placeholder="correo@ejemplo.com">
                                <?php break;
                            
                            case 'telefono': ?>
                                <input type="tel" class="form-control" placeholder="+503 0000-0000">
                                <?php break;
                        endswitch; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>

            <div style="text-align: right; margin-top: 30px;">
                <button type="button" class="btn btn-principal btn-grande" disabled style="opacity: 0.6;">
                    Enviar respuestas
                </button>
            </div>
        </div>
    </div>
</body>
</html>
