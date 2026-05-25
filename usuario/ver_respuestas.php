<?php
/**
 * Ver Respuestas de Formularios - Usuario
 * Sistema de Formularios Dinámicos FUSALMO
 */

require_once '../init.php';
requerirAutenticacion();

define('PAGINA_ACTUAL', 'ver_respuestas');
$tituloPagina = 'Respuestas';

$db = obtenerConexionDB();

// Obtener formularios creados por el usuario con respuestas
$stmt = $db->prepare("SELECT f.*, 
                    (SELECT COUNT(*) FROM respuestas_formulario WHERE formulario_id = f.id) as total_respuestas
                    FROM formularios f
                    WHERE f.usuario_creador_id = ?
                    ORDER BY f.nombre");
$stmt->execute([$_SESSION['usuario_id']]);
$formularios = $stmt->fetchAll();

// Si se selecciona un formulario
$formularioSeleccionado = intval($_GET['formulario'] ?? 0);
$respuestas = [];
$preguntas = [];

if ($formularioSeleccionado > 0) {
    // Obtener preguntas del formulario
    $stmt = $db->prepare("SELECT p.*, s.nombre as seccion_nombre 
                          FROM preguntas p 
                          JOIN secciones s ON p.seccion_id = s.id 
                          WHERE s.formulario_id = ? 
                          ORDER BY s.orden, p.orden");
    $stmt->execute([$formularioSeleccionado]);
    $preguntas = $stmt->fetchAll();
    
    // Obtener respuestas
    $stmt = $db->prepare("SELECT rf.*, u.nombre as usuario_nombre, p.nombre as programa_nombre
                          FROM respuestas_formulario rf
                          LEFT JOIN usuarios u ON rf.usuario_id = u.id
                          LEFT JOIN programas p ON rf.programa_id = p.id
                          WHERE rf.formulario_id = ?
                          ORDER BY rf.fecha_registro DESC");
    $stmt->execute([$formularioSeleccionado]);
    $respuestas = $stmt->fetchAll();
}

include '../includes/header_usuario.php';
include '../includes/sidebar_usuario.php';
?>

        <!-- Contenido Principal -->
        <main class="contenido-principal">
            <div class="contenido-header">
                <div class="contenido-titulo">
                    <h1>Respuestas de Mis Formularios</h1>
                    <p>Visualiza las respuestas recibidas</p>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <div class="form-grupo" style="margin-bottom: 0;">
                        <label>Seleccione un formulario:</label>
                        <select class="form-control" onchange="window.location.href='?formulario=' + this.value">
                            <option value="">-- Seleccione --</option>
                            <?php foreach ($formularios as $form): ?>
                            <option value="<?php echo $form['id']; ?>" <?php echo $formularioSeleccionado == $form['id'] ? 'selected' : ''; ?>>
                                <?php echo sanitizar($form['nombre']); ?> (<?php echo $form['total_respuestas']; ?> respuestas)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <?php if ($formularioSeleccionado > 0): ?>
                <?php if (empty($respuestas)): ?>
                    <div class="card">
                        <div class="card-body">
                            <div class="vacio">
                                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                                <h3>Sin respuestas</h3>
                                <p>Este formulario aún no tiene respuestas</p>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card">
                        <div class="card-header">
                            <h3><?php echo count($respuestas); ?> respuestas</h3>
                            <button onclick="exportarCSV()" class="btn btn-secundario btn-pequeño">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                                Exportar CSV
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="tabla-container">
                                <table class="tabla" id="tablaRespuestas">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Usuario</th>
                                            <th>Programa</th>
                                            <th>Fecha</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($respuestas as $index => $resp): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td><?php echo sanitizar($resp['usuario_nombre'] ?? 'Anónimo'); ?></td>
                                            <td><?php echo sanitizar($resp['programa_nombre'] ?? '-'); ?></td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($resp['fecha_registro'])); ?></td>
                                            <td>
                                                <button class="btn-accion ver" onclick="verRespuesta(<?php echo $resp['id']; ?>)" title="Ver detalles">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                        <circle cx="12" cy="12" r="3"></circle>
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </main>

        <!-- Modal Ver Respuesta -->
        <div id="modalRespuesta" class="modal-overlay">
            <div class="modal" style="max-width: 700px;">
                <div class="modal-header">
                    <h3>Detalle de Respuesta</h3>
                    <button class="modal-cerrar" onclick="cerrarModal('modalRespuesta')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <div class="modal-body" id="contenidoRespuesta">
                    <p>Cargando...</p>
                </div>
            </div>
        </div>

        <script>
            async function verRespuesta(respuestaId) {
                document.getElementById('contenidoRespuesta').innerHTML = '<p>Cargando...</p>';
                abrirModal('modalRespuesta');
                
                try {
                    const response = await fetch(`ajax_respuestas.php?id=${respuestaId}`);
                    const data = await response.json();
                    
                    if (data.exito) {
                        let html = '';
                        data.datos.forEach(item => {
                            html += `
                                <div style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                                    <strong style="color: var(--color-principal);">${item.pregunta}</strong>
                                    <p style="margin-top: 5px;">${item.respuesta || '<em style="color: #999;">Sin respuesta</em>'}</p>
                                </div>
                            `;
                        });
                        document.getElementById('contenidoRespuesta').innerHTML = html || '<p>No hay detalles disponibles</p>';
                    }
                } catch (error) {
                    document.getElementById('contenidoRespuesta').innerHTML = '<p>Error al cargar los datos</p>';
                }
            }

            function exportarCSV() {
                const tabla = document.getElementById('tablaRespuestas');
                let csv = [];
                
                // Headers
                const headers = [];
                tabla.querySelectorAll('thead th').forEach(th => {
                    headers.push(th.textContent.trim());
                });
                csv.push(headers.join(','));
                
                // Rows
                tabla.querySelectorAll('tbody tr').forEach(tr => {
                    const row = [];
                    tr.querySelectorAll('td').forEach((td, index) => {
                        if (index < headers.length - 1) { // Excluir columna de acciones
                            row.push('"' + td.textContent.trim().replace(/"/g, '""') + '"');
                        }
                    });
                    csv.push(row.join(','));
                });
                
                const csvContent = csv.join('\n');
                const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = 'respuestas_<?php echo date('Y-m-d'); ?>.csv';
                link.click();
            }
        </script>

<?php include '../includes/footer_admin.php'; ?>
