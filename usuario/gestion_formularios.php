<?php
/**
 * Gestión de Formularios del Usuario (empleado)
 * Sistema de Formularios Dinámicos FUSALMO
 */

require_once '../init.php';
requerirAutenticacion();

define('PAGINA_ACTUAL', 'gestion_formularios');
$tituloPagina = 'Mis Formularios';

$db = obtenerConexionDB();

// Obtener formularios creados por el usuario actual
$stmt = $db->prepare("SELECT f.*, 
                      (SELECT COUNT(*) FROM secciones WHERE formulario_id = f.id) as total_secciones,
                      (SELECT COUNT(*) FROM respuestas_formulario WHERE formulario_id = f.id) as total_respuestas
                      FROM formularios f 
                      WHERE f.usuario_creador_id = ?
                      ORDER BY f.fecha_creacion DESC");
$stmt->execute([$_SESSION['usuario_id']]);
$formularios = $stmt->fetchAll();

$colores = ['morado', 'verde', 'azul', 'naranja', 'rosa'];

include '../includes/header_usuario.php';
include '../includes/sidebar_usuario.php';
?>

        <main class="contenido-principal">
            <div class="contenido-header">
                <div class="contenido-titulo">
                    <h1>Mis Formularios</h1>
                    <p>Gestiona los formularios que has creado</p>
                </div>
                <a href="crear_formulario.php" class="btn btn-primario">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="16"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                    Nuevo Formulario
                </a>
            </div>

            <?php if (empty($formularios)): ?>
                <div class="card">
                    <div class="card-body">
                        <div class="vacio" style="padding: 80px 20px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                            </svg>
                            <h3>No tienes formularios creados</h3>
                            <p>Crea tu primer formulario para comenzar</p>
                            <a href="crear_formulario.php" class="btn btn-primario" style="margin-top: 20px;">
                                Crear mi primer formulario
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="formularios-grid">
                    <?php foreach ($formularios as $index => $form): ?>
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
                                <span class="badge badge-<?php echo $form['estado'] === 'activo' ? 'activo' : 'inactivo'; ?>">
                                    <?php echo ucfirst($form['estado']); ?>
                                </span>
                                <span><?php echo $form['total_respuestas']; ?> respuestas</span>
                            </div>
                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                <a href="editar_formulario.php?id=<?php echo $form['id']; ?>" class="btn btn-secundario btn-pequeño">
                                    Editar
                                </a>
                                <a href="vista_previa.php?id=<?php echo $form['id']; ?>" class="btn btn-secundario btn-pequeño">
                                    Vista Previa
                                </a>
                                <?php if ($form['total_respuestas'] > 0): ?>
                                <a href="ver_respuestas.php?id=<?php echo $form['id']; ?>" class="btn btn-secundario btn-pequeño">
                                    Respuestas
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php include '../includes/footer_admin.php'; ?>
