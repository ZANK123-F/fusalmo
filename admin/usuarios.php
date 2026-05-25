<?php



require_once '../init.php';
requerirAdministrador();

define('PAGINA_ACTUAL', 'usuarios');
$tituloPagina = 'Gestión de Usuarios';

$db = obtenerConexionDB();
$mensaje = '';
$tipoMensaje = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'crear') {
        $nombre = sanitizar($_POST['nombre'] ?? '');
        $correo = sanitizar($_POST['correo'] ?? '');
        $contrasena = $_POST['contrasena'] ?? '';
        $rol = sanitizar($_POST['rol'] ?? 'usuario');
        $estado = sanitizar($_POST['estado'] ?? 'activo');

        if (empty($nombre) || empty($correo) || empty($contrasena)) {
            $mensaje = 'Todos los campos son obligatorios.';
            $tipoMensaje = 'error';
        } else {
            // Verificar si el correo ya existe
            $stmt = $db->prepare("SELECT id FROM usuarios WHERE correo = ?");
            $stmt->execute([$correo]);
            if ($stmt->fetch()) {
                $mensaje = 'El correo electrónico ya está registrado.';
                $tipoMensaje = 'error';
            } else {
                $contrasenaHash = password_hash($contrasena, PASSWORD_DEFAULT);
                $stmt = $db->prepare("INSERT INTO usuarios (nombre, correo, contrasena, rol, estado) VALUES (?, ?, ?, ?, ?)");
                if ($stmt->execute([$nombre, $correo, $contrasenaHash, $rol, $estado])) {
                    registrarAccion('Crear usuario', 'usuarios', $db->lastInsertId(), "Usuario creado: $nombre");
                    $mensaje = 'Usuario creado exitosamente.';
                    $tipoMensaje = 'success';
                } else {
                    $mensaje = 'Error al crear el usuario.';
                    $tipoMensaje = 'error';
                }
            }
        }
    }

    if ($accion === 'editar') {
        $id = intval($_POST['id'] ?? 0);
        $nombre = sanitizar($_POST['nombre'] ?? '');
        $correo = sanitizar($_POST['correo'] ?? '');
        $rol = sanitizar($_POST['rol'] ?? 'usuario');
        $estado = sanitizar($_POST['estado'] ?? 'activo');
        $contrasena = $_POST['contrasena'] ?? '';

        if ($id > 0 && !empty($nombre) && !empty($correo)) {
            // Verificar si el correo ya existe para otro usuario
            $stmt = $db->prepare("SELECT id FROM usuarios WHERE correo = ? AND id != ?");
            $stmt->execute([$correo, $id]);
            if ($stmt->fetch()) {
                $mensaje = 'El correo electrónico ya está registrado por otro usuario.';
                $tipoMensaje = 'error';
            } else {
                if (!empty($contrasena)) {
                    $contrasenaHash = password_hash($contrasena, PASSWORD_DEFAULT);
                    $stmt = $db->prepare("UPDATE usuarios SET nombre = ?, correo = ?, contrasena = ?, rol = ?, estado = ? WHERE id = ?");
                    $resultado = $stmt->execute([$nombre, $correo, $contrasenaHash, $rol, $estado, $id]);
                } else {
                    $stmt = $db->prepare("UPDATE usuarios SET nombre = ?, correo = ?, rol = ?, estado = ? WHERE id = ?");
                    $resultado = $stmt->execute([$nombre, $correo, $rol, $estado, $id]);
                }

                if ($resultado) {
                    registrarAccion('Editar usuario', 'usuarios', $id, "Usuario editado: $nombre");
                    $mensaje = 'Usuario actualizado exitosamente.';
                    $tipoMensaje = 'success';
                } else {
                    $mensaje = 'Error al actualizar el usuario.';
                    $tipoMensaje = 'error';
                }
            }
        }
    }

    if ($accion === 'eliminar') {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0 && $id != $_SESSION['usuario_id']) {
            $stmt = $db->prepare("SELECT nombre FROM usuarios WHERE id = ?");
            $stmt->execute([$id]);
            $usuario = $stmt->fetch();

            $stmt = $db->prepare("DELETE FROM usuarios WHERE id = ?");
            if ($stmt->execute([$id])) {
                registrarAccion('Eliminar usuario', 'usuarios', $id, "Usuario eliminado: " . $usuario['nombre']);
                $mensaje = 'Usuario eliminado exitosamente.';
                $tipoMensaje = 'success';
            } else {
                $mensaje = 'Error al eliminar el usuario.';
                $tipoMensaje = 'error';
            }
        } else {
            $mensaje = 'No puede eliminar su propia cuenta.';
            $tipoMensaje = 'error';
        }
    }
}


$stmt = $db->query("SELECT * FROM usuarios ORDER BY fecha_creacion DESC");
$usuarios = $stmt->fetchAll();

