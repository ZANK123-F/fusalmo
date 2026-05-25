<?php


require_once '../init.php';
requerirAdministrador();

define('PAGINA_ACTUAL', 'historial');
$tituloPagina = 'Historial de Acciones';

$db = obtenerConexionDB();


$porPagina = 20;
$pagina = max(1, intval($_GET['pagina'] ?? 1));
$offset = ($pagina - 1) * $porPagina;

$stmt = $db->query("SELECT COUNT(*) as total FROM historial_acciones");
$totalRegistros = $stmt->fetch()['total'];
$totalPaginas = ceil($totalRegistros / $porPagina);

$stmt = $db->prepare("SELECT h.*, u.nombre as usuario_nombre 
                      FROM historial_acciones h
                      LEFT JOIN usuarios u ON h.usuario_id = u.id
                      ORDER BY h.fecha_accion DESC
                      LIMIT ? OFFSET ?");
$stmt->execute([$porPagina, $offset]);
$historial = $stmt->fetchAll();

include '../includes/header_admin.php';
include '../includes/sidebar_admin.php';
?>

        
        <main class="contenido-principal">
            <div class="contenido-header">
                <div class="contenido-titulo">
                    <h1>Historial de Acciones</h1>
                    <p>Registro de todas las acciones realizadas en el sistema</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3>Registro de Actividad</h3>
                    <span style="color: #666;"><?php echo $totalRegistros; ?> acciones registradas</span>
                </div>
                <div class="card-body">
                    <?php if (empty($historial)): ?>
                        <div class="vacio">
                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <h3>Sin historial</h3>
                            <p>No hay acciones registradas</p>
                        </div>
                    <?php else: ?>
                        <div class="tabla-container">
                            <table class="tabla">
                                <thead>
                                    <tr>
                                        <th>Fecha/Hora</th>
                                        <th>Usuario</th>
                                        <th>Acción</th>
                                        <th>Tabla</th>
                                        <th>Descripción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($historial as $item): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo date('d/m/Y', strtotime($item['fecha_accion'])); ?></strong><br>
                                            <small style="color: #666;"><?php echo date('H:i:s', strtotime($item['fecha_accion'])); ?></small>
                                        </td>
                                        <td><?php echo sanitizar($item['usuario_nombre'] ?? 'Sistema'); ?></td>
                                        <td>
                                            <span class="badge badge-admin"><?php echo sanitizar($item['accion']); ?></span>
                                        </td>
                                        <td><?php echo sanitizar($item['tabla_afectada'] ?? '-'); ?></td>
                                        <td><?php echo sanitizar($item['descripcion'] ?? '-'); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if ($totalPaginas > 1): ?>
                        <div class="paginacion">
                            <?php if ($pagina > 1): ?>
                            <a href="?pagina=<?php echo $pagina - 1; ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="15 18 9 12 15 6"></polyline>
                                </svg>
                            </a>
                            <?php endif; ?>
                            
                            <?php for ($i = max(1, $pagina - 2); $i <= min($totalPaginas, $pagina + 2); $i++): ?>
                            <a href="?pagina=<?php echo $i; ?>" class="<?php echo $i === $pagina ? 'activo' : ''; ?>" 
                               <?php if ($i === $pagina): ?>style="background: var(--color-principal); color: white;"<?php endif; ?>>
                                <?php echo $i; ?>
                            </a>
                            <?php endfor; ?>
                            
                            <?php if ($pagina < $totalPaginas): ?>
                            <a href="?pagina=<?php echo $pagina + 1; ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="9 18 15 12 9 6"></polyline>
                                </svg>
                            </a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>

<?php include '../includes/footer_admin.php'; ?>
