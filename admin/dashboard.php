<?php

require_once '../init.php';
requerirAdministrador();

define('PAGINA_ACTUAL', 'dashboard');
$tituloPagina = 'Dashboard';


$db = obtenerConexionDB();


$stmt = $db->query("SELECT COUNT(*) as total FROM formularios");
$totalFormularios = $stmt->fetch()['total'];


$stmt = $db->query("SELECT COUNT(*) as total FROM formularios WHERE estado = 'activo'");
$formulariosActivos = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM usuarios");
$totalUsuarios = $stmt->fetch()['total'];


$stmt = $db->query("SELECT COUNT(*) as total FROM respuestas_formulario");
$totalRespuestas = $stmt->fetch()['total'];

$stmt = $db->query("SELECT f.*, u.nombre as creador FROM formularios f 
                    LEFT JOIN usuarios u ON f.usuario_creador_id = u.id 
                    ORDER BY f.fecha_creacion DESC LIMIT 5");
$ultimosFormularios = $stmt->fetchAll();


$stmt = $db->query("SELECT h.*, u.nombre as usuario FROM historial_acciones h 
                    LEFT JOIN usuarios u ON h.usuario_id = u.id 
                    ORDER BY h.fecha_accion DESC LIMIT 10");
$ultimasActividades = $stmt->fetchAll();

include '../includes/header_admin.php';
include '../includes/sidebar_admin.php';
?>

        
        <main class="contenido-principal">
            <div class="contenido-header">
                <div class="contenido-titulo">
                    <h1>Dashboard</h1>
                    <p>Bienvenido al panel de administración de formularios</p>
                </div>
                <a href="crear_formulario.php" class="btn btn-principal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="16"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                    Nuevo Formulario
                </a>
            </div>

            
            <div class="estadisticas-grid">
                <div class="stat-card">
                    <div class="stat-icono morado">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h4><?php echo $totalFormularios; ?></h4>
                        <p>Formularios Totales</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icono verde">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 11 12 14 22 4"></polyline>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h4><?php echo $formulariosActivos; ?></h4>
                        <p>Formularios Activos</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icono azul">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h4><?php echo $totalUsuarios; ?></h4>
                        <p>Usuarios Registrados</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icono naranja">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h4><?php echo $totalRespuestas; ?></h4>
                        <p>Respuestas Recibidas</p>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
               
                <div class="card">
                    <div class="card-header">
                        <h3>Últimos Formularios</h3>
                        <a href="formularios.php" class="btn btn-secundario btn-pequeño">Ver todos</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($ultimosFormularios)): ?>
                            <div class="vacio">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                </svg>
                                <h3>No hay formularios</h3>
                                <p>Cree su primer formulario para comenzar</p>
                            </div>
                        <?php else: ?>
                            <div class="tabla-container">
                                <table class="tabla">
                                    <thead>
                                        <tr>
                                            <th>Nombre</th>
                                            <th>Estado</th>
                                            <th>Creador</th>
                                            <th>Fecha</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($ultimosFormularios as $form): ?>
                                        <tr>
                                            <td><strong><?php echo sanitizar($form['nombre']); ?></strong></td>
                                            <td>
                                                <span class="badge badge-<?php echo $form['estado']; ?>">
                                                    <?php echo ucfirst($form['estado']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo sanitizar($form['creador'] ?? 'Sistema'); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($form['fecha_creacion'])); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

               
                <div class="card">
                    <div class="card-header">
                        <h3>Actividad Reciente</h3>
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        <?php if (empty($ultimasActividades)): ?>
                            <p class="texto-centro" style="color: #666;">No hay actividad reciente</p>
                        <?php else: ?>
                            <?php foreach ($ultimasActividades as $actividad): ?>
                            <div style="padding: 12px 0; border-bottom: 1px solid #eee;">
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
                                    <div style="width: 32px; height: 32px; background: var(--color-detalles); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--color-principal)" stroke-width="2">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12 6 12 12 16 14"></polyline>
                                        </svg>
                                    </div>
                                    <div>
                                        <strong style="font-size: 0.9rem;"><?php echo sanitizar($actividad['usuario'] ?? 'Sistema'); ?></strong>
                                        <span style="font-size: 0.85rem; color: #666;"> - <?php echo sanitizar($actividad['accion']); ?></span>
                                    </div>
                                </div>
                                <small style="color: #999; margin-left: 42px; display: block;">
                                    <?php echo date('d/m/Y H:i', strtotime($actividad['fecha_accion'])); ?>
                                </small>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>

<?php include '../includes/footer_admin.php'; ?>
