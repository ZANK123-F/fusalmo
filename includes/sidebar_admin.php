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
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                    <span><?php echo ucfirst($_SESSION['usuario_rol']); ?></span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-seccion">Principal</div>
                <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="nav-item <?php echo PAGINA_ACTUAL === 'dashboard' ? 'activo' : ''; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    Dashboard
                </a>

                <div class="nav-seccion">Formularios</div>
                <a href="<?php echo SITE_URL; ?>/admin/formularios.php" class="nav-item <?php echo PAGINA_ACTUAL === 'formularios' ? 'activo' : ''; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                    Formularios
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/crear_formulario.php" class="nav-item <?php echo PAGINA_ACTUAL === 'crear_formulario' ? 'activo' : ''; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="16"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                    Crear Formulario
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/respuestas.php" class="nav-item <?php echo PAGINA_ACTUAL === 'respuestas' ? 'activo' : ''; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="9 11 12 14 22 4"></polyline>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                    </svg>
                    Respuestas
                </a>

                <div class="nav-seccion">Administración</div>
                <a href="<?php echo SITE_URL; ?>/admin/usuarios.php" class="nav-item <?php echo PAGINA_ACTUAL === 'usuarios' ? 'activo' : ''; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    Usuarios
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/programas.php" class="nav-item <?php echo PAGINA_ACTUAL === 'programas' ? 'activo' : ''; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    Programas
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/historial.php" class="nav-item <?php echo PAGINA_ACTUAL === 'historial' ? 'activo' : ''; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    Historial
                </a>

                <div class="nav-seccion">Cuenta</div>
                <a href="<?php echo SITE_URL; ?>/logout.php" class="nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    Cerrar Sesión
                </a>
            </nav>
        </aside>
