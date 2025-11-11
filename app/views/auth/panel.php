<?php
// Verificar autenticación y rol
if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
    header("Location: " . BASE_URL . "/");
    exit();
}

// Inicializar estadísticas
$estadisticas = [
    'total_estudiantes' => 0,
    'total_asignaturas' => 0,
    'total_especialidades' => 0,
    'total_graduados' => 0
];

try {
    // Usar la clase Database del core para obtener la conexión
    require_once __DIR__ . '/../../core/Database.php';
    $database = Database::getInstance();
    $conexion = $database->getConnection();
    
    // Consulta para el total de estudiantes
    $query_estudiantes = "SELECT COUNT(*) as total FROM estudiantes";
    $stmt_estudiantes = $conexion->query($query_estudiantes);
    $estadisticas['total_estudiantes'] = $stmt_estudiantes->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Consulta para el total de asignaturas activas
    $query_asignaturas = "SELECT COUNT(*) as total FROM asignaturas WHERE estado = 'ACTIVA'";
    $stmt_asignaturas = $conexion->query($query_asignaturas);
    $estadisticas['total_asignaturas'] = $stmt_asignaturas->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Consulta para el total de especialidades activas
    $query_especialidades = "SELECT COUNT(*) as total FROM especialidades WHERE activo = 1";
    $stmt_especialidades = $conexion->query($query_especialidades);
    $estadisticas['total_especialidades'] = $stmt_especialidades->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Consulta para estudiantes graduados (grado = 0)
    $query_graduados = "SELECT COUNT(*) as total FROM estudiantes WHERE grado = 0";
    $stmt_graduados = $conexion->query($query_graduados);
    $estadisticas['total_graduados'] = $stmt_graduados->fetch(PDO::FETCH_ASSOC)['total'];
    
} catch (PDOException $e) {
    // En caso de error, mantener los valores por defecto (0)
    error_log("Error en consultas de estadísticas del panel de secretaría: " . $e->getMessage());
} catch (Exception $e) {
    // En caso de error al obtener la conexión
    error_log("Error al obtener conexión a la base de datos: " . $e->getMessage());
}

