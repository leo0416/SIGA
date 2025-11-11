<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Procesar Promociones</title>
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
      --success-color: #28a745;
      --warning-color: #f39c12;
      --danger-color: #e74c3c;
      --info-color: #17a2b8;
    }
    
    * {
      box-sizing: border-box;
    }
    
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
      margin: 0;
      padding: 0;
    }
    
    .main-container {
      max-width: 1800px;
      margin: 0 auto;
      padding: 15px;
      width: 100%;
    }
    
    .card-main {
      border: none;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
      background: rgba(255, 255, 255, 0.95);
      overflow: hidden;
      margin-bottom: 2rem;
      width: 100%;
      position: relative;
      z-index: 1;
    }
    
    .card-header-custom {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      padding: clamp(1.2rem, 3vw, 2rem);
      text-align: center;
      border-bottom: none;
    }
    
    .card-header-custom h2 {
      margin: 0;
      font-weight: 600;
      font-size: clamp(1.5rem, 4vw, 2rem);
      line-height: 1.3;
    }
    
    .card-body-custom {
      padding: clamp(1.2rem, 3vw, 2rem);
    }
    
    .btn-primary-custom {
      background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
      border: none;
      border-radius: 10px;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-size: clamp(0.9rem, 2vw, 1rem);
      width: 100%;
      max-width: 250px;
      text-decoration: none;
    }
    
    .btn-primary-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
      color: white;
    }
    
    .btn-success-custom {
      background: linear-gradient(135deg, var(--success-color), #20c997);
      border: none;
      border-radius: 10px;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-size: clamp(0.9rem, 2vw, 1rem);
      width: 100%;
      max-width: 250px;
    }
    
    .btn-success-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
      color: white;
    }
    
    .btn-warning-custom {
      background: linear-gradient(135deg, var(--warning-color), #e9b949);
      border: none;
      border-radius: 10px;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-size: clamp(0.9rem, 2vw, 1rem);
      width: 100%;
      max-width: 250px;
    }
    
    .btn-warning-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
      color: white;
    }
    
    .btn-danger-custom {
      background: linear-gradient(135deg, var(--danger-color), #e95c4c);
      border: none;
      border-radius: 10px;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-size: clamp(0.9rem, 2vw, 1rem);
      width: 100%;
      max-width: 250px;
    }
    
    .btn-danger-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
      color: white;
    }
    
    .section-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
      padding: 0;
      margin-bottom: 2rem;
      border: 1px solid rgba(0, 0, 0, 0.05);
      width: 100%;
    }
    
    .section-header {
      background: linear-gradient(135deg, #f8f9fa, #e9ecef);
      padding: 1.25rem 1.5rem;
      border-bottom: 1px solid #e9ecef;
      border-radius: 15px 15px 0 0;
    }
    
    .section-header h4 {
      color: var(--primary-color);
      margin: 0;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: clamp(1rem, 2.5vw, 1.25rem);
    }
    
    .section-body {
      padding: 1.5rem;
    }
    
    .animation-container {
      text-align: center;
      margin: 1rem 0;
    }
    
    .promotion-animation {
      font-size: clamp(2rem, 6vw, 3rem);
      animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
    
    /* Estilos específicos para la tabla */
    .table th {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        position: sticky;
        top: 0;
        font-size: 0.8rem;
        padding: 12px 8px;
        border: none;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
    }
    
    .estudiante-column {
        position: sticky;
        left: 0;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        z-index: 2;
        min-width: 200px;
        max-width: 200px;
        font-size: 0.85rem;
        padding: 10px 12px;
        border-right: 2px solid #dee2e6;
    }
    
    .asignatura-header {
        text-align: center;
        white-space: nowrap;
        font-size: 0.75rem;
        font-weight: bold;
        padding: 12px 6px;
        min-width: 80px;
        max-width: 100px;
        overflow: hidden;
        text-overflow: ellipsis;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    }
    
    .table-container {
        max-height: 60vh;
        overflow: auto;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    
    .table td {
        padding: 8px 6px;
        vertical-align: middle;
        border-bottom: 1px solid #e9ecef;
        text-align: center;
    }
    
    .nombre-estudiante {
        font-weight: 600;
        font-size: 0.85rem;
        line-height: 1.2;
        color: var(--primary-color);
    }
    
    .ci-estudiante {
        font-size: 0.75rem;
        color: #6c757d;
        line-height: 1.2;
    }
    
    .estado-badge {
        font-size: 0.7rem;
        padding: 6px 10px;
        border-radius: 20px;
        font-weight: 600;
    }
    
    .accion-column {
        min-width: 120px;
        text-align: center;
    }
    
    .info-card {
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        border: none;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .warning-card {
        background: linear-gradient(135deg, #fff3cd, #ffeaa7);
        border: none;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border-left: 4px solid var(--warning-color);
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
        margin: 1.5rem 0;
    }
    
    .stat-card {
        background: white;
        padding: 1rem;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-left: 4px solid var(--secondary-color);
    }
    
    .stat-number {
        font-size: clamp(1.2rem, 3vw, 1.5rem);
        font-weight: bold;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }
    
    .stat-label {
        font-size: clamp(0.8rem, 2vw, 0.85rem);
        color: #6c757d;
        font-weight: 500;
    }
    
    .nota-aprobada {
        background: linear-gradient(135deg, #d4edda, #c3e6cb) !important;
        font-weight: bold;
        color: #155724;
        border-radius: 6px;
    }
    
    .nota-reprobada {
        background: linear-gradient(135deg, #f8d7da, #f5c6cb) !important;
        font-weight: bold;
        color: #721c24;
        border-radius: 6px;
    }
    
    .nota-faltante {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef) !important;
        color: #6c757d;
        font-style: italic;
        border-radius: 6px;
    }
    
    .header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    /* Cards para móviles */
    .estudiante-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-left: 4px solid var(--accent-color);
    }
    
    .estudiante-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .estudiante-name {
        font-weight: bold;
        color: var(--primary-color);
        font-size: 1rem;
        line-height: 1.3;
    }
    
    .estudiante-ci {
        font-size: 0.9rem;
        color: #6c757d;
    }
    
    .estudiante-status {
        font-size: 0.8rem;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-weight: 600;
    }
    
    .asignaturas-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 0.8rem;
        margin-top: 1rem;
    }
    
    .asignatura-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.3rem;
        padding: 0.8rem;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }
    
    .asignatura-label {
        font-size: 0.7rem;
        font-weight: 600;
        color: var(--primary-color);
        text-align: center;
        line-height: 1.2;
    }
    
    .nota-display {
        font-weight: bold;
        padding: 0.3rem 0.6rem;
        border-radius: 6px;
        font-size: 0.85rem;
        text-align: center;
        min-width: 40px;
    }
    
    .actions-container {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 2px solid #f1f3f4;
        flex-wrap: wrap;
    }
    
    /* Media Queries específicas */
    @media (max-width: 1200px) {
        .card-body-custom {
            padding: 1.2rem;
        }
        
        .section-body {
            padding: 1.2rem;
        }
        
        .estudiante-column {
            min-width: 180px;
            max-width: 180px;
        }
    }
    
    @media (max-width: 992px) {
        .main-container {
            padding: 10px;
        }
        
        .card-body-custom {
            padding: 1rem;
        }
        
        .section-body {
            padding: 1rem;
        }
        
        .table-container {
            max-height: 50vh;
        }
        
        .estudiante-column {
            min-width: 160px;
            max-width: 160px;
        }
        
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .asignatura-header {
            min-width: 60px;
            max-width: 60px;
            font-size: 0.7rem;
        }
    }
    
    @media (max-width: 768px) {
        .card-header-custom {
            padding: 1rem;
        }
        
        .card-header-custom h2 {
            font-size: 1.4rem;
        }
        
        .table-container {
            display: none; /* Ocultamos tabla en móviles */
        }
        
        .estudiantes-cards-container {
            display: block; /* Mostramos cards en móviles */
        }
        
        .actions-container {
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
        }
        
        .btn-primary-custom,
        .btn-success-custom,
        .btn-warning-custom {
            max-width: 100%;
        }
        
        .section-header h4 {
            font-size: 1.1rem;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 0.8rem;
        }
        
        .asignaturas-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .header-actions {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
    }
    
    @media (min-width: 769px) {
        .estudiantes-cards-container {
            display: none; /* Ocultamos cards en desktop */
        }
    }
    
    @media (max-width: 576px) {
        .main-container {
            padding: 8px;
        }
        
        .card-body-custom {
            padding: 0.8rem;
        }
        
        .section-body {
            padding: 0.8rem;
        }
        
        .estudiante-card {
            padding: 1rem;
            margin-bottom: 0.8rem;
        }
        
        .estudiante-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
        
        .asignaturas-grid {
            grid-template-columns: 1fr;
        }
        
        .asignatura-item {
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            padding: 0.6rem;
        }
        
        .asignatura-label {
            font-size: 0.75rem;
            text-align: left;
            flex: 1;
        }
        
        .nota-display {
            min-width: 35px;
            font-size: 0.8rem;
        }
        
        .info-card {
            padding: 1rem;
        }
        
        .warning-card {
            padding: 1rem;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .modal-header,
        .modal-footer {
            padding: 1rem;
        }
    }
    
    @media (max-width: 400px) {
        .estudiante-name {
            font-size: 0.9rem;
        }
        
        .estudiante-status {
            font-size: 0.75rem;
            padding: 0.3rem 0.6rem;
        }
        
        .stat-card {
            padding: 0.8rem;
        }
        
        .stat-number {
            font-size: 1.1rem;
        }
        
        .asignatura-item {
            padding: 0.5rem;
        }
    }
    
    /* FIX PARA EL MODAL - Aseguramos que esté por encima de todo */
    .modal-backdrop {
        z-index: 1040 !important;
    }
    
    .modal {
        z-index: 1050 !important;
    }

    /* Aseguramos que los elementos dentro del modal tengan el z-index correcto */
    .modal-content {
        position: relative;
        z-index: 1060;
    }

    /* Mejoras para accesibilidad */
    @media (prefers-reduced-motion: reduce) {
        .btn-primary-custom:hover,
        .btn-success-custom:hover,
        .btn-warning-custom:hover {
            transform: none;
        }
        
        .promotion-animation {
            animation: none;
        }
    }
    
    /* Mejoras para impresión */
    @media print {
        .btn-primary-custom,
        .btn-success-custom,
        .btn-warning-custom,
        .actions-container {
            display: none !important;
        }
        
        .card-main {
            box-shadow: none;
            background: white;
        }
    }
    </style>
</head>
<body>
  <?php require dirname(__DIR__, 2) . '/layouts/menu_secretaria.php'; ?>

    <div class="main-container">
        <!-- Header Animado -->
        <div class="card-main mb-4">
            <div class="card-header-custom">
                <div class="animation-container">
                    <div class="promotion-animation">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                </div>
                <h2>Procesar Promociones</h2>
                <div class="subtitle">Sistema de Gestión Académica - Panel de Control</div>
            </div>
        </div>

        <!-- Contenido Principal -->
        <div class="card-main">
            <div class="card-body-custom">
                
                <!-- Sección de Información -->
                <div class="section-card">
                    <div class="section-header">
                        <h4><i class="fas fa-info-circle"></i>Información del Grupo</h4>
                    </div>
                    <div class="section-body">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Especialidad:</strong> 
                                <span class="text-primary fw-bold"><?= htmlspecialchars($especialidad['nombre']) ?></span>
                            </div>
                            <div class="col-md-6">
                                <strong>Grado:</strong> 
                                <span class="text-primary fw-bold"><?= $grado ?>º año</span>
                            </div>
                        </div>
                        
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-number"><?= $total_estudiantes ?></div>
                                <div class="stat-label">Total Estudiantes</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number text-success"><?= $listos_promocion ?></div>
                                <div class="stat-label">Listos para Promoción</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number text-warning"><?= $faltan_notas ?></div>
                                <div class="stat-label">Faltan Notas</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number text-danger"><?= $no_promocionables ?></div>
                                <div class="stat-label">No Promocionables</div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (isset($_GET['success']) && $_GET['success'] == '1' && isset($_SESSION['resultado_promociones'])): 
                    $resultado = $_SESSION['resultado_promociones'];
                ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <h5 class="alert-heading">✅ Procesamiento Completado</h5>
                        <p class="mb-1"><strong>Promovidos/Graduados:</strong> <?= $resultado['promovidos'] ?></p>
                        <p class="mb-1"><strong>Reprobados:</strong> <?= $resultado['reprobados'] ?></p>
                        
                        <?php if (!empty($resultado['estudiantes'])): ?>
                            <hr>
                            <h6 class="mb-2">Detalle por estudiante:</h6>
                            <ul class="mb-0">
                                <?php foreach ($resultado['estudiantes'] as $est): ?>
                                    <li><strong><?= htmlspecialchars($est['nombre']) ?></strong> (CI: <?= htmlspecialchars($est['ci']) ?>) - 
                                        <span class="badge <?= $est['estado'] == 'GRADUADO' || $est['estado'] == 'PROMOVIDO' ? 'bg-success' : 'bg-danger' ?>">
                                            <?= htmlspecialchars($est['estado']) ?>
                                        </span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['resultado_promociones']); ?>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (empty($estudiantes)): ?>
                    <div class="alert alert-warning text-center py-4">
                        <i class="fas fa-users-slash fa-2x mb-3"></i>
                        <h5>No hay estudiantes activos en este grado y especialidad.</h5>
                    </div>
                <?php elseif (empty($asignaturas)): ?>
                    <div class="alert alert-warning text-center py-4">
                        <i class="fas fa-book fa-2x mb-3"></i>
                        <h5>No hay asignaturas definidas para este grado y especialidad.</h5>
                    </div>
                <?php else: ?>
                    
                    <!-- Sección de Advertencia -->
                    <div class="warning-card">
                        <h5><i class="fas fa-exclamation-triangle me-2"></i>Importante</h5>
                        <p class="mb-0">Este proceso promoverá/graduará automáticamente a los estudiantes que tengan 
                        <strong>TODAS</strong> sus asignaturas con nota ≥ 60. Los estudiantes que no tengan todas las notas registradas 
                        o tengan alguna nota < 60 permanecerán en el mismo grado.</p>
                    </div>

                    <!-- Sección de la Tabla (Desktop) -->
                    <div class="section-card table-container">
                        <div class="section-header">
                            <h4><i class="fas fa-list"></i>Estado de Estudiantes</h4>
                        </div>
                        <div class="section-body p-0">
                            <div class="table-container">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th class="estudiante-column">Estudiante / CI</th>
                                            <?php foreach ($asignaturas as $asignatura): 
                                                $nombre_asignatura = $asignatura['nombre'];
                                                $abreviatura = $nombre_asignatura;
                                                
                                                $abreviaturas = array(
                                                    'programación' => 'Prog',
                                                    'matemática' => 'Mat',
                                                    'contabilidad' => 'Cont',
                                                    'administración' => 'Admin',
                                                    'electrónica' => 'Elect',
                                                    'agronomía' => 'Agro',
                                                    'sistemas' => 'Sist',
                                                    'redes' => 'Redes',
                                                    'base de datos' => 'BD',
                                                    'desarrollo web' => 'Web',
                                                    'seguridad' => 'Seg',
                                                    'proyecto' => 'Proy'
                                                );
                                                
                                                foreach ($abreviaturas as $palabra => $abrev) {
                                                    if (stripos($nombre_asignatura, $palabra) !== false) {
                                                        $abreviatura = str_ireplace($palabra, $abrev, $nombre_asignatura);
                                                        break;
                                                    }
                                                }
                                                
                                                if (strlen($abreviatura) > 12) {
                                                    $palabras = explode(' ', $nombre_asignatura);
                                                    $abreviatura = '';
                                                    foreach ($palabras as $palabra) {
                                                        if (strlen($palabra) > 0) {
                                                            $abreviatura .= strtoupper(substr($palabra, 0, 1));
                                                        }
                                                    }
                                                    if (strlen($abreviatura) > 4) {
                                                        $abreviatura = substr($abreviatura, 0, 4);
                                                    }
                                                }
                                            ?>
                                                <th class="asignatura-header" title="<?= htmlspecialchars($nombre_asignatura) ?>">
                                                    <?= htmlspecialchars($abreviatura) ?>
                                                </th>
                                            <?php endforeach; ?>
                                            <th class="asignatura-header">Estado</th>
                                            <th class="asignatura-header">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($estudiantes as $estudiante): 
                                            $info = $estudiantes_info[$estudiante['id']];
                                        ?>
                                            <tr>
                                                <td class="estudiante-column">
                                                    <div class="nombre-estudiante">
                                                        <?= htmlspecialchars($estudiante['nombre'] . ' ' . $estudiante['apellidos']) ?>
                                                    </div>
                                                    <div class="ci-estudiante">
                                                        <?= htmlspecialchars($estudiante['carnet_identidad']) ?>
                                                    </div>
                                                </td>
                                                <?php foreach ($asignaturas as $asignatura): 
                                                    $nota = isset($info['notas'][$asignatura['nombre']]) ? $info['notas'][$asignatura['nombre']] : null;
                                                    $clase = 'nota-faltante';
                                                    if ($nota !== null) {
                                                        $clase = $nota >= 60 ? 'nota-aprobada' : 'nota-reprobada';
                                                    }
                                                ?>
                                                    <td class="<?= $clase ?>">
                                                        <?= $nota !== null ? $nota : '--' ?>
                                                    </td>
                                                <?php endforeach; ?>
                                                <td>
                                                    <?php if ($info['tiene_todas_notas']): ?>
                                                        <?php if ($info['todas_aprobadas']): ?>
                                                            <span class="badge bg-success estado-badge">✅ Listo para promoción</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger estado-badge">❌ No promocionable</span>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning estado-badge">⏳ Faltan notas</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="accion-column">
                                                    <?php if ($info['tiene_todas_notas'] && $info['todas_aprobadas']): ?>
                                                        <?php if ($grado == 3): ?>
                                                            <span class="badge bg-info estado-badge">🎓 Será graduado</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-info estado-badge">📈 Será promovido</span>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary estado-badge">⏸️ Sin cambios</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Sección de Cards (Móviles) -->
                    <div class="estudiantes-cards-container">
                        <div class="section-card">
                            <div class="section-header">
                                <h4><i class="fas fa-list"></i>Estado de Estudiantes</h4>
                            </div>
                            <div class="section-body">
                                <?php foreach ($estudiantes as $estudiante): 
                                    $info = $estudiantes_info[$estudiante['id']];
                                    
                                    $status_class = '';
                                    $status_text = '';
                                    $action_class = '';
                                    $action_text = '';
                                    
                                    if ($info['tiene_todas_notas']) {
                                        if ($info['todas_aprobadas']) {
                                            $status_class = 'bg-success';
                                            $status_text = '✅ Listo para promoción';
                                            if ($grado == 3) {
                                                $action_class = 'bg-info';
                                                $action_text = '🎓 Será graduado';
                                            } else {
                                                $action_class = 'bg-info';
                                                $action_text = '📈 Será promovido';
                                            }
                                        } else {
                                            $status_class = 'bg-danger';
                                            $status_text = '❌ No promocionable';
                                            $action_class = 'bg-secondary';
                                            $action_text = '⏸️ Sin cambios';
                                        }
                                    } else {
                                        $status_class = 'bg-warning';
                                        $status_text = '⏳ Faltan notas';
                                        $action_class = 'bg-secondary';
                                        $action_text = '⏸️ Sin cambios';
                                    }
                                ?>
                                    <div class="estudiante-card">
                                        <div class="estudiante-header">
                                            <div>
                                                <div class="estudiante-name">
                                                    <?= htmlspecialchars($estudiante['nombre'] . ' ' . $estudiante['apellidos']) ?>
                                                </div>
                                                <div class="estudiante-ci">
                                                    <?= htmlspecialchars($estudiante['carnet_identidad']) ?>
                                                </div>
                                            </div>
                                            <div>
                                                <span class="badge <?= $status_class ?> estudiante-status">
                                                    <?= $status_text ?>
                                                </span>
                                                <span class="badge <?= $action_class ?> estudiante-status mt-1">
                                                    <?= $action_text ?>
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <div class="asignaturas-grid">
                                            <?php foreach ($asignaturas as $asignatura): 
                                                $nota = isset($info['notas'][$asignatura['nombre']]) ? $info['notas'][$asignatura['nombre']] : null;
                                                
                                                $clase = 'nota-faltante';
                                                if ($nota !== null) {
                                                    $clase = $nota >= 60 ? 'nota-aprobada' : 'nota-reprobada';
                                                }
                                                
                                                $nombre_asignatura = $asignatura['nombre'];
                                                $abreviatura = $nombre_asignatura;
                                                
                                                $abreviaturas = array(
                                                    'programación' => 'Prog',
                                                    'matemática' => 'Mat',
                                                    'contabilidad' => 'Cont',
                                                    'administración' => 'Admin',
                                                    'electrónica' => 'Elect',
                                                    'agronomía' => 'Agro',
                                                    'sistemas' => 'Sist',
                                                    'redes' => 'Redes',
                                                    'base de datos' => 'BD',
                                                    'desarrollo web' => 'Web',
                                                    'seguridad' => 'Seg',
                                                    'proyecto' => 'Proy'
                                                );
                                                
                                                foreach ($abreviaturas as $palabra => $abrev) {
                                                    if (stripos($nombre_asignatura, $palabra) !== false) {
                                                        $abreviatura = str_ireplace($palabra, $abrev, $nombre_asignatura);
                                                        break;
                                                    }
                                                }
                                                
                                                if (strlen($abreviatura) > 12) {
                                                    $palabras = explode(' ', $nombre_asignatura);
                                                    $abreviatura = '';
                                                    foreach ($palabras as $palabra) {
                                                        if (strlen($palabra) > 0) {
                                                            $abreviatura .= strtoupper(substr($palabra, 0, 1));
                                                        }
                                                    }
                                                    if (strlen($abreviatura) > 4) {
                                                        $abreviatura = substr($abreviatura, 0, 4);
                                                    }
                                                }
                                            ?>
                                                <div class="asignatura-item">
                                                    <span class="asignatura-label" title="<?= htmlspecialchars($nombre_asignatura) ?>">
                                                        <?= htmlspecialchars($abreviatura) ?>
                                                    </span>
                                                    <span class="nota-display <?= $clase ?>">
                                                        <?= $nota !== null ? $nota : '--' ?>
                                                    </span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="actions-container">
                        <a href="<?= $base_url ?>/secretaria/notas/registro-masivo?especialidad=<?= $especialidad_id ?>&grado=<?= $grado ?>" class="btn btn-secondary btn-lg">
                            <i class="fas fa-arrow-left me-2"></i>Volver a Notas
                        </a>
                        <button type="button" class="btn btn-warning-custom btn-lg" data-bs-toggle="modal" data-bs-target="#confirmModal">
                            <i class="fas fa-graduation-cap me-2"></i>Ejecutar Procesamiento
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- FORMULARIO PRINCIPAL - MOVIDO FUERA DEL CONTENEDOR PRINCIPAL -->
    <form method="POST" id="formPromociones">
        <input type="hidden" name="procesar_promociones" value="1">
    </form>

    <!-- MODAL DE CONFIRMACIÓN - MOVIDO FUERA DEL CONTENEDOR PRINCIPAL -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title" id="confirmModalLabel">
                        <i class="fas fa-graduation-cap me-2"></i>Confirmar Procesamiento de Promociones
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-chart-bar me-2"></i>Resumen del Procesamiento</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Total de estudiantes:</strong> <?= $total_estudiantes ?><br>
                                <strong class="text-success">✅ Listos para promoción:</strong> <?= $listos_promocion ?>
                            </div>
                            <div class="col-md-6">
                                <strong class="text-warning">⏳ Faltan notas:</strong> <?= $faltan_notas ?><br>
                                <strong class="text-danger">❌ No promocionables:</strong> <?= $no_promocionables ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <h6><i class="fas fa-list-check me-2"></i>Acciones que se realizarán:</h6>
                        <ul>
                            <?php if ($grado == 3): ?>
                                <li>Los <strong><?= $listos_promocion ?> estudiantes</strong> con todas las asignaturas aprobadas serán <strong>GRADUADOS</strong></li>
                            <?php else: ?>
                                <li>Los <strong><?= $listos_promocion ?> estudiantes</strong> con todas las asignaturas aprobadas serán <strong>PROMOVIDOS</strong> al grado <?= $grado + 1 ?></li>
                            <?php endif; ?>
                            <li>Los <strong><?= $no_promocionables ?> estudiantes</strong> con asignaturas reprobadas permanecerán en el mismo grado</li>
                            <li>Los <strong><?= $faltan_notas ?> estudiantes</strong> con notas faltantes permanecerán en el mismo grado</li>
                        </ul>
                    </div>

                    <div class="alert alert-warning mt-3">
                        <strong><i class="fas fa-exclamation-triangle me-2"></i>Esta acción es irreversible</strong><br>
                        Una vez ejecutado el procesamiento, los cambios en los grados de los estudiantes no se pueden deshacer automáticamente.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <button type="button" class="btn btn-warning-custom" onclick="document.getElementById('formPromociones').submit()">
                        <i class="fas fa-check me-2"></i>Sí, Proceder
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= $base_url ?>/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mostrar estadísticas en la consola para debugging
        console.log('Estadísticas de promoción:');
        console.log('- Total estudiantes: <?= $total_estudiantes ?>');
        console.log('- Listos para promoción: <?= $listos_promocion ?>');
        console.log('- Faltan notas: <?= $faltan_notas ?>');
        console.log('- No promocionables: <?= $no_promocionables ?>');

        // Script para manejar el modal correctamente
        document.addEventListener('DOMContentLoaded', function() {
            // Forzar el z-index del modal y backdrop si es necesario
            const modal = document.getElementById('confirmModal');
            if (modal) {
                modal.style.zIndex = '1060';
            }
            
            const backdrops = document.querySelectorAll('.modal-backdrop');
            backdrops.forEach(backdrop => {
                backdrop.style.zIndex = '1050';
            });
        });
    </script>
</body>
</html>