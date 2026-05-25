<?php

date_default_timezone_set('America/El_Salvador');


define('SITE_NAME', 'Formularios FUSALMO');
define('SITE_URL', 'http://localhost/FUSALMO2026');


define('SESSION_LIFETIME', 3600); 


define('COLOR_PRINCIPAL', '#2D0E5A');
define('COLOR_DETALLES', '#F3E8FF');
define('COLOR_DETALLES_2', '#E4FDE8');
define('COLOR_FONDO', '#FFFFFF');


define('BASE_PATH', dirname(__DIR__));
define('CONFIG_PATH', BASE_PATH . '/config');
define('INCLUDES_PATH', BASE_PATH . '/includes');
define('ASSETS_PATH', BASE_PATH . '/assets');
define('UPLOADS_PATH', BASE_PATH . '/uploads');


define('TIPOS_CAMPO', [
    'texto_corto' => 'Texto corto',
    'texto_largo' => 'Texto largo',
    'seleccion' => 'Lista desplegable',
    'casilla_verificacion' => 'Casillas de verificación',
    'opcion_multiple' => 'Opción múltiple',
    'imagen' => 'Carga de imagen',
    'fecha' => 'Fecha',
    'numero' => 'Número',
    'correo' => 'Correo electrónico',
    'telefono' => 'Teléfono'
]);

define('ESTADOS_FORMULARIO', [
    'borrador' => 'Borrador',
    'activo' => 'Activo',
    'inactivo' => 'Inactivo'
]);


define('ROLES_USUARIO', [
    'administrador' => 'Administrador',
    'usuario' => 'Usuario'
]);


function mostrarAlerta($tipo, $mensaje) {
    $iconos = [
        'success' => 'check-circle',
        'error' => 'x-circle',
        'warning' => 'alert-triangle',
        'info' => 'info'
    ];
    $icono = $iconos[$tipo] ?? 'info';
    return "<div class='alerta alerta-{$tipo}'><i data-lucide='{$icono}'></i><span>{$mensaje}</span></div>";
}


function redireccionar($url) {
    header("Location: " . SITE_URL . "/" . $url);
    exit();
}


function sanitizar($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}


function estaLogueado() {
    return isset($_SESSION['usuario_id']);
}


function esAdministrador() {
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'administrador';
}


function requerirAutenticacion() {
    if (!estaLogueado()) {
        redireccionar('login.php');
    }
}


function requerirAdministrador() {
    requerirAutenticacion();
    if (!esAdministrador()) {
        redireccionar('usuario/dashboard.php');
    }
}


function registrarAccion($accion, $tablaAfectada = null, $registroId = null, $descripcion = null) {
    if (!estaLogueado()) return;
    
    try {
        $db = obtenerConexionDB();
        $sql = "INSERT INTO historial_acciones (usuario_id, accion, tabla_afectada, registro_id, descripcion) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $_SESSION['usuario_id'],
            $accion,
            $tablaAfectada,
            $registroId,
            $descripcion
        ]);
    } catch (PDOException $e) {
      
    }
}


function imagenABase64($archivo) {
    if (!isset($archivo['tmp_name']) || !is_uploaded_file($archivo['tmp_name'])) {
        return null;
    }
    
    $tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($archivo['type'], $tiposPermitidos)) {
        return null;
    }
    
    $contenido = file_get_contents($archivo['tmp_name']);
    return 'data:' . $archivo['type'] . ';base64,' . base64_encode($contenido);
}
?>