$usuario_nombre = htmlspecialchars($_SESSION['user']);
$fecha_actual = date('d/m/Y');
$hora_actual = date('g:i A');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Secretaría - SIGA</title>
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
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .card-main {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            background: white;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .card-header-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 2rem;
            text-align: center;
            border-bottom: none;
        }
        
        .card-header-custom h2 {
            margin: 0;
            font-weight: 600;
            font-size: 2rem;
        }
        
        .card-header-custom .subtitle {
            opacity: 0.9;
            font-size: 1.1rem;
            margin-top: 0.5rem;
        }
        
        .section-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            margin-bottom: 1.5rem;
            border: 1px solid #e9ecef;
        }
        
        .section-header {
            background: #f8f9fa;
            padding: 1.25rem;
            border-bottom: 1px solid #e9ecef;
            border-radius: 10px 10px 0 0;
        }
        
        .section-header h4 {
            color: var(--primary-color);
            margin: 0;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .section-body {
            padding: 1.5rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            padding: 1.5rem;
            text-align: center;
            border-left: 4px solid var(--secondary-color);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card.warning {
            border-left-color: var(--warning-color);
        }
        
        .stat-card.success {
            border-left-color: var(--success-color);
        }
        
        .stat-card.accent {
            border-left-color: var(--accent-color);
        }
        
        .stat-card.danger {
            border-left-color: var(--danger-color);
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--secondary-color);
        }
        
        .stat-card.warning .stat-icon { color: var(--warning-color); }
        .stat-card.success .stat-icon { color: var(--success-color); }
        .stat-card.accent .stat-icon { color: var(--accent-color); }
        .stat-card.danger .stat-icon { color: var(--danger-color); }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: var(--primary-color);
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .action-btn {
            background: white;
            border: 2px solid transparent;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-color: var(--secondary-color);
            text-decoration: none;
            color: inherit;
        }
        
        .action-icon {
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-bottom: 1rem;
        }
        
        .action-text {
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .features-list {
            display: grid;
            gap: 1rem;
        }
        
        .feature-item {
            padding: 1rem;
            border-left: 3px solid var(--secondary-color);
            background: #f8f9fa;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }
        
        .feature-item:hover {
            transform: translateX(5px);
        }
        
        .feature-icon {
            font-size: 1.2rem;
            margin-right: 0.8rem;
            width: 25px;
            display: inline-block;
            text-align: center;
            color: var(--secondary-color);
        }
        
        .feature-text {
            color: #495057;
            font-size: 1rem;
            line-height: 1.5;
        }
        
        .feature-text strong {
            color: var(--primary-color);
        }
        
        .final-message {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            margin-top: 2rem;
            border-left: 4px solid var(--success-color);
        }
        
        .final-text {
            color: #155724;
            font-weight: 600;
            font-size: 1.1rem;
            margin: 0;
        }
        
        .animation-container {
            text-align: center;
            margin: 1rem 0;
        }
        
        .panel-animation {
            font-size: 4rem;
            animation: float 3s ease-in-out infinite;
            color: white;
        }
        
        .date-time {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            margin-top: 0.5rem;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .user-welcome {
            color: white;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .footer {
            background: var(--primary-color);
            color: white;
            text-align: center;
            padding: 1.5rem;
            border-radius: 10px;
            margin-top: 2rem;
        }
        
        @media (max-width: 768px) {
            .card-header-custom h2 {
                font-size: 1.5rem;
            }
            
            .section-body {
                padding: 1rem;
            }
            
            .panel-animation {
                font-size: 3rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Menu -->
    <?php 
    // Incluir el menú de secretaría
    require dirname(__DIR__) . '/layouts/menu_secretaria.php'; 
    ?>

    <div class="main-container">
        <!-- Header Animado -->
        <div class="card-main">
            <div class="card-header-custom">
                <div class="animation-container">
                    <div class="panel-animation">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                </div>
                <h2>Panel de Secretaría</h2>
                <div class="user-welcome">Bienvenida, <span><?= htmlspecialchars($_SESSION['user']) ?> (<?= htmlspecialchars($_SESSION['rol']) ?>)</span></div>
                <div class="subtitle">Sistema de Gestión Académica - Panel de Control</div>
                <div class="date-time">
                    <?php echo $fecha_actual . ' - ' . $hora_actual; ?>
                </div>
            </div>
        </div>

        <!-- Statistics Grid - MODIFICADO PARA MOSTRAR DATOS REALES -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?= $estadisticas['total_estudiantes'] ?></div>
                <div class="stat-label">Total de Estudiantes</div>
            </div>
            <div class="stat-card warning">
                <div class="stat-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-number"><?= $estadisticas['total_asignaturas'] ?></div>
                <div class="stat-label">Asignaturas</div>
            </div>
            <div class="stat-card success">
                <div class="stat-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="stat-number"><?= $estadisticas['total_especialidades'] ?></div>
                <div class="stat-label">Especialidades</div>
            </div>
            <div class="stat-card accent">
                <div class="stat-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="stat-number"><?= $estadisticas['total_graduados'] ?></div>
                <div class="stat-label">Estudiantes Graduados</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="section-card">
            <div class="section-header">
                <h4><i class="fas fa-bolt"></i>Acciones Rápidas</h4>
            </div>
            <div class="section-body">
                <div class="quick-actions">
                    <a href="<?= BASE_URL ?>/secretaria/estudiantes/matricular" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="action-text">Matrícula de Estudiantes</div>
                    </a>
                    <a href="<?= BASE_URL ?>/secretaria/estudiantes/listado" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-list"></i>
                        </div>
                        <div class="action-text">Listado de Estudiantes</div>
                    </a>
                    <a href="<?= BASE_URL ?>/secretaria/certificados" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="action-text">Generar Certificados</div>
                    </a>
                    <a href="<?= BASE_URL ?>/secretaria/estudiantes/bajas" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <div class="action-text">Reportes Académicos</div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="section-card">
            <div class="section-header">
                <h4><i class="fas fa-cogs"></i>Funcionalidades del Sistema</h4>
            </div>
            <div class="section-body">
                <div class="features-list">
                    <div class="feature-item">
                        <span class="feature-icon"><i class="fas fa-edit"></i></span>
                        <span class="feature-text"><strong>Matrícula de estudiantes:</strong> Registra nuevos alumnos automáticamente en 1er año.</span>
                    </div>
                    
                    <div class="feature-item">
                        <span class="feature-icon"><i class="fas fa-user-circle"></i></span>
                        <span class="feature-text"><strong>Perfiles académicos:</strong> Consulta datos, historial de notas y estado del estudiante.</span>
                    </div>
                    
                    <div class="feature-item">
                        <span class="feature-icon"><i class="fas fa-chart-line"></i></span>
                        <span class="feature-text"><strong>Registro de notas:</strong> Ingresa calificaciones, evalúa y promueve automáticamente.</span>
                    </div>
                    
                    <div class="feature-item">
                        <span class="feature-icon"><i class="fas fa-file-alt"></i></span>
                        <span class="feature-text"><strong>Certificados:</strong> Genera certificados oficiales para estudiantes que completan el último año.</span>
                    </div>
                    
                    <div class="feature-item">
                        <span class="feature-icon"><i class="fas fa-filter"></i></span>
                        <span class="feature-text"><strong>Listados filtrados:</strong> Visualiza estudiantes por especialidad y grado.</span>
                    </div>
                    
                    <div class="feature-item">
                        <span class="feature-icon"><i class="fas fa-compass"></i></span>
                        <span class="feature-text"><strong>Menú de navegación:</strong> Accede a todos los módulos desde cualquier página.</span>
                    </div>
                </div>
                
                <div class="final-message">
                    <p class="final-text">🚀 Este sistema está diseñado para crecer contigo. ¡Bienvenido a una nueva era académica!</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <p>&copy; 2024 SIGA - Sistema de Información y Gestión Académica. Todos los derechos reservados.</p>
        </footer>
    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>
    <script>
        // JavaScript para interactividad básica
        document.addEventListener('DOMContentLoaded', function() {
            // Actualizar hora en tiempo real
            function actualizarHora() {
                const ahora = new Date();
                const fecha = ahora.toLocaleDateString('es-ES', { year: 'numeric', month: '2-digit', day: '2-digit' });
                let horas = ahora.getHours();
                let minutos = ahora.getMinutes();
                let ampm = horas >= 12 ? 'PM' : 'AM';
                horas = horas % 12;
                horas = horas ? horas : 12; // 0 should be 12
                minutos = minutos < 10 ? '0' + minutos : minutos;
                const hora12 = horas + ':' + minutos + ' ' + ampm;
                document.querySelector('.date-time').textContent = fecha + ' - ' + hora12;
            }
            actualizarHora();
            setInterval(actualizarHora, 60000);

            // Animación para los elementos de características
            const featureItems = document.querySelectorAll('.feature-item');
            
            featureItems.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.1}s`;
            });

            // Efecto hover mejorado para las tarjetas de estadísticas
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>