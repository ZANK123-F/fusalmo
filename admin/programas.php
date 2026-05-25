<?php


require_once '../init.php';
requerirAdministrador();

define('PAGINA_ACTUAL', 'programas');
$tituloPagina = 'Gestión de Programas';

$db = obtenerConexionDB();
$mensaje = '';
$tipoMensaje = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'crear') {
        $nombre = sanitizar($_POST['nombre'] ?? '');
        $descripcion = sanitizar($_POST['descripcion'] ?? '');
        $estado = sanitizar($_POST['estado'] ?? 'activo');

        if (empty($nombre)) {
            $mensaje = 'El nombre del programa es obligatorio.';
            $tipoMensaje = 'error';
        } else {
            $stmt = $db->prepare("INSERT INTO programas (nombre, descripcion, estado) VALUES (?, ?, ?)");
            if ($stmt->execute([$nombre, $descripcion, $estado])) {
                registrarAccion('Crear programa', 'programas', $db->lastInsertId(), "Programa creado: $nombre");
                $mensaje = 'Programa creado exitosamente.';
                $tipoMensaje = 'success';
            } else {
                $mensaje = 'Error al crear el programa.';
                $tipoMensaje = 'error';
            }
        }
    }

    if ($accion === 'editar') {
        $id = intval($_POST['id'] ?? 0);
        $nombre = sanitizar($_POST['nombre'] ?? '');
        $descripcion = sanitizar($_POST['descripcion'] ?? '');
        $estado = sanitizar($_POST['estado'] ?? 'activo');

        if ($id > 0 && !empty($nombre)) {
            $stmt = $db->prepare("UPDATE programas SET nombre = ?, descripcion = ?, estado = ? WHERE id = ?");
            if ($stmt->execute([$nombre, $descripcion, $estado, $id])) {
                registrarAccion('Editar programa', 'programas', $id, "Programa editado: $nombre");
                $mensaje = 'Programa actualizado exitosamente.';
                $tipoMensaje = 'success';
            } else {
                $mensaje = 'Error al actualizar el programa.';
                $tipoMensaje = 'error';
            }
        }
    }

    if ($accion === 'eliminar') {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $db->prepare("SELECT nombre FROM programas WHERE id = ?");
            $stmt->execute([$id]);
            $programa = $stmt->fetch();

            $stmt = $db->prepare("DELETE FROM programas WHERE id = ?");
            if ($stmt->execute([$id])) {
                registrarAccion('Eliminar programa', 'programas', $id, "Programa eliminado: " . $programa['nombre']);
                $mensaje = 'Programa eliminado exitosamente.';
                $tipoMensaje = 'success';
            } else {
                $mensaje = 'Error al eliminar el programa.';
                $tipoMensaje = 'error';
            }
        }
    }
}


$stmt = $db->query("SELECT * FROM programas ORDER BY fecha_creacion DESC");
$programas = $stmt->fetchAll();

include '../includes/header_admin.php';
include '../includes/sidebar_admin.php';
?>

      
        <main class="contenido-principal">
            <div class="contenido-header">
                <div class="contenido-titulo">
                    <h1>Gestión de Programas</h1>
                    <p>Administre los programas institucionales</p>
                </div>
                <button onclick="abrirModal('modalCrear')" class="btn btn-principal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="16"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                    Nuevo Programa
                </button>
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

            <div class="card">
                <div class="card-header">
                    <h3>Lista de Programas</h3>
                    <span style="color: #666;"><?php echo count($programas); ?> programas registrados</span>
                </div>
                <div class="card-body">
                    <?php if (empty($programas)): ?>
                        <div class="vacio">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                            </svg>
                            <h3>No hay programas</h3>
                            <p>Cree el primer programa institucional</p>
                        </div>
                    <?php else: ?>
                        <div class="tabla-container">
                            <table class="tabla">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Descripción</th>
                                        <th>Estado</th>
                                        <th>Fecha Creación</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($programas as $programa): ?>
                                    <tr>
                                        <td><?php echo $programa['id']; ?></td>
                                        <td><strong><?php echo sanitizar($programa['nombre']); ?></strong></td>
                                        <td><?php echo sanitizar($programa['descripcion'] ?? '-'); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $programa['estado']; ?>">
                                                <?php echo ucfirst($programa['estado']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($programa['fecha_creacion'])); ?></td>
                                        <td>
                                            <div class="acciones-btn">
                                                <button class="btn-accion editar" onclick="editarPrograma(<?php echo htmlspecialchars(json_encode($programa)); ?>)" title="Editar">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                    </svg>
                                                </button>
                                                <form method="POST" style="display: inline;" onsubmit="return confirmarEliminar('¿Está seguro de eliminar este programa?')">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id" value="<?php echo $programa['id']; ?>">
                                                    <button type="submit" class="btn-accion eliminar" title="Eliminar">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <polyline points="3 6 5 6 21 6"></polyline>
                                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>

       
        <div id="modalCrear" class="modal-overlay">
            <div class="modal">
                <div class="modal-header">
                    <h3>Nuevo Programa</h3>
                    <button class="modal-cerrar" onclick="cerrarModal('modalCrear')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <form method="POST">
                    <input type="hidden" name="accion" value="crear">
                    <div class="modal-body">
                        <div class="form-grupo">
                            <label>Nombre del programa <span class="requerido">*</span></label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="form-grupo">
                            <label>Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="form-grupo">
                            <label>Estado</label>
                            <select name="estado" class="form-control">
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secundario" onclick="cerrarModal('modalCrear')">Cancelar</button>
                        <button type="submit" class="btn btn-principal">Crear Programa</button>
                    </div>
                </form>
            </div>
        </div>

       
        <div id="modalEditar" class="modal-overlay">
            <div class="modal">
                <div class="modal-header">
                    <h3>Editar Programa</h3>
                    <button class="modal-cerrar" onclick="cerrarModal('modalEditar')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <form method="POST">
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="id" id="editarId">
                    <div class="modal-body">
                        <div class="form-grupo">
                            <label>Nombre del programa <span class="requerido">*</span></label>
                            <input type="text" name="nombre" id="editarNombre" class="form-control" required>
                        </div>
                        <div class="form-grupo">
                            <label>Descripción</label>
                            <textarea name="descripcion" id="editarDescripcion" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="form-grupo">
                            <label>Estado</label>
                            <select name="estado" id="editarEstado" class="form-control">
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secundario" onclick="cerrarModal('modalEditar')">Cancelar</button>
                        <button type="submit" class="btn btn-principal">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function editarPrograma(programa) {
                document.getElementById('editarId').value = programa.id;
                document.getElementById('editarNombre').value = programa.nombre;
                document.getElementById('editarDescripcion').value = programa.descripcion || '';
                document.getElementById('editarEstado').value = programa.estado;
                abrirModal('modalEditar');
            }
        </script>

<?php include '../includes/footer_admin.php'; ?>