include '../includes/header_admin.php';
include '../includes/sidebar_admin.php';
?>

<main class="contenido-principal">
    <div class="contenido-header">
        <div class="contenido-titulo">
            <h1>Gestión de Usuarios</h1>
            <p>Administre los usuarios del sistema</p>
        </div>
        <button onclick="abrirModal('modalCrear')" class="btn btn-principal">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="8.5" cy="7" r="4"></circle>
                <line x1="20" y1="8" x2="20" y2="14"></line>
                <line x1="23" y1="11" x2="17" y2="11"></line>
            </svg>
            Nuevo Usuario
        </button>
    </div>

    <?php if ($mensaje): ?>
        <div class="alerta alerta-<?php echo $tipoMensaje; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <?php if ($tipoMensaje === 'success'): ?>
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                <?php else: ?>
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                <?php endif; ?>
            </svg>
            <span><?php echo $mensaje; ?></span>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h3>Lista de Usuarios</h3>
            <span style="color: #666;"><?php echo count($usuarios); ?> usuarios registrados</span>
        </div>
        <div class="card-body">
            <?php if (empty($usuarios)): ?>
                <div class="vacio">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                    </svg>
                    <h3>No hay usuarios</h3>
                    <p>Cree el primer usuario del sistema</p>
                </div>
            <?php else: ?>
                <div class="tabla-container">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Fecha Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td><?php echo $usuario['id']; ?></td>
                                    <td><strong><?php echo sanitizar($usuario['nombre']); ?></strong></td>
                                    <td><?php echo sanitizar($usuario['correo']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $usuario['rol'] === 'administrador' ? 'admin' : 'usuario'; ?>">
                                            <?php echo ucfirst($usuario['rol']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?php echo $usuario['estado']; ?>">
                                            <?php echo ucfirst($usuario['estado']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($usuario['fecha_creacion'])); ?></td>
                                    <td>
                                        <div class="acciones-btn">
                                            <button class="btn-accion editar" onclick="editarUsuario(<?php echo htmlspecialchars(json_encode($usuario)); ?>)" title="Editar">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                            </button>
                                            <?php if ($usuario['id'] != $_SESSION['usuario_id']): ?>
                                                <form method="POST" style="display: inline;" onsubmit="return confirmarEliminar('¿Está seguro de eliminar este usuario?')">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
                                                    <button type="submit" class="btn-accion eliminar" title="Eliminar">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <polyline points="3 6 5 6 21 6"></polyline>
                                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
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
            <h3>Nuevo Usuario</h3>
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
                    <label>Nombre completo <span class="requerido">*</span></label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="form-grupo">
                    <label>Correo electrónico <span class="requerido">*</span></label>
                    <input type="email" name="correo" class="form-control" required>
                </div>
                <div class="form-grupo">
                    <label>Contraseña <span class="requerido">*</span></label>
                    <input type="password" name="contrasena" class="form-control" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-grupo">
                        <label>Rol</label>
                        <select name="rol" class="form-control">
                            <option value="usuario">Usuario</option>
                            <option value="administrador">Administrador</option>
                        </select>
                    </div>
                    <div class="form-grupo">
                        <label>Estado</label>
                        <select name="estado" class="form-control">
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secundario" onclick="cerrarModal('modalCrear')">Cancelar</button>
                <button type="submit" class="btn btn-principal">Crear Usuario</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEditar" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Editar Usuario</h3>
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
                    <label>Nombre completo <span class="requerido">*</span></label>
                    <input type="text" name="nombre" id="editarNombre" class="form-control" required>
                </div>
                <div class="form-grupo">
                    <label>Correo electrónico <span class="requerido">*</span></label>
                    <input type="email" name="correo" id="editarCorreo" class="form-control" required>
                </div>
                <div class="form-grupo">
                    <label>Nueva Contraseña <small>(dejar en blanco para mantener)</small></label>
                    <input type="password" name="contrasena" class="form-control">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-grupo">
                        <label>Rol</label>
                        <select name="rol" id="editarRol" class="form-control">
                            <option value="usuario">Usuario</option>
                            <option value="administrador">Administrador</option>
                        </select>
                    </div>
                    <div class="form-grupo">
                        <label>Estado</label>
                        <select name="estado" id="editarEstado" class="form-control">
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                        </select>
                    </div>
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
    function editarUsuario(usuario) {
        document.getElementById('editarId').value = usuario.id;
        document.getElementById('editarNombre').value = usuario.nombre;
        document.getElementById('editarCorreo').value = usuario.correo;
        document.getElementById('editarRol').value = usuario.rol;
        document.getElementById('editarEstado').value = usuario.estado;
        abrirModal('modalEditar');
    }
</script>

<?php include '../includes/footer_admin.php'; ?>