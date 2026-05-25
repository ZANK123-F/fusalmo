<?php
/**
 * Listado de Formularios Disponibles para el Usuario
 * Sistema de Formularios Dinámicos FUSALMO
 */

require_once '../init.php';
requerirAutenticacion();

define('PAGINA_ACTUAL', 'formularios_disponibles');
$tituloPagina = 'Formularios Disponibles';

$db = obtenerConexionDB();

// Obtener formularios activos con información de secciones y preguntas
$stmt = $db->query("SELECT f.*, 
                    (SELECT COUNT(*) FROM secciones WHERE formulario_id = f.id AND estado = 'activo') as total_secciones,
                    (SELECT COUNT(*) FROM preguntas p 
                     JOIN secciones s ON p.seccion_id = s.id 
                     WHERE s.formulario_id = f.id AND p.estado = 'activo') as total_preguntas
                    FROM formularios f
                    WHERE f.estado = 'activo'
                    ORDER BY f.fecha_creacion DESC");
$formularios = $stmt->fetchAll();

// Verificar si el usuario ya respondió cada formulario
function yaRespondio($db, $formularioId, $usuarioId) {
    $stmt = $db->prepare("SELECT COUNT(*) FROM respuestas_formulario WHERE formulario_id = ? AND usuario_id = ?");
    $stmt->execute([$formularioId, $usuarioId]);
    return $stmt->fetchColumn() > 0;
}

$colores = ['morado', 'verde', 'azul', 'naranja', 'rosa'];

include '../includes/header_usuario.php';
include '../includes/sidebar_usuario.php';
?>

        <!-- Contenido Principal -->
        <main class="contenido-principal">
            <div class="contenido-header">
                <div class="contenido-titulo">
                    <h1>Formularios Disponibles</h1>
                    <p>Selecciona un formulario para responder</p>
                </div>
            </div>

            <?php if (empty($formularios)): ?>
                <div class="card">
                    <div class="card-body">
                        <div class="vacio" style="padding: 80px 20px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="12" y1="18" x2="12" y2="12"></line>
                                <line x1="9" y1="15" x2="15" y2="15"></line>
                            </svg>
                            <h3>No hay formularios disponibles</h3>
                            <p>Los formularios publicados por el administrador aparecerán aquí</p>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="formularios-grid">
                    <?php foreach ($formularios as $index => $form): 
                        $respondido = yaRespondio($db, $form['id'], $_SESSION['usuario_id']);
                    ?>
                    <div class="formulario-card">
                        <div class="formulario-card-header <?php echo $colores[$index % count($colores)]; ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                        </div>
                        <div class="formulario-card-body">
                            <h4><?php echo sanitizar($form['nombre']); ?></h4>
                            <p><?php echo sanitizar($form['descripcion'] ?? 'Sin descripción'); ?></p>
                            <div class="formulario-card-meta" style="margin-bottom: 15px;">
                                <span><strong><?php echo $form['total_secciones']; ?></strong> secciones</span>
                                <span><strong><?php echo $form['total_preguntas']; ?></strong> preguntas</span>
                            </div>
                            <?php if ($respondido): ?>
                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <span class="badge badge-inactivo">Ya respondido</span>
                                    <a href="responder_formulario.php?id=<?php echo $form['id']; ?>" class="btn btn-secundario btn-pequeño">
                                        Responder de nuevo
                                    </a>
                                </div>
                            <?php else: ?>
                                <a href="responder_formulario.php?id=<?php echo $form['id']; ?>" class="btn btn-primario" style="width: 100%;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                    Responder formulario
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>

<?php include '../includes/footer_admin.php'; ?>
