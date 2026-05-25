<?php


require_once '../init.php';
requerirAdministrador();

define('PAGINA_ACTUAL', 'formularios');
$tituloPagina = 'Formularios';

$db = obtenerConexionDB();
$mensaje = '';
$tipoMensaje = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
    $id = intval($_POST['id'] ?? 0);
    if ($id > 0) {
        $stmt = $db->prepare("SELECT nombre FROM formularios WHERE id = ?");
        $stmt->execute([$id]);
        $form = $stmt->fetch();

        $stmt = $db->prepare("DELETE FROM formularios WHERE id = ?");
        if ($stmt->execute([$id])) {
            registrarAccion('Eliminar formulario', 'formularios', $id, "Formulario eliminado: " . $form['nombre']);
            $mensaje = 'Formulario eliminado exitosamente.';
            $tipoMensaje = 'success';
        } else {
            $mensaje = 'Error al eliminar el formulario.';
            $tipoMensaje = 'error';
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_estado'])) {
    $id = intval($_POST['id'] ?? 0);
    $nuevoEstado = sanitizar($_POST['nuevo_estado'] ?? '');
    
    if ($id > 0 && in_array($nuevoEstado, ['borrador', 'activo', 'inactivo'])) {
        $stmt = $db->prepare("UPDATE formularios SET estado = ? WHERE id = ?");
        if ($stmt->execute([$nuevoEstado, $id])) {
            registrarAccion('Cambiar estado formulario', 'formularios', $id, "Estado cambiado a: $nuevoEstado");
            $mensaje = 'Estado actualizado exitosamente.';
            $tipoMensaje = 'success';
        }
    }
}


$stmt = $db->query("SELECT f.*, u.nombre as creador,
                    (SELECT COUNT(*) FROM secciones WHERE formulario_id = f.id) as total_secciones,
                    (SELECT COUNT(*) FROM respuestas_formulario WHERE formulario_id = f.id) as total_respuestas
                    FROM formularios f
                    LEFT JOIN usuarios u ON f.usuario_creador_id = u.id
                    ORDER BY f.fecha_creacion DESC");
$formularios = $stmt->fetchAll();

$colores = ['morado', 'verde', 'azul', 'naranja', 'rosa'];

include '../includes/header_admin.php';
include '../includes/sidebar_admin.php';
?>

      
        <main class="contenido-principal">
            <div class="contenido-header">
                <div class="contenido-titulo">
                    <h1>Formularios</h1>
                    <p>Gestione todos los formularios del sistema</p>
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

            <?php if (empty($formularios)): ?>
                <div class="card">
                    <div class="card-body">
                        <div class="vacio">
                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                            <h3>No hay formularios</h3>
                            <p>Cree su primer formulario para comenzar a recolectar información</p>
                            <a href="crear_formulario.php" class="btn btn-principal mt-2">Crear Formulario</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="formularios-grid">
                    <?php foreach ($formularios as $index => $form): ?>
                    <div class="formulario-card">
                        <div class="formulario-card-header <?php echo $colores[$index % count($colores)]; ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
                                <span class="badge badge-<?php echo $form['estado']; ?>">
                                    <?php echo ucfirst($form['estado']); ?>
                                </span>
                                <span><?php echo $form['total_secciones']; ?> secciones</span>
                            </div>
                            <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee; display: flex; gap: 8px;">
                                <a href="editar_formulario.php?id=<?php echo $form['id']; ?>" class="btn btn-secundario btn-pequeño" style="flex: 1;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                    Editar
                                </a>
                                <a href="vista_previa.php?id=<?php echo $form['id']; ?>" class="btn btn-contorno btn-pequeño" style="flex: 1;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    Ver
                                </a>
                                <form method="POST" style="display: inline;" onsubmit="return confirmarEliminar('¿Está seguro de eliminar este formulario?')">
                                    <input type="hidden" name="eliminar" value="1">
                                    <input type="hidden" name="id" value="<?php echo $form['id']; ?>">
                                    <button type="submit" class="btn btn-peligro btn-pequeño">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>

<?php include '../includes/footer_admin.php'; ?>
