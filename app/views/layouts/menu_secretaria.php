<?php
// menu_secretaria.php - Menú para secretaría (versión corregida)
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user']) || ($_SESSION['rol'] ?? '') !== 'secretaria') {
    return;
}

// Obtener la ruta actual
$currentPath = $_SERVER['REQUEST_URI'] ?? '';

// Determinar página actual de forma más precisa - CORREGIDO
$currentPage = 'inicio';

if (strpos($currentPath, '/secretaria/estudiantes/matricular') !== false) {
    $currentPage = 'matricular';
} elseif (strpos($currentPath, '/secretaria/estudiantes') !== false) {
    $currentPage = 'estudiantes';
} elseif (strpos($currentPath, '/secretaria/bajas') !== false) {
    $currentPage = 'bajas';
} elseif (strpos($currentPath, '/secretaria/certificados') !== false) {
    $currentPage = 'certificados';
}

// Función simple para determinar clase activa
$isActive = function($page) use ($currentPage) {
    return $currentPage === $page ? 'active' : '';
};
?>

<style>
    /* Estilos específicos para el menú */
    :root {
        --menu-primary: #2c3e50;
        --menu-secondary: #3498db;
        --menu-accent: #1abc9c;
        --menu-light: #ecf0f1;
        --menu-dark: #2c3e50;
        --menu-hover: #34495e;
    }

    .main-menu {
        background: linear-gradient(135deg, var(--menu-primary), var(--menu-secondary));
        padding: 0;
        box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .menu-container {
        width: 100%;
        margin: 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 2rem;
        position: relative;
    }

    .menu-logo {
        display: flex;
        align-items: center;
        gap: 1rem;
        color: white;
        text-decoration: none;
        padding: 1rem 0;
        z-index: 1001;
    }

    .menu-logo i {
        font-size: 1.8rem;
    }

    .menu-logo-text {
        display: flex;
        flex-direction: column;
    }

    .menu-logo-title {
        font-size: 1.3rem;
        font-weight: 600;
        line-height: 1.2;
    }

    .menu-logo-subtitle {
        font-size: 0.8rem;
        opacity: 0.9;
    }

    .menu-nav {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex: 1;
        justify-content: center;
    }

    .menu-item {
        position: relative;
    }

    .menu-link {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 1rem 1.5rem;
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
        border-radius: 5px;
        font-weight: 500;
        white-space: nowrap;
    }

    .menu-link:hover {
        background: rgba(255,255,255,0.15);
        transform: translateY(-1px);
    }

    .menu-link.active {
        background: rgba(255,255,255,0.2);
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }

    .menu-link i {
        font-size: 1.1rem;
        width: 20px;
        text-align: center;
    }

    .user-menu {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-left: auto;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        color: white;
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.9rem;
    }

    .user-details {
        display: flex;
        flex-direction: column;
    }

    .user-name {
        font-weight: 600;
        font-size: 0.9rem;
    }

    .user-role {
        font-size: 0.75rem;
        opacity: 0.8;
    }

    .logout-btn {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(231, 76, 60, 0.8);
        border: 1px solid rgba(255,255,255,0.3);
        color: white;
        padding: 0.6rem 1.2rem;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .logout-btn:hover {
        background: rgba(231, 76, 60, 1);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
    }

    .menu-toggle {
        display: none;
        background: none;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        padding: 0.5rem;
        z-index: 1001;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .menu-container {
            padding: 0 1rem;
        }
        
        .menu-link {
            padding: 1rem 1.2rem;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 768px) {
        .menu-container {
            flex-wrap: wrap;
            padding: 0.5rem 1rem;
        }
        
        .menu-toggle {
            display: block;
            order: 2;
        }
        
        .menu-nav {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            background: linear-gradient(135deg, var(--menu-primary), var(--menu-secondary));
            flex-direction: column;
            gap: 0;
            margin-top: 0;
            padding: 80px 0 20px 0;
            box-shadow: 2px 0 20px rgba(0,0,0,0.2);
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .menu-nav.active {
            display: flex;
            transform: translateX(0);
        }
        
        .menu-item {
            width: 100%;
        }
        
        .menu-link {
            padding: 1.2rem 2rem;
            border-radius: 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            justify-content: flex-start;
            font-size: 1rem;
        }
        
        .menu-link i {
            font-size: 1.2rem;
            width: 25px;
        }
        
        .user-menu {
            order: 1;
            margin-left: auto;
            margin-right: 1rem;
        }
        
        .user-details {
            display: none;
        }

        /* Overlay para cerrar menú */
        .menu-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        
        .menu-overlay.active {
            display: block;
        }
    }

    @media (max-width: 480px) {
        .menu-logo-title {
            font-size: 1.1rem;
        }
        
        .menu-logo-subtitle {
            font-size: 0.7rem;
        }
        
        .logout-btn span {
            display: none;
        }
        
        .logout-btn {
            padding: 0.6rem;
        }

        .menu-nav {
            width: 100%;
        }
    }

    /* Indicador de página activa */
    .menu-link.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 30px;
        height: 3px;
        background: var(--menu-accent);
        border-radius: 2px;
    }

    @media (max-width: 768px) {
        .menu-link.active::after {
            left: 2rem;
            transform: none;
            width: 4px;
            height: 60%;
            top: 20%;
        }
    }

    /* Animaciones */
    @keyframes slideIn {
        from {
            transform: translateX(-100%);
        }
        to {
            transform: translateX(0);
        }
    }

    .menu-nav.active {
        animation: slideIn 0.3s ease;
    }
</style>

<nav class="main-menu">
    <div class="menu-container">
        <!-- Fecha y Hora actual del sistema -->
    <div id="menu-fecha-hora" style="color:#fff; font-size:0.95rem; font-weight:500; background:linear-gradient(135deg, #3498db 60%, #1abc9c 100%); padding:0.18rem 0.7rem; border-radius:6px; margin-right:1rem; display:inline-flex; align-items:center; min-width:120px; height:28px; box-shadow:0 2px 8px rgba(52,152,219,0.18); border:2px solid #fff;">
            <!-- Fecha y hora se actualizan por JS -->
        </div>
        <!-- Logo y Nombre del Sistema -->
        <a href="<?= BASE_URL ?>/panel" class="menu-logo">
            <i class="fas fa-graduation-cap"></i>
            <div class="menu-logo-text">
                <div class="menu-logo-title">SIGA</div>
                <div class="menu-logo-subtitle">Sistema de Gestión Académica</div>
            </div>
        </a>

        <!-- Menú Hamburguesa para móviles -->
        <button class="menu-toggle" id="menuToggle" type="button">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Overlay para cerrar menú -->
        <div class="menu-overlay" id="menuOverlay"></div>

        <!-- Navegación Principal -->
        <div class="menu-nav" id="mainNav">
            <div class="menu-item">
                <a href="<?= BASE_URL ?>/secretaria/estudiantes/matricular" class="menu-link <?= $isActive('matricular') ?>">
                    <i class="fas fa-user-plus"></i>
                    <span>Matricular</span>
                </a>
            </div>

            <div class="menu-item">
                <a href="<?= BASE_URL ?>/secretaria/estudiantes/listado" class="menu-link <?= $isActive('estudiantes') ?>">
                    <i class="fas fa-users"></i>
                    <span>Estudiantes</span>
                </a>
            </div>

            <div class="menu-item">
                <a href="<?= BASE_URL ?>/secretaria/bajas" class="menu-link <?= $isActive('bajas') ?>">
                    <i class="fas fa-archive"></i>
                    <span>Historial de Bajas</span>
                </a>
            </div>

            <div class="menu-item">
                <a href="<?= BASE_URL ?>/secretaria/certificados" class="menu-link <?= $isActive('certificados') ?>">
                    <i class="fas fa-certificate"></i>
                    <span>Certificados</span>
                </a>
            </div>
        </div>

        <!-- Información de Usuario, Fecha y Hora, y Botón Salir -->
        <div class="user-menu" style="position:relative;">
            <div class="user-info">
                <div class="user-avatar">
                    <?php 
                    $iniciales = '';
                    if (isset($_SESSION['user'])) {
                        $nombres = explode(' ', $_SESSION['user']);
                        $iniciales = strtoupper(substr($nombres[0], 0, 1) . (isset($nombres[1]) ? substr($nombres[1], 0, 1) : ''));
                    }
                    echo $iniciales;
                    ?>
                </div>
                <div class="user-details">
                    <div class="user-name"><?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']) : 'Usuario'; ?></div>
                    <div class="user-role">Secretaría</div>
                </div>
            </div>
            <a href="<?= BASE_URL ?>/logout" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span class="logout-text">Salir</span>
            </a>
        </div>
    </div>
</nav>

<script>
    // JavaScript para el menú responsive y fecha/hora
    document.addEventListener('DOMContentLoaded', function() {
        // Fecha y hora en menú
        function actualizarMenuFechaHora() {
            const ahora = new Date();
            const fecha = ahora.toLocaleDateString('es-ES', { year: 'numeric', month: '2-digit', day: '2-digit' });
            let horas = ahora.getHours();
            let minutos = ahora.getMinutes();
            let ampm = horas >= 12 ? 'PM' : 'AM';
            horas = horas % 12;
            horas = horas ? horas : 12;
            minutos = minutos < 10 ? '0' + minutos : minutos;
            const hora12 = horas + ':' + minutos + ' ' + ampm;
            const el = document.getElementById('menu-fecha-hora');
            if (el) el.textContent = fecha + ' - ' + hora12;
        }
        actualizarMenuFechaHora();
        setInterval(actualizarMenuFechaHora, 60000);

        // Menú responsive
        const menuToggle = document.getElementById('menuToggle');
        const mainNav = document.getElementById('mainNav');
        const menuOverlay = document.getElementById('menuOverlay');
        function toggleMenu() {
            const isActive = mainNav.classList.contains('active');
            if (isActive) {
                closeMenu();
            } else {
                openMenu();
            }
        }
        function openMenu() {
            mainNav.classList.add('active');
            menuOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
            // Cambiar ícono a "X"
            const icon = menuToggle.querySelector('i');
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
        }
        
        function closeMenu() {
            mainNav.classList.remove('active');
            menuOverlay.classList.remove('active');
            document.body.style.overflow = '';
            
            // Cambiar ícono a "hamburguesa"
            const icon = menuToggle.querySelector('i');
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }
        
        // Toggle del menú al hacer clic en el botón hamburguesa
        if (menuToggle) {
            menuToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleMenu();
            });
        }
        
        // Cerrar menú al hacer clic en el overlay
        if (menuOverlay) {
            menuOverlay.addEventListener('click', function() {
                closeMenu();
            });
        }
        
        // Cerrar menú al hacer clic en un enlace (en móviles)
        const menuLinks = document.querySelectorAll('.menu-link');
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    closeMenu();
                }
            });
        });
        
        // Cerrar menú al presionar la tecla Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMenu();
            }
        });
        
        // Cerrar menú al redimensionar la ventana a tamaño desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeMenu();
            }
        });
        
        // Prevenir que los clics dentro del menú cierren el mismo
        if (mainNav) {
            mainNav.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    });
</script>