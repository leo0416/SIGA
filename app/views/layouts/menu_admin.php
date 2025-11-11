<?php
// menu_admin.php - Menú para administradores (versión simple)
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user']) || ($_SESSION['rol'] ?? '') !== 'administrador') {
    return;
}

// Obtener la ruta actual
$currentPath = $_SERVER['REQUEST_URI'] ?? '';

// Determinar página actual de forma más precisa
$currentPage = 'inicio';

if (strpos($currentPath, '/admin/usuarios/crear') !== false) {
    $currentPage = 'crear_usuario';
} elseif (strpos($currentPath, '/admin/usuarios') !== false) {
    $currentPage = 'listar_usuarios';
} elseif (strpos($currentPath, '/admin/logs') !== false) {
    $currentPage = 'logs';
} elseif (strpos($currentPath, '/admin/asignaturas') !== false) {
    $currentPage = 'asignaturas';
} elseif (strpos($currentPath, '/admin/especialidades') !== false) {
    $currentPage = 'especialidades';
} elseif (strpos($currentPath, '/admin/backups') !== false) {
    $currentPage = 'backups';
} elseif (strpos($currentPath, '/admin/estadisticas') !== false) {
    $currentPage = 'estadisticas';
}

// Función simple para determinar clase activa
$btnClass = function($page) use ($currentPage) {
    return $currentPage === $page ? 'btn-primary' : 'btn-outline-secondary';
};
?>

<style>
.admin-menu-wrap { 
    background: #fff; 
    border-radius: 8px; 
    padding: 10px 12px; 
    box-shadow: 0 2px 6px rgba(16, 24, 40, 0.06); 
    margin-bottom: 18px; 
}
.admin-menu { 
    display: flex; 
    flex-wrap: wrap; 
    gap: 10px; 
    justify-content: center; 
}
.admin-menu a.btn { 
    min-width: 170px; 
    border-radius: 8px; 
    padding: 8px 14px; 
    font-weight: 600; 
    border: 1px solid #dee2e6;
    text-decoration: none;
    transition: all 0.3s ease;
}
.admin-menu a.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}
.admin-menu a.btn i { 
    margin-right: 8px; 
    font-size: 1.1em; 
    width: 20px; 
    text-align: center; 
}
.admin-menu a.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
}
.admin-menu a.btn-outline-secondary {
    background: white;
    color: #6c757d;
}
.admin-menu a.btn-outline-secondary:hover {
    background: #f8f9fa;
    color: #495057;
}
@media (max-width: 767px) { 
    .admin-menu a.btn { 
        min-width: 120px; 
        font-size: .95rem; 
    }
    .admin-menu a.btn span { 
        display: none; 
    }
    .admin-menu a.btn i { 
        margin-right: 0; 
        font-size: 1.2em; 
        width: auto; 
    }
}
</style>

<div class="container my-3">
    <div class="admin-menu-wrap">
        <div class="admin-menu">
            <a href="<?= BASE_URL ?>/admin/inicio" class="btn <?= $btnClass('inicio') ?>" title="Panel principal">
                <i class="fas fa-home"></i> <span>Panel principal</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/usuarios/crear" class="btn <?= $btnClass('crear_usuario') ?>" title="Crear nuevo usuario">
                <i class="fas fa-user-plus"></i> <span>Crear usuario</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/usuarios" class="btn <?= $btnClass('listar_usuarios') ?>" title="Gestión de Usuarios">
                <i class="fas fa-users-cog me-2"></i> <span>Gestión de Usuarios</span>
                
            </a>
            <a href="<?= BASE_URL ?>/admin/logs" class="btn <?= $btnClass('logs') ?>" title="Registros">
                <i class="fas fa-clipboard-list"></i> <span>Registros</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/asignaturas" class="btn <?= $btnClass('asignaturas') ?>" title="Gestionar asignaturas">
                <i class="fas fa-book"></i> <span>Asignaturas</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/especialidades" class="btn <?= $btnClass('especialidades') ?>" title="Gestionar especialidades">
                <i class="fas fa-graduation-cap"></i> <span>Especialidades</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/backups" class="btn <?= $btnClass('backups') ?>" title="Backups">
                <i class="fas fa-database"></i> <span>Backups</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/estadisticas" class="btn <?= $btnClass('estadisticas') ?>" title="Estadísticas">
                <i class="fas fa-chart-bar"></i> <span>Estadísticas</span>
            </a>
        </div>
    </div>
</div>