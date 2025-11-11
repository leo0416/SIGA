<?php
// Verificar autenticación y rol
if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: " . BASE_URL . "/");
    exit();
}

// Inicializar estadísticas
$estadisticas = $estadisticas ?? [
    'usuarios_activos' => 0,
    'estudiantes' => 0,
    'asignaturas' => 0,
    'especialidades' => 0,
    'administradores' => 0,
    'secretarias' => 0
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración - SIGA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= $base_url ?>/img/favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="<?= $base_url ?>/img/favicon/favicon.svg" />
    <link rel="shortcut icon" href="<?= $base_url ?>/img/favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $base_url ?>/img/favicon/apple-touch-icon.png" />
    <link rel="manifest" href="<?= $base_url ?>/img/favicon/site.webmanifest" />
    <link href="<?= $base_url ?>/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base_url ?>/css/font-awesome/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #1abc9c;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --success-color: #28a745;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --info-color: #17a2b8;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .admin-header {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1rem 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .user-info {
            background-color: rgba(255, 255, 255, 0.15);
            padding: 0.4rem 1rem;
            border-radius: 30px;
            display: inline-block;
            backdrop-filter: blur(5px);
            font-size: 0.9rem;
        }
        
        .logout-btn {
            background: linear-gradient(to right, var(--danger-color), #c0392b);
            border: none;
            border-radius: 30px;
            padding: 0.4rem 1.2rem;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        }
        
        .welcome-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .welcome-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 1.5rem;
        }
        
        .welcome-subtitle {
            color: #6c757d;
            font-size: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: all 0.3s ease;
            border-top: 3px solid var(--accent-color);
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        
        .stat-card.users {
            border-top-color: var(--primary-color);
        }
        
        .stat-card.students {
            border-top-color: var(--success-color);
        }
        
        .stat-card.subjects {
            border-top-color: var(--info-color);
        }
        
        .stat-card.specialties {
            border-top-color: var(--warning-color);
        }
        
        .stat-card.admins {
            border-top-color: var(--danger-color);
        }
        
        .stat-card.secretaries {
            border-top-color: var(--secondary-color);
        }
        
        .stat-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-grow: 1;
        }
        
        .stat-numbers {
            text-align: left;
            flex-grow: 1;
        }
        
        .stat-number {
            font-size: 1.75rem;
            font-weight: bold;
            margin-bottom: 0.25rem;
            line-height: 1;
        }
        
        .stat-card.users .stat-number { color: var(--primary-color); }
        .stat-card.students .stat-number { color: var(--success-color); }
        .stat-card.subjects .stat-number { color: var(--info-color); }
        .stat-card.specialties .stat-number { color: var(--warning-color); }
        .stat-card.admins .stat-number { color: var(--danger-color); }
        .stat-card.secretaries .stat-number { color: var(--secondary-color); }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            line-height: 1.2;
        }
        
        .stat-icon {
            font-size: 1.5rem;
            opacity: 0.8;
            margin-left: 0.5rem;
        }
        
        .stat-card.users .stat-icon { color: var(--primary-color); }
        .stat-card.students .stat-icon { color: var(--success-color); }
        .stat-card.subjects .stat-icon { color: var(--info-color); }
        .stat-card.specialties .stat-icon { color: var(--warning-color); }
        .stat-card.admins .stat-icon { color: var(--danger-color); }
        .stat-card.secretaries .stat-icon { color: var(--secondary-color); }
        
        .quick-actions {
            background: white;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            padding: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .actions-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 1.25rem;
            text-align: center;
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .action-btn {
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            border: none;
            border-radius: 8px;
            padding: 0.75rem;
            color: white;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100%;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(52, 152, 219, 0.3);
            color: white;
        }
        
        .action-btn i {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }
        
        .action-label {
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .last-updated {
            text-align: center;
            color: #6c757d;
            font-size: 0.75rem;
            margin-top: 1rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: 0.75rem;
            }
            
            .stat-card {
                padding: 0.75rem;
            }
            
            .stat-number {
                font-size: 1.5rem;
            }
            
            .stat-label {
                font-size: 0.7rem;
            }
            
            .actions-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: 0.75rem;
            }
            
            .action-btn {
                padding: 0.6rem;
            }
            
            .action-btn i {
                font-size: 1.1rem;
                margin-bottom: 0.3rem;
            }
            
            .action-label {
                font-size: 0.8rem;
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .actions-grid {
                grid-template-columns: 1fr;
            }
            
            .welcome-card {
                padding: 1rem;
            }
            
            .quick-actions {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="admin-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h4 mb-0"><i class="fas fa-cogs me-2"></i>Panel de Administración</h1>
                </div>
                <div class="d-flex align-items-center">
                    <div class="user-info me-3">
                        <i class="fas fa-user-circle me-1"></i>
                        <span><?= htmlspecialchars($_SESSION['user']) ?> (<?= htmlspecialchars($_SESSION['rol']) ?>)</span>
                    </div>
                    <a href="<?= $base_url ?>/logout" class="btn logout-btn text-white">
                        <i class="fas fa-sign-out-alt me-1"></i> Salir
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Menú de Administración -->
    <?php include dirname(__DIR__) . '/layouts/menu_admin.php'; ?>

    <!-- Contenido Principal -->
    <div class="container my-4">
        <!-- Tarjeta de Bienvenida -->
        <div class="welcome-card">
            <h2 class="welcome-title">Bienvenido, <?= htmlspecialchars($_SESSION['user']) ?></h2>
            <p class="welcome-subtitle">Sistema Integral de Gestión Académica - Panel de Administración</p>
            
            <!-- Grid de Estadísticas Compacto -->
            <div class="stats-grid">
                <div class="stat-card users">
                    <div class="stat-content">
                        <div class="stat-numbers">
                            <div class="stat-number"><?= $estadisticas['usuarios_activos'] ?></div>
                            <div class="stat-label">Usuarios Activos</div>
                        </div>
                        <i class="fas fa-users stat-icon"></i>
                    </div>
                </div>
                
                <div class="stat-card students">
                    <div class="stat-content">
                        <div class="stat-numbers">
                            <div class="stat-number"><?= $estadisticas['estudiantes'] ?></div>
                            <div class="stat-label">Estudiantes</div>
                        </div>
                        <i class="fas fa-user-graduate stat-icon"></i>
                    </div>
                </div>
                
                <div class="stat-card subjects">
                    <div class="stat-content">
                        <div class="stat-numbers">
                            <div class="stat-number"><?= $estadisticas['asignaturas'] ?></div>
                            <div class="stat-label">Asignaturas</div>
                        </div>
                        <i class="fas fa-book stat-icon"></i>
                    </div>
                </div>
                
                <div class="stat-card specialties">
                    <div class="stat-content">
                        <div class="stat-numbers">
                            <div class="stat-number"><?= $estadisticas['especialidades'] ?></div>
                            <div class="stat-label">Especialidades</div>
                        </div>
                        <i class="fas fa-graduation-cap stat-icon"></i>
                    </div>
                </div>
                
                <div class="stat-card admins">
                    <div class="stat-content">
                        <div class="stat-numbers">
                            <div class="stat-number"><?= $estadisticas['administradores'] ?></div>
                            <div class="stat-label">Administradores</div>
                        </div>
                        <i class="fas fa-user-shield stat-icon"></i>
                    </div>
                </div>
                
                <div class="stat-card secretaries">
                    <div class="stat-content">
                        <div class="stat-numbers">
                            <div class="stat-number"><?= $estadisticas['secretarias'] ?></div>
                            <div class="stat-label">Secretarias</div>
                        </div>
                        <i class="fas fa-user-tie stat-icon"></i>
                    </div>
                </div>
            </div>
            
            <div class="last-updated">
                <i class="fas fa-sync-alt me-1"></i>Actualizado en tiempo real
            </div>
        </div>

        <!-- Acciones Rápidas Compactas -->
        <div class="quick-actions">
            <h3 class="actions-title">
                <i class="fas fa-bolt me-2"></i>Acciones Rápidas
            </h3>
            <div class="actions-grid">
                <a href="<?= $base_url ?>/admin/usuarios/crear" class="action-btn">
                    <i class="fas fa-user-plus"></i>
                    <span class="action-label">Crear Usuario</span>
                </a>
                <a href="<?= $base_url ?>/admin/usuarios" class="action-btn">
                    <i class="fas fa-users"></i>
                    <span class="action-label">Gestionar Usuarios</span>
                </a>
                <a href="<?= $base_url ?>/admin/asignaturas" class="action-btn">
                    <i class="fas fa-book"></i>
                    <span class="action-label">Asignaturas</span>
                </a>
                <a href="<?= $base_url ?>/admin/estadisticas" class="action-btn">
                    <i class="fas fa-chart-bar"></i>
                    <span class="action-label">Estadísticas</span>
                </a>
            </div>
        </div>
    </div>

    <script src="<?= $base_url ?>/js/bootstrap.bundle.min.js"></script>
</body>
</html>