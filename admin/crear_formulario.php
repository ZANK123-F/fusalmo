<?php


require_once '../init.php';
requerirAdministrador();

define('PAGINA_ACTUAL', 'crear_formulario');
$tituloPagina = 'Crear Formulario';

$db = obtenerConexionDB();
$mensaje = '';
$tipoMensaje = '';


$stmt = $db->query("SELECT * FROM programas WHERE estado = 'activo' ORDER BY nombre");
$programas = $stmt->fetchAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = sanitizar($_POST['nombre'] ?? '');
    $descripcion = sanitizar($_POST['descripcion'] ?? '');
    $estado = sanitizar($_POST['estado'] ?? 'borrador');
    $color = sanitizar($_POST['color'] ?? '#673AB7');
    $programasSeleccionados = $_POST['programas'] ?? [];

    if (empty($nombre)) {
        $mensaje = 'El nombre del formulario es obligatorio.';
        $tipoMensaje = 'error';
    } else {
        try {
            $db->beginTransaction();

          
            $stmt = $db->prepare("INSERT INTO formularios (nombre, descripcion, estado, color, usuario_creador_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nombre, $descripcion, $estado, $color, $_SESSION['usuario_id']]);
            $formularioId = $db->lastInsertId();

            if (!empty($programasSeleccionados)) {
                $stmtProg = $db->prepare("INSERT INTO formularios_programas (formulario_id, programa_id) VALUES (?, ?)");
                foreach ($programasSeleccionados as $progId) {
                    $stmtProg->execute([$formularioId, intval($progId)]);
                }
            }

            
            $stmt = $db->prepare("INSERT INTO secciones (formulario_id, nombre, descripcion, orden) VALUES (?, 'Sección Principal', 'Sección principal del formulario', 1)");
            $stmt->execute([$formularioId]);
            $seccionId = $db->lastInsertId();

           
            if (!empty($programas)) {
                $opcionesPrograma = array_map(function($p) { return $p['nombre']; }, $programas);
                $stmt = $db->prepare("INSERT INTO preguntas (seccion_id, texto_pregunta, tipo_campo, opciones_respuesta, es_obligatoria, orden) VALUES (?, '¿A qué programa pertenece?', 'seleccion', ?, 0, 1)");
                $stmt->execute([$seccionId, json_encode($opcionesPrograma)]);
            }

            $db->commit();

            registrarAccion('Crear formulario', 'formularios', $formularioId, "Formulario creado: $nombre");
            
            header("Location: editar_formulario.php?id=$formularioId&nuevo=1");
            exit();
        } catch (Exception $e) {
            $db->rollBack();
            $mensaje = 'Error al crear el formulario: ' . $e->getMessage();
            $tipoMensaje = 'error';
        }
    }
}

include '../includes/header_admin.php';
include '../includes/sidebar_admin.php';
?>

       
        <main class="contenido-principal">
            <div class="contenido-header">
                <div class="contenido-titulo">
                    <div class="breadcrumb">
                        <a href="formularios.php">Formularios</a>
                        <span>/</span>
                        <span>Crear nuevo</span>
                    </div>
                    <h1>Crear Formulario</h1>
                    <p>Configure la información básica del nuevo formulario</p>
                </div>
            </div>

            <?php if ($mensaje): ?>
                <div class="alerta alerta-<?php echo $tipoMensaje; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <?php if ($tipoMensaje === 'success'): ?>
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline>
                        <?php else: ?>
                            <circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line>
                        <?php endif; ?>
                    </svg>
                    <span><?php echo $mensaje; ?></span>
                </div>
            <?php endif; ?>

            <div class="card" style="max-width: 800px;">
                <div class="card-header">
                    <h3>Información del Formulario</h3>
                </div>
                <form method="POST">
                    <div class="card-body">
                        <div class="form-grupo">
                            <label>Nombre del formulario <span class="requerido">*</span></label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej: Encuesta de Satisfacción" required value="<?php echo sanitizar($_POST['nombre'] ?? ''); ?>">
                        </div>

                        <div class="form-grupo">
                            <label>Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3" placeholder="Describa el propósito del formulario..."><?php echo sanitizar($_POST['descripcion'] ?? ''); ?></textarea>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-grupo">
                                <label>Estado inicial</label>
                                <select name="estado" class="form-control">
                                    <option value="borrador">Borrador</option>
                                    <option value="activo">Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                </select>
                                <small style="color: #666; margin-top: 5px; display: block;">
                                    Solo los formularios activos pueden recibir respuestas
                                </small>
                            </div>

                            <div class="form-grupo">
                                <label>Color del encabezado</label>
                                <div class="color-picker-container">
                                    <input type="color" name="color" id="colorPicker" 
                                           value="<?php echo $_POST['color'] ?? '#673AB7'; ?>" 
                                           class="color-picker-input">
                                    <div class="color-preview" id="colorPreview" 
                                         style="background-color: <?php echo $_POST['color'] ?? '#673AB7'; ?>;">
                                    </div>
                                    <span class="color-hex" id="colorHex"><?php echo $_POST['color'] ?? '#673AB7'; ?></span>
                                </div>
                                <small style="color: #666; margin-top: 5px; display: block;">
                                    Haz clic para seleccionar cualquier color
                                </small>
                            </div>
                        </div>

                        <div class="form-grupo" style="margin-top: 15px;">
                            <label>Programas asociados</label>
                            <div style="max-height: 150px; overflow-y: auto; border: 1px solid #ddd; border-radius: 8px; padding: 10px;">
                                <?php if (empty($programas)): ?>
                                    <p style="color: #666; font-size: 0.9rem;">No hay programas disponibles</p>
                                <?php else: ?>
                                    <?php foreach ($programas as $programa): ?>
                                    <label class="checkbox-item" style="margin-bottom: 8px;">
                                        <input type="checkbox" name="programas[]" value="<?php echo $programa['id']; ?>">
                                        <span class="checkbox-custom">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        </span>
                                        <span><?php echo sanitizar($programa['nombre']); ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer" style="display: flex; justify-content: flex-end; gap: 10px;">
                        <a href="formularios.php" class="btn btn-secundario">Cancelar</a>
                        <button type="submit" class="btn btn-principal">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                <polyline points="7 3 7 8 15 8"></polyline>
                            </svg>
                            Crear y Continuar
                        </button>
                    </div>
                </form>
            </div>
        </main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const colorPicker = document.getElementById('colorPicker');
    const colorPreview = document.getElementById('colorPreview');
    const colorHex = document.getElementById('colorHex');
    
    if (colorPicker) {
        colorPicker.addEventListener('input', function() {
            const color = this.value;
            if (colorPreview) colorPreview.style.backgroundColor = color;
            if (colorHex) colorHex.textContent = color.toUpperCase();
        });
    }
});
</script>

<?php include '../includes/footer_admin.php'; ?>
