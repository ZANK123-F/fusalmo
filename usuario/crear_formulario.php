<?php
/**
 * Crear Formulario - Usuario
 * Sistema de Formularios Dinámicos FUSALMO
 */

require_once '../init.php';
requerirAutenticacion();

define('PAGINA_ACTUAL', 'crear_formulario');
$tituloPagina = 'Crear Formulario';

$db = obtenerConexionDB();

// Obtener programas disponibles
$stmt = $db->query("SELECT * FROM programas WHERE estado = 'activo' ORDER BY nombre");
$programas = $stmt->fetchAll();

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $color = trim($_POST['color'] ?? '#673AB7');
    $programasSeleccionados = $_POST['programas'] ?? [];
    
    if (empty($nombre)) {
        $error = 'El nombre del formulario es obligatorio';
    } else {
        try {
            $db->beginTransaction();
            
            // Crear formulario
            $stmt = $db->prepare("INSERT INTO formularios (nombre, descripcion, estado, color, usuario_creador_id, fecha_creacion) VALUES (?, ?, 'borrador', ?, ?, NOW())");
            $stmt->execute([$nombre, $descripcion, $color, $_SESSION['usuario_id']]);
            $formularioId = $db->lastInsertId();
            
            // Asociar programas
            if (!empty($programasSeleccionados)) {
                $stmtProg = $db->prepare("INSERT INTO formularios_programas (formulario_id, programa_id) VALUES (?, ?)");
                foreach ($programasSeleccionados as $progId) {
                    $stmtProg->execute([$formularioId, $progId]);
                }
            }
            
            // Crear sección inicial
            $stmt = $db->prepare("INSERT INTO secciones (formulario_id, nombre, descripcion, orden, estado) VALUES (?, 'Sección 1', 'Descripción de la sección', 1, 'activo')");
            $stmt->execute([$formularioId]);
            $seccionId = $db->lastInsertId();

            // Crear pregunta de programa por defecto (si hay programas)
            if (!empty($programas)) {
                $opcionesPrograma = array_map(function($p) { return $p['nombre']; }, $programas);
                $stmt = $db->prepare("INSERT INTO preguntas (seccion_id, texto_pregunta, tipo_campo, opciones_respuesta, es_obligatoria, orden) VALUES (?, '¿A qué programa pertenece?', 'seleccion', ?, 0, 1)");
                $stmt->execute([$seccionId, json_encode($opcionesPrograma)]);
            }
            
            registrarAccion('crear_formulario', 'formularios', $formularioId, 'Creó formulario: ' . $nombre);
            
            $db->commit();
            
            header("Location: editar_formulario.php?id=" . $formularioId);
            exit;
            
        } catch (Exception $e) {
            $db->rollBack();
            $error = 'Error al crear el formulario: ' . $e->getMessage();
        }
    }
}

include '../includes/header_usuario.php';
include '../includes/sidebar_usuario.php';
?>

        <main class="contenido-principal">
            <div class="contenido-header">
                <div class="contenido-titulo">
                    <h1>Crear Nuevo Formulario</h1>
                    <p>Configura la información básica de tu formulario</p>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alerta alerta-error" style="margin-bottom: 20px;"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" class="formulario">
                        <div class="form-grupo">
                            <label for="nombre">Nombre del Formulario <span class="requerido">*</span></label>
                            <input type="text" id="nombre" name="nombre" class="form-control" 
                                   value="<?php echo sanitizar($_POST['nombre'] ?? ''); ?>" 
                                   placeholder="Ej: Encuesta de Satisfacción" required>
                        </div>
                        
                        <div class="form-grupo">
                            <label for="descripcion">Descripción</label>
                            <textarea id="descripcion" name="descripcion" class="form-control" rows="3"
                                      placeholder="Describe brevemente el propósito del formulario"><?php echo sanitizar($_POST['descripcion'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-grupo">
                            <label>Color del Encabezado</label>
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
                        
                        <?php if (!empty($programas)): ?>
                        <div class="form-grupo">
                            <label>Programas Asociados</label>
                            <p style="color: #666; font-size: 0.9rem; margin-bottom: 10px;">
                                Selecciona los programas a los que aplica este formulario
                            </p>
                            <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                                <?php foreach ($programas as $prog): ?>
                                <label style="display: flex; align-items: center; gap: 8px; padding: 10px 15px; border: 1px solid #ddd; border-radius: 8px; cursor: pointer;">
                                    <input type="checkbox" name="programas[]" value="<?php echo $prog['id']; ?>">
                                    <?php echo sanitizar($prog['nombre']); ?>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="form-acciones">
                            <a href="gestion_formularios.php" class="btn btn-secundario">Cancelar</a>
                            <button type="submit" class="btn btn-primario">
                                Crear y Continuar
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php include '../includes/footer_admin.php'; ?>
