<?php
/**
 * Mis Respuestas - Historial de formularios completados
 * Sistema de Formularios Dinámicos FUSALMO
 */

require_once '../init.php';
requerirAutenticacion();

define('PAGINA_ACTUAL', 'mis_respuestas');
$tituloPagina = 'Mis Respuestas';

$db = obtenerConexionDB();

// Paginación
$porPagina = 10;
$paginaActual = isset($_GET['pagina']) ? max(1, (int)$_GET['pagina']) : 1;
$offset = ($paginaActual - 1) * $porPagina;

// Total de respuestas
$stmt = $db->prepare("SELECT COUNT(*) FROM respuestas_formulario WHERE usuario_id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$totalRespuestas = $stmt->fetchColumn();
$totalPaginas = ceil($totalRespuestas / $porPagina);

// Obtener mis respuestas con información del formulario
$stmt = $db->prepare("SELECT rf.*, f.nombre as formulario_nombre, f.descripcion as formulario_descripcion,
                      (SELECT COUNT(*) FROM respuestas_detalle WHERE respuesta_formulario_id = rf.id) as total_respuestas
                      FROM respuestas_formulario rf
                      JOIN formularios f ON rf.formulario_id = f.id
                      WHERE rf.usuario_id = ?
                      ORDER BY rf.fecha_registro DESC
                      LIMIT ? OFFSET ?");
$stmt->execute([$_SESSION['usuario_id'], $porPagina, $offset]);
$respuestas = $stmt->fetchAll();

include '../includes/header_usuario.php';
include '../includes/sidebar_usuario.php';
?>

        <!-- Contenido Principal -->
        <main class="contenido-principal">
            <div class="contenido-header">
                <div class="contenido-titulo">
                    <h1>Mis Respuestas</h1>
                    <p>Historial de formularios que has completado</p>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <?php if (empty($respuestas)): ?>
                        <div class="vacio" style="padding: 80px 20px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                            <h3>No has completado ningún formulario</h3>
                            <p>Tus respuestas a formularios aparecerán aquí</p>
                            <a href="formularios.php" class="btn btn-primario" style="margin-top: 20px;">
                                Ver formularios disponibles
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="tabla-container">
                            <table class="tabla">
                                <thead>
                                    <tr>
                                        <th>Formulario</th>
                                        <th>Fecha de envío</th>
                                        <th>Respuestas</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($respuestas as $resp): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo sanitizar($resp['formulario_nombre']); ?></strong>
                                            <?php if (!empty($resp['formulario_descripcion'])): ?>
                                                <br><small style="color: #666;"><?php echo sanitizar(substr($resp['formulario_descripcion'], 0, 50)); ?>...</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div style="display: flex; flex-direction: column;">
                                                <span><?php echo date('d/m/Y', strtotime($resp['fecha_registro'])); ?></span>
                                                <small style="color: #666;"><?php echo date('H:i', strtotime($resp['fecha_registro'])); ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-activo"><?php echo $resp['total_respuestas']; ?> campos</span>
                                        </td>
                                        <td>
                                            <div class="acciones-tabla">
                                                <button type="button" class="btn-icono" title="Ver detalle" 
                                                        onclick="verDetalle(<?php echo $resp['id']; ?>)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                        <circle cx="12" cy="12" r="3"></circle>
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Paginación -->
                        <?php if ($totalPaginas > 1): ?>
                        <div class="paginacion">
                            <?php if ($paginaActual > 1): ?>
                                <a href="?pagina=<?php echo $paginaActual - 1; ?>" class="btn btn-secundario btn-pequeño">
                                    ← Anterior
                                </a>
                            <?php endif; ?>
                            
                            <span class="paginacion-info">
                                Página <?php echo $paginaActual; ?> de <?php echo $totalPaginas; ?>
                            </span>
                            
                            <?php if ($paginaActual < $totalPaginas): ?>
                                <a href="?pagina=<?php echo $paginaActual + 1; ?>" class="btn btn-secundario btn-pequeño">
                                    Siguiente →
                                </a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>

<!-- Modal Ver Detalle -->
<div class="modal-overlay" id="modalDetalle">
    <div class="modal" style="max-width: 700px;">
        <div class="modal-header">
            <h3>Detalle de Respuesta</h3>
            <button type="button" class="modal-close" onclick="cerrarModal('modalDetalle')">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <div class="modal-body" id="detalleContenido">
            <div class="cargando">
                <div class="spinner"></div>
                <p>Cargando detalle...</p>
            </div>
        </div>
    </div>
</div>

<script>
async function verDetalle(respuestaId) {
    const modal = document.getElementById('modalDetalle');
    const contenido = document.getElementById('detalleContenido');
    
    modal.classList.add('activo');
    contenido.innerHTML = `
        <div class="cargando">
            <div class="spinner"></div>
            <p>Cargando detalle...</p>
        </div>
    `;
    
    try {
        const response = await fetch('ajax_mis_respuestas.php?accion=detalle&id=' + respuestaId);
        const data = await response.json();
        
        if (data.exito) {
            let html = '<div class="detalle-respuesta">';
            
            data.respuestas.forEach(item => {
                html += `
                    <div class="detalle-item" style="padding: 15px 0; border-bottom: 1px solid #eee;">
                        <div style="font-weight: 600; color: #333; margin-bottom: 5px;">
                            ${item.pregunta}
                        </div>
                        <div style="color: #666;">
                            ${formatearValor(item.valor, item.tipo)}
                        </div>
                    </div>
                `;
            });
            
            html += '</div>';
            contenido.innerHTML = html;
        } else {
            contenido.innerHTML = '<p style="text-align: center; color: #dc3545;">Error al cargar el detalle</p>';
        }
    } catch (error) {
        contenido.innerHTML = '<p style="text-align: center; color: #dc3545;">Error de conexión</p>';
    }
}

function formatearValor(valor, tipo) {
    if (!valor) return '<em style="color: #999;">Sin respuesta</em>';
    
    if (tipo === 'imagen' && valor.startsWith('data:image')) {
        return `<img src="${valor}" style="max-width: 200px; border-radius: 8px; margin-top: 10px;">`;
    }
    
    if (tipo === 'casilla_verificacion') {
        try {
            const valores = JSON.parse(valor);
            return valores.map(v => `<span class="badge badge-activo" style="margin-right: 5px;">${v}</span>`).join('');
        } catch (e) {
            return valor;
        }
    }
    
    return valor;
}

function cerrarModal(id) {
    document.getElementById(id).classList.remove('activo');
}

// Cerrar modal al hacer clic fuera
document.querySelectorAll('.modal-overlay').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.remove('activo');
        }
    });
});
</script>

<?php include '../includes/footer_admin.php'; ?>
