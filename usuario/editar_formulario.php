<?php
/**
 * Editar Formulario - Constructor Visual
 * Sistema de Formularios Dinámicos FUSALMO
 */

require_once '../init.php';
requerirAutenticacion();

define('PAGINA_ACTUAL', 'gestion_formularios');
$tituloPagina = 'Editar Formulario';

$db = obtenerConexionDB();

// Obtener ID del formulario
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

// Obtener secciones
$stmt = $db->prepare("SELECT * FROM secciones WHERE formulario_id = ? ORDER BY orden ASC");
$stmt->execute([$formularioId]);
$secciones = $stmt->fetchAll();

// Obtener preguntas por sección
$preguntasPorSeccion = [];
foreach ($secciones as $seccion) {
    $stmt = $db->prepare("SELECT * FROM preguntas WHERE seccion_id = ? ORDER BY orden ASC");
    $stmt->execute([$seccion['id']]);
    $preguntasPorSeccion[$seccion['id']] = $stmt->fetchAll();
}

// Obtener programas
$stmt = $db->query("SELECT * FROM programas WHERE estado = 'activo' ORDER BY nombre");
$programas = $stmt->fetchAll();

// Obtener programas asociados al formulario
$stmt = $db->prepare("SELECT programa_id FROM formularios_programas WHERE formulario_id = ?");
$stmt->execute([$formularioId]);
$programasAsociados = array_column($stmt->fetchAll(), 'programa_id');

