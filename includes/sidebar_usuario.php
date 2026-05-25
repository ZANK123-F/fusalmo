<?php

$iniciales = '';
$nombreParts = explode(' ', $_SESSION['usuario_nombre'] ?? 'U');
foreach ($nombreParts as $parte) {
    $iniciales .= strtoupper(substr($parte, 0, 1));
}
$iniciales = substr($iniciales, 0, 2);
?>
       
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <div class="icono">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                        </svg>
                    </div>
                    <h2>FUSALMO</h2>
                </div>
            </div>

            <div class="sidebar-usuario">
                <div class="sidebar-avatar"><?php echo $iniciales; ?></div>
                <div class="sidebar-info">
                    <h4><?php echo sanitizar($_SESSION['usuario_nombre']); ?></h4>
                    <span>Usuario</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-seccion">Principal</div>
                <a href="<?php echo SITE_URL; ?>/usuario/dashboard.php" class="nav-item <?php echo PAGINA_ACTUAL === 'dashboard' ? 'activo' : ''; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    Inicio
                </a>

                <div class="nav-seccion">Gestión de Formularios</div>
                <a href="<?php echo SITE_URL; ?>/usuario/gestion_formularios.php" class="nav-item <?php echo PAGINA_ACTUAL === 'gestion_formularios' ? 'activo' : ''; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="12" y1="18" x2="12" y2="12"></line>
                        <line x1="9" y1="15" x2="15" y2="15"></line>
                    </svg>
                    Mis Formularios
                </a>
                <a href="<?php echo SITE_URL; ?>/usuario/crear_formulario.php" class="nav-item <?php echo PAGINA_ACTUAL === 'crear_formulario' ? 'activo' : ''; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="16"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                    Crear Formulario
                </a>
                <a href="<?php echo SITE_URL; ?>/usuario/ver_respuestas.php" class="nav-item <?php echo PAGINA_ACTUAL === 'ver_respuestas' ? 'activo' : ''; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                    Ver Respuestas
                </a>

                <div class="nav-seccion">Responder</div>
                <a href="<?php echo SITE_URL; ?>/usuario/formularios_disponibles.php" class="nav-item <?php echo PAGINA_ACTUAL === 'formularios_disponibles' ? 'activo' : ''; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                    Formularios Disponibles
                </a>
                <a href="<?php echo SITE_URL; ?>/usuario/mis_respuestas.php" class="nav-item <?php echo PAGINA_ACTUAL === 'mis_respuestas' ? 'activo' : ''; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 11 12 14 22 4"></polyline>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                    </svg>
                    Mis Respuestas
                </a>

                <div class="nav-seccion">Cuenta</div>
                <a href="<?php echo SITE_URL; ?>/logout.php" class="nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    Cerrar Sesión
                </a>
            </nav>
        </aside>
