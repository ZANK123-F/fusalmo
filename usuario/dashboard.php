<?php
/**
 * Dashboard del Usuario
 * Sistema de Formularios Dinámicos FUSALMO
 */

require_once '../init.php';
requerirAutenticacion();

// Si es admin, puede acceder a todo, pero si quiere ir a su panel de admin
if (esAdministrador() && !isset($_GET['vista_usuario'])) {
    // Los admins pueden ver la vista de usuario también
}

define('PAGINA_ACTUAL', 'dashboard');
$tituloPagina = 'Inicio';

$db = obtenerConexionDB();

// Formularios disponibles para el usuario
$stmt = $db->query("SELECT f.*, 
                    (SELECT COUNT(*) FROM secciones WHERE formulario_id = f.id) as total_secciones
                    FROM formularios f
                    WHERE f.estado = 'activo'
                    ORDER BY f.fecha_creacion DESC
                    LIMIT 6");
$formulariosDisponibles = $stmt->fetchAll();

// Mis respuestas recientes
$stmt = $db->prepare("SELECT rf.*, f.nombre as formulario_nombre
                      FROM respuestas_formulario rf
                      JOIN formularios f ON rf.formulario_id = f.id
                      WHERE rf.usuario_id = ?
                      ORDER BY rf.fecha_registro DESC
                      LIMIT 5");
$stmt->execute([$_SESSION['usuario_id']]);
$misRespuestas = $stmt->fetchAll();

// Estadísticas del usuario
$stmt = $db->prepare("SELECT COUNT(*) as total FROM respuestas_formulario WHERE usuario_id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$totalMisRespuestas = $stmt->fetch()['total'];

// Formularios creados por el usuario
$stmt = $db->prepare("SELECT COUNT(*) as total FROM formularios WHERE usuario_creador_id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$totalMisFormularios = $stmt->fetch()['total'];

$colores = ['morado', 'verde', 'azul', 'naranja', 'rosa'];

include '../includes/header_usuario.php';
include '../includes/sidebar_usuario.php';
?>

        <!-- Contenido Principal -->
        <main class="contenido-principal">
            <div class="contenido-header">
                <div class="contenido-titulo">
                    <h1>¡Hola, <?php echo sanitizar(explode(' ', $_SESSION['usuario_nombre'])[0]); ?>!</h1>
                    <p>Bienvenido al sistema de formularios</p>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="estadisticas-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                <div class="stat-card">
                    <div class="stat-icono morado">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="12" y1="18" x2="12" y2="12"></line>
                            <line x1="9" y1="15" x2="15" y2="15"></line>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h4><?php echo $totalMisFormularios; ?></h4>
                        <p>Formularios creados</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icono verde">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="9 11 12 14 22 4"></polyline>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h4><?php echo $totalMisRespuestas; ?></h4>
                        <p>Formularios completados</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icono azul">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h4><?php echo count($formulariosDisponibles); ?></h4>
                        <p>Disponibles para responder</p>
                    </div>
                </div>
            </div>

            <!-- Formularios disponibles -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3>Formularios Disponibles</h3>
                    <a href="formularios_disponibles.php" class="btn btn-secundario btn-pequeño">Ver todos</a>
                </div>
                <div class="card-body">
                    <?php if (empty($formulariosDisponibles)): ?>
                        <div class="vacio" style="padding: 40px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                            </svg>
                            <h3>No hay formularios disponibles</h3>
                            <p>Los formularios activos aparecerán aquí</p>
                        </div>
                    <?php else: ?>
                        <div class="formularios-grid">
                            <?php foreach ($formulariosDisponibles as $index => $form): ?>
                            <a href="responder_formulario.php?id=<?php echo $form['id']; ?>" class="formulario-card">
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
                                    <div class="formulario-card-meta">
                                        <span class="badge badge-activo">Disponible</span>
                                        <span><?php echo $form['total_secciones']; ?> secciones</span>
                                    </div>
                                </div>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Mis respuestas recientes -->
            <div class="card">
                <div class="card-header">
                    <h3>Mis Respuestas Recientes</h3>
                    <a href="mis_respuestas.php" class="btn btn-secundario btn-pequeño">Ver todas</a>
                </div>
                <div class="card-body">
                    <?php if (empty($misRespuestas)): ?>
                        <p style="text-align: center; color: #666; padding: 30px;">
                            Aún no has completado ningún formulario
                        </p>
                    <?php else: ?>
                        <div class="tabla-container">
                            <table class="tabla">
                                <thead>
                                    <tr>
                                        <th>Formulario</th>
                                        <th>Fecha</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($misRespuestas as $resp): ?>
                                    <tr>
                                        <td><strong><?php echo sanitizar($resp['formulario_nombre']); ?></strong></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($resp['fecha_registro'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>

<?php include '../includes/footer_admin.php'; ?>