// Obtener todas las preguntas para condiciones
$stmt = $db->prepare("SELECT p.*, s.nombre as seccion_nombre FROM preguntas p 
                      JOIN secciones s ON p.seccion_id = s.id 
                      WHERE s.formulario_id = ? ORDER BY s.orden, p.orden");
$stmt->execute([$formularioId]);
$todasPreguntas = $stmt->fetchAll();

$tiposCampo = TIPOS_CAMPO;

include '../includes/header_usuario.php';
include '../includes/sidebar_usuario.php';
?>

        <!-- Contenido Principal -->
        <main class="contenido-principal">
            <div class="contenido-header">
                <div class="contenido-titulo">
                    <div class="breadcrumb">
                        <a href="gestion_formularios.php">Mis Formularios</a>
                        <span>/</span>
                        <span>Editar</span>
                    </div>
                    <h1><?php echo sanitizar($formulario['nombre']); ?></h1>
                </div>
                <div style="display: flex; gap: 10px;">
                    <a href="vista_previa.php?id=<?php echo $formularioId; ?>" class="btn btn-secundario">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        Vista Previa
                    </a>
                    <button onclick="guardarFormulario()" class="btn btn-principal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        Guardar Todo
                    </button>
                </div>
            </div>

            <?php if (isset($_GET['nuevo'])): ?>
                <div class="alerta alerta-success">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    <span>¡Formulario creado! Ahora puede agregar secciones y preguntas.</span>
                </div>
            <?php endif; ?>

            <div id="alertaGuardado" class="alerta alerta-success" style="display: none;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <span>Cambios guardados exitosamente.</span>
            </div>

            <div class="constructor-container">
                <!-- Vista Previa del Formulario -->
                <div class="constructor-preview">
                    <div class="preview-header" style="background: linear-gradient(135deg, var(--color-principal) 0%, var(--color-principal-claro) 100%);">
                        <input type="text" id="nombreFormulario" value="<?php echo sanitizar($formulario['nombre']); ?>" placeholder="Nombre del formulario">
                        <textarea id="descripcionFormulario" placeholder="Descripción del formulario" rows="2"><?php echo sanitizar($formulario['descripcion'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="preview-body" id="contenedorSecciones">
                        <?php foreach ($secciones as $seccion): ?>
                        <div class="seccion-formulario" data-seccion-id="<?php echo $seccion['id']; ?>">
                            <div class="seccion-header">
                                <div class="seccion-titulo">
                                    <input type="text" value="<?php echo sanitizar($seccion['nombre']); ?>" 
                                           onchange="actualizarSeccion(<?php echo $seccion['id']; ?>, 'nombre', this.value)">
                                </div>
                                <div class="acciones-btn">
                                    <button class="btn-accion editar" onclick="abrirConfigSeccion(<?php echo $seccion['id']; ?>)" title="Configurar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="3"></circle>
                                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                                        </svg>
                                    </button>
                                    <?php if (count($secciones) > 1): ?>
                                    <button class="btn-accion eliminar" onclick="eliminarSeccion(<?php echo $seccion['id']; ?>)" title="Eliminar">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="seccion-body" id="preguntas-seccion-<?php echo $seccion['id']; ?>">
                                <?php 
                                $preguntas = $preguntasPorSeccion[$seccion['id']] ?? [];
                                foreach ($preguntas as $pregunta): 
                                    $opcionesJson = $pregunta['opciones_respuesta'] ?? '';
                                    $opciones = !empty($opcionesJson) ? (json_decode($opcionesJson, true) ?? []) : [];
                                ?>
                                <div class="pregunta-item" data-pregunta-id="<?php echo $pregunta['id']; ?>">
                                    <div class="pregunta-header">
                                        <div class="pregunta-texto">
                                            <input type="text" value="<?php echo sanitizar($pregunta['texto_pregunta']); ?>" 
                                                   placeholder="Escriba la pregunta"
                                                   onchange="actualizarPregunta(<?php echo $pregunta['id']; ?>, 'texto_pregunta', this.value)">
                                        </div>
                                        <div class="pregunta-tipo">
                                            <select onchange="cambiarTipoPregunta(<?php echo $pregunta['id']; ?>, this.value)">
                                                <?php foreach ($tiposCampo as $valor => $etiqueta): ?>
                                                <option value="<?php echo $valor; ?>" <?php echo $pregunta['tipo_campo'] === $valor ? 'selected' : ''; ?>>
                                                    <?php echo $etiqueta; ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- Opciones para campos con múltiples opciones -->
                                    <?php if (in_array($pregunta['tipo_campo'], ['seleccion', 'casilla_verificacion', 'opcion_multiple'])): ?>
                                    <div class="pregunta-opciones" id="opciones-<?php echo $pregunta['id']; ?>">
                                        <?php foreach ($opciones as $index => $opcion): ?>
                                        <div class="opcion-item">
                                            <?php if ($pregunta['tipo_campo'] === 'opcion_multiple'): ?>
                                            <span style="width: 16px; height: 16px; border: 2px solid #ccc; border-radius: 50%; display: inline-block;"></span>
                                            <?php elseif ($pregunta['tipo_campo'] === 'casilla_verificacion'): ?>
                                            <span style="width: 16px; height: 16px; border: 2px solid #ccc; border-radius: 3px; display: inline-block;"></span>
                                            <?php endif; ?>
                                            <input type="text" value="<?php echo sanitizar($opcion); ?>" 
                                                   onchange="actualizarOpcion(<?php echo $pregunta['id']; ?>, <?php echo $index; ?>, this.value)">
                                            <button type="button" onclick="eliminarOpcion(<?php echo $pregunta['id']; ?>, <?php echo $index; ?>)" 
                                                    style="background: none; border: none; cursor: pointer; color: #999;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                                </svg>
                                            </button>
                                        </div>
                                        <?php endforeach; ?>
                                        <button type="button" onclick="agregarOpcion(<?php echo $pregunta['id']; ?>)" 
                                                style="background: none; border: none; color: var(--color-principal); cursor: pointer; display: flex; align-items: center; gap: 5px; margin-top: 10px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="8" x2="12" y2="16"></line>
                                                <line x1="8" y1="12" x2="16" y2="12"></line>
                                            </svg>
                                            Agregar opción
                                        </button>
                                    </div>
                                    <?php endif; ?>

                                    <div class="pregunta-footer">
                                        <div class="pregunta-config">
                                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                                <span>Obligatoria</span>
                                                <label class="switch">
                                                    <input type="checkbox" <?php echo $pregunta['es_obligatoria'] ? 'checked' : ''; ?>
                                                           onchange="actualizarPregunta(<?php echo $pregunta['id']; ?>, 'es_obligatoria', this.checked ? 1 : 0)">
                                                    <span class="switch-slider"></span>
                                                </label>
                                            </label>
                                        </div>
                                        <div class="pregunta-acciones">
                                            <button class="btn-accion editar" onclick="abrirConfigPregunta(<?php echo $pregunta['id']; ?>)" title="Configurar">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                                                </svg>
                                            </button>
                                            <button class="btn-accion eliminar" onclick="eliminarPregunta(<?php echo $pregunta['id']; ?>)" title="Eliminar">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>

                                <div class="agregar-pregunta" onclick="agregarPregunta(<?php echo $seccion['id']; ?>)">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="8" x2="12" y2="16"></line>
                                        <line x1="8" y1="12" x2="16" y2="12"></line>
                                    </svg>
                                    <span>Agregar pregunta</span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <button class="btn btn-secundario btn-bloque" onclick="agregarSeccion()" style="margin-top: 20px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="12" y1="8" x2="12" y2="16"></line>
                                <line x1="8" y1="12" x2="16" y2="12"></line>
                            </svg>
                            Agregar nueva sección
                        </button>
                    </div>
                </div>

                <!-- Panel de Herramientas -->
                <div class="constructor-sidebar">
                    <div class="herramientas-panel">
                        <h4>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                            </svg>
                            Configuración
                        </h4>
                        <div class="form-grupo">
                            <label>Estado del formulario</label>
                            <select id="estadoFormulario" class="form-control" onchange="actualizarEstadoFormulario(this.value)">
                                <option value="borrador" <?php echo $formulario['estado'] === 'borrador' ? 'selected' : ''; ?>>Borrador</option>
                                <option value="activo" <?php echo $formulario['estado'] === 'activo' ? 'selected' : ''; ?>>Activo</option>
                                <option value="inactivo" <?php echo $formulario['estado'] === 'inactivo' ? 'selected' : ''; ?>>Inactivo</option>
                            </select>
                        </div>
                        <div class="form-grupo">
                            <label>Color del encabezado</label>
                            <div class="color-picker-container" style="padding: 8px;">
                                <?php $colorActual = $formulario['color'] ?? '#673AB7'; ?>
                                <input type="color" id="colorPickerEdit" 
                                       value="<?php echo $colorActual; ?>" 
                                       class="color-picker-input"
                                       onchange="actualizarColorFormulario(this.value)">
                                <span class="color-hex" id="colorHexEdit"><?php echo $colorActual; ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="herramientas-panel">
                        <h4>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            </svg>
                            Tipos de Campo
                        </h4>
                        <div class="tipos-campo-grid">
                            <button class="tipo-campo-btn" onclick="copiarTipo('texto_corto')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="4" y1="9" x2="20" y2="9"></line>
                                    <line x1="4" y1="15" x2="20" y2="15"></line>
                                </svg>
                                Texto corto
                            </button>
                            <button class="tipo-campo-btn" onclick="copiarTipo('texto_largo')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="17" y1="10" x2="3" y2="10"></line>
                                    <line x1="21" y1="6" x2="3" y2="6"></line>
                                    <line x1="21" y1="14" x2="3" y2="14"></line>
                                    <line x1="17" y1="18" x2="3" y2="18"></line>
                                </svg>
                                Texto largo
                            </button>
                            <button class="tipo-campo-btn" onclick="copiarTipo('seleccion')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                                Desplegable
                            </button>
                            <button class="tipo-campo-btn" onclick="copiarTipo('opcion_multiple')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <circle cx="12" cy="12" r="4"></circle>
                                </svg>
                                Opción múltiple
                            </button>
                            <button class="tipo-campo-btn" onclick="copiarTipo('casilla_verificacion')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="9 11 12 14 22 4"></polyline>
                                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                </svg>
                                Casillas
                            </button>
                            <button class="tipo-campo-btn" onclick="copiarTipo('imagen')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                                Imagen
                            </button>
                            <button class="tipo-campo-btn" onclick="copiarTipo('fecha')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                Fecha
                            </button>
                            <button class="tipo-campo-btn" onclick="copiarTipo('numero')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="4" y1="9" x2="20" y2="9"></line>
                                    <line x1="4" y1="15" x2="20" y2="15"></line>
                                    <line x1="10" y1="3" x2="8" y2="21"></line>
                                    <line x1="16" y1="3" x2="14" y2="21"></line>
                                </svg>
                                Número
                            </button>
                        </div>
                    </div>

                    <div class="herramientas-panel">
                        <h4>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                            </svg>
                            Programas Asociados
                        </h4>
                        <div style="max-height: 200px; overflow-y: auto;">
                            <?php foreach ($programas as $programa): ?>
                            <label class="checkbox-item" style="margin-bottom: 8px;">
                                <input type="checkbox" name="programas[]" value="<?php echo $programa['id']; ?>"
                                       <?php echo in_array($programa['id'], $programasAsociados) ? 'checked' : ''; ?>
                                       onchange="actualizarProgramas()">
                                <span class="checkbox-custom">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </span>
                                <span><?php echo sanitizar($programa['nombre']); ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Modal Configurar Pregunta -->
        <div id="modalConfigPregunta" class="modal-overlay">
            <div class="modal">
                <div class="modal-header">
                    <h3>Configurar Pregunta</h3>
                    <button class="modal-cerrar" onclick="cerrarModal('modalConfigPregunta')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="configPreguntaId">
                    <div class="form-grupo">
                        <label>Texto de ayuda (opcional)</label>
                        <textarea id="configDescripcion" class="form-control" rows="2" placeholder="Texto de ayuda para el usuario"></textarea>
                    </div>
                    <div class="form-grupo">
                        <label style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" id="configEsCondicional" onchange="toggleConfigCondicional()">
                            Esta pregunta es condicional
                        </label>
                    </div>
                    <div id="configCondicionalOpciones" style="display: none;">
                        <div class="form-grupo">
                            <label>Mostrar cuando la pregunta:</label>
                            <select id="configPreguntaRef" class="form-control">
                                <option value="">-- Seleccione --</option>
                                <?php foreach ($todasPreguntas as $p): ?>
                                <option value="<?php echo $p['id']; ?>"><?php echo sanitizar($p['texto_pregunta']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-grupo">
                            <label>Tenga el valor:</label>
                            <input type="text" id="configRespuestaCondicion" class="form-control" placeholder="Valor que activa la condición">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secundario" onclick="cerrarModal('modalConfigPregunta')">Cancelar</button>
                    <button type="button" class="btn btn-principal" onclick="guardarConfigPregunta()">Guardar</button>
                </div>
            </div>
        </div>

        <!-- Modal Configurar Sección -->
        <div id="modalConfigSeccion" class="modal-overlay">
            <div class="modal">
                <div class="modal-header">
                    <h3>Configurar Sección</h3>
                    <button class="modal-cerrar" onclick="cerrarModal('modalConfigSeccion')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="configSeccionId">
                    <div class="form-grupo">
                        <label>Descripción de la sección</label>
                        <textarea id="seccionDescripcion" class="form-control" rows="2" placeholder="Descripción opcional"></textarea>
                    </div>
                    <div class="form-grupo">
                        <label style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" id="seccionEsCondicional" onchange="toggleSeccionCondicional()">
                            Esta sección es condicional
                        </label>
                    </div>
                    <div id="seccionCondicionalOpciones" style="display: none;">
                        <div class="form-grupo">
                            <label>Mostrar cuando la pregunta:</label>
                            <select id="seccionPreguntaRef" class="form-control">
                                <option value="">-- Seleccione --</option>
                                <?php foreach ($todasPreguntas as $p): ?>
                                <option value="<?php echo $p['id']; ?>"><?php echo sanitizar($p['texto_pregunta']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-grupo">
                            <label>Tenga el valor:</label>
                            <input type="text" id="seccionRespuestaCondicion" class="form-control" placeholder="Valor que activa la condición">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secundario" onclick="cerrarModal('modalConfigSeccion')">Cancelar</button>
                    <button type="button" class="btn btn-principal" onclick="guardarConfigSeccion()">Guardar</button>
                </div>
            </div>
        </div>

        <script>
            const formularioId = <?php echo $formularioId; ?>;
            let tipoSeleccionado = 'texto_corto';
            
            // Función para hacer peticiones AJAX
            async function peticionAjax(accion, datos = {}) {
                datos.accion = accion;
                datos.formulario_id = formularioId;
                
                const response = await fetch('ajax_formulario.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(datos)
                });
                return response.json();
            }

            // Guardar todo el formulario
            async function guardarFormulario() {
                const nombre = document.getElementById('nombreFormulario').value;
                const descripcion = document.getElementById('descripcionFormulario').value;
                const estado = document.getElementById('estadoFormulario').value;
                
                const resultado = await peticionAjax('actualizar_formulario', {
                    nombre: nombre,
                    descripcion: descripcion,
                    estado: estado
                });
                
                if (resultado.exito) {
                    document.getElementById('alertaGuardado').style.display = 'flex';
                    setTimeout(() => {
                        document.getElementById('alertaGuardado').style.display = 'none';
                    }, 3000);
                }
            }

            // Actualizar estado del formulario
            async function actualizarEstadoFormulario(estado) {
                await peticionAjax('actualizar_formulario', { estado: estado });
            }

            // Actualizar color del formulario
            async function actualizarColorFormulario(color) {
                // Actualizar el texto del código hex
                const hexDisplay = document.getElementById('colorHexEdit');
                if (hexDisplay) {
                    hexDisplay.textContent = color.toUpperCase();
                }
                
                const resultado = await peticionAjax('actualizar_formulario', { color: color });
                if (resultado.exito) {
                    mostrarNotificacion('Color actualizado correctamente', 'success');
                }
            }

            // Agregar sección
            async function agregarSeccion() {
                const resultado = await peticionAjax('agregar_seccion', {
                    nombre: 'Nueva Sección'
                });
                
                if (resultado.exito) {
                    location.reload();
                }
            }

            // Actualizar sección
            async function actualizarSeccion(seccionId, campo, valor) {
                await peticionAjax('actualizar_seccion', {
                    seccion_id: seccionId,
                    campo: campo,
                    valor: valor
                });
            }

            // Eliminar sección
            async function eliminarSeccion(seccionId) {
                if (!confirm('¿Está seguro de eliminar esta sección y todas sus preguntas?')) return;
                
                const resultado = await peticionAjax('eliminar_seccion', {
                    seccion_id: seccionId
                });
                
                if (resultado.exito) {
                    document.querySelector(`[data-seccion-id="${seccionId}"]`).remove();
                }
            }

            // Agregar pregunta
            async function agregarPregunta(seccionId) {
                const resultado = await peticionAjax('agregar_pregunta', {
                    seccion_id: seccionId,
                    tipo_campo: tipoSeleccionado
                });
                
                if (resultado.exito) {
                    location.reload();
                }
            }

            // Actualizar pregunta
            async function actualizarPregunta(preguntaId, campo, valor) {
                await peticionAjax('actualizar_pregunta', {
                    pregunta_id: preguntaId,
                    campo: campo,
                    valor: valor
                });
            }

            // Cambiar tipo de pregunta
            async function cambiarTipoPregunta(preguntaId, tipo) {
                await peticionAjax('actualizar_pregunta', {
                    pregunta_id: preguntaId,
                    campo: 'tipo_campo',
                    valor: tipo
                });
                location.reload();
            }

            // Eliminar pregunta
            async function eliminarPregunta(preguntaId) {
                if (!confirm('¿Está seguro de eliminar esta pregunta?')) return;
                
                const resultado = await peticionAjax('eliminar_pregunta', {
                    pregunta_id: preguntaId
                });
                
                if (resultado.exito) {
                    document.querySelector(`[data-pregunta-id="${preguntaId}"]`).remove();
                }
            }

            // Agregar opción
            async function agregarOpcion(preguntaId) {
                const resultado = await peticionAjax('agregar_opcion', {
                    pregunta_id: preguntaId
                });
                
                if (resultado.exito) {
                    location.reload();
                }
            }

            // Actualizar opción
            async function actualizarOpcion(preguntaId, index, valor) {
                await peticionAjax('actualizar_opcion', {
                    pregunta_id: preguntaId,
                    index: index,
                    valor: valor
                });
            }

            // Eliminar opción
            async function eliminarOpcion(preguntaId, index) {
                const resultado = await peticionAjax('eliminar_opcion', {
                    pregunta_id: preguntaId,
                    index: index
                });
                
                if (resultado.exito) {
                    location.reload();
                }
            }

            // Copiar tipo seleccionado
            function copiarTipo(tipo) {
                tipoSeleccionado = tipo;
                document.querySelectorAll('.tipo-campo-btn').forEach(btn => btn.style.borderColor = '#ddd');
                event.target.closest('.tipo-campo-btn').style.borderColor = 'var(--color-principal)';
            }

            // Actualizar programas
            async function actualizarProgramas() {
                const checkboxes = document.querySelectorAll('input[name="programas[]"]:checked');
                const programas = Array.from(checkboxes).map(cb => cb.value);
                
                await peticionAjax('actualizar_programas', {
                    programas: programas
                });
            }

            // Configurar pregunta
            function abrirConfigPregunta(preguntaId) {
                document.getElementById('configPreguntaId').value = preguntaId;
                abrirModal('modalConfigPregunta');
            }

            function toggleConfigCondicional() {
                const opciones = document.getElementById('configCondicionalOpciones');
                opciones.style.display = document.getElementById('configEsCondicional').checked ? 'block' : 'none';
            }

            async function guardarConfigPregunta() {
                const preguntaId = document.getElementById('configPreguntaId').value;
                const esCondicional = document.getElementById('configEsCondicional').checked;
                const descripcion = document.getElementById('configDescripcion').value;
                
                await peticionAjax('actualizar_pregunta', {
                    pregunta_id: preguntaId,
                    campo: 'descripcion_ayuda',
                    valor: descripcion
                });
                
                await peticionAjax('actualizar_pregunta', {
                    pregunta_id: preguntaId,
                    campo: 'es_condicional',
                    valor: esCondicional ? 1 : 0
                });
                
                if (esCondicional) {
                    await peticionAjax('actualizar_pregunta', {
                        pregunta_id: preguntaId,
                        campo: 'pregunta_referencia_id',
                        valor: document.getElementById('configPreguntaRef').value
                    });
                    await peticionAjax('actualizar_pregunta', {
                        pregunta_id: preguntaId,
                        campo: 'respuesta_condicion',
                        valor: document.getElementById('configRespuestaCondicion').value
                    });
                }
                
                cerrarModal('modalConfigPregunta');
                location.reload();
            }

            // Configurar sección
            function abrirConfigSeccion(seccionId) {
                document.getElementById('configSeccionId').value = seccionId;
                abrirModal('modalConfigSeccion');
            }

            function toggleSeccionCondicional() {
                const opciones = document.getElementById('seccionCondicionalOpciones');
                opciones.style.display = document.getElementById('seccionEsCondicional').checked ? 'block' : 'none';
            }

            async function guardarConfigSeccion() {
                const seccionId = document.getElementById('configSeccionId').value;
                const esCondicional = document.getElementById('seccionEsCondicional').checked;
                const descripcion = document.getElementById('seccionDescripcion').value;
                
                await actualizarSeccion(seccionId, 'descripcion', descripcion);
                await actualizarSeccion(seccionId, 'es_condicional', esCondicional ? 1 : 0);
                
                if (esCondicional) {
                    await actualizarSeccion(seccionId, 'pregunta_referencia_id', document.getElementById('seccionPreguntaRef').value);
                    await actualizarSeccion(seccionId, 'respuesta_condicion', document.getElementById('seccionRespuestaCondicion').value);
                }
                
                cerrarModal('modalConfigSeccion');
            }
        </script>

<?php include '../includes/footer_admin.php'; ?>
