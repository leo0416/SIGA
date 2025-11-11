<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro Masivo de Notas Finales</title>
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
    
    .notes-animation {
      font-size: clamp(2rem, 6vw, 3rem);
      animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
    
    /* Estilos específicos para la tabla de notas */
    .nota-input {
        width: 70px;
        text-align: center;
        padding: 6px 8px;
        font-size: 0.85rem;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .nota-input:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        transform: scale(1.05);
    }
    
    .table th {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        position: sticky;
        top: 0;
        font-size: 0.8rem;
        padding: 12px 8px;
        border: none;
        font-weight: 600;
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
        min-width: 70px;
        max-width: 80px;
        overflow: hidden;
        text-overflow: ellipsis;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    }
    
    .table-container {
        max-height: 65vh;
        overflow: auto;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    
    .aprobado { 
        background: linear-gradient(135deg, #d4edda, #c3e6cb) !important; 
        border-left: 4px solid var(--success-color);
    }
    
    .reprobado { 
        background: linear-gradient(135deg, #f8d7da, #f5c6cb) !important; 
        border-left: 4px solid var(--danger-color);
    }
    
    .promocion-pendiente { 
        background: linear-gradient(135deg, #fff3cd, #ffeaa7) !important; 
        border-left: 4px solid var(--warning-color);
    }
    
    .table td {
        padding: 8px 6px;
        vertical-align: middle;
        border-bottom: 1px solid #e9ecef;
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
    
    .asignatura-cell {
        min-width: 70px;
        text-align: center;
        padding: 6px 4px;
        background: white;
    }
    
    .estado-column {
        min-width: 100px;
        text-align: center;
        position: sticky;
        right: 0;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        z-index: 1;
        border-left: 2px solid #dee2e6;
    }
    
    .info-card {
        background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        border: none;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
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
    
    .leyenda-container {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 1rem;
        border-radius: 10px;
        margin: 1rem 0;
        border-left: 4px solid var(--accent-color);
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
    
    .mobile-nota-input {
        width: 100%;
        max-width: 80px;
        text-align: center;
        padding: 0.4rem;
        font-size: 0.85rem;
        border: 2px solid #e9ecef;
        border-radius: 6px;
        transition: all 0.3s ease;
    }
    
    .mobile-nota-input:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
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
        
        .leyenda-container {
            font-size: 0.85rem;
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
        
        .mobile-nota-input {
            max-width: 70px;
        }
        
        .info-card {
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
    
    /* Mejoras para accesibilidad */
    @media (prefers-reduced-motion: reduce) {
        .btn-primary-custom:hover,
        .btn-success-custom:hover,
        .btn-warning-custom:hover {
            transform: none;
        }
        
        .notes-animation {
            animation: none;
        }
        
        .nota-input:focus {
            transform: none;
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
                    <div class="notes-animation">
                        <i class="fas fa-table"></i>
                    </div>
                </div>
                <h2>Registro Masivo de Notas Finales</h2>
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
                                <div class="stat-number"><?= count($estudiantes) ?></div>
                                <div class="stat-label">Total Estudiantes</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number"><?= count($asignaturas) ?></div>
                                <div class="stat-label">Total Asignaturas</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number text-success"><?= $estudiantes_completos ?></div>
                                <div class="stat-label">Estudiantes Completos</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number text-warning"><?= $estudiantes_incompletos ?></div>
                                <div class="stat-label">Estudiantes Incompletos</div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (isset($_GET['success']) && $_GET['success'] == '1' && isset($_SESSION['mensaje_exito'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= $_SESSION['mensaje_exito'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['mensaje_exito']); ?>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?= $error ?>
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
                    <!-- FORMULARIO PRINCIPAL -->
                    <form method="POST" id="formNotas">
                        <input type="hidden" name="registrar_notas" value="1">
                        
                        <!-- Sección de Instrucciones -->
                        <div class="info-card">
                            <h5><i class="fas fa-lightbulb me-2"></i>Instrucciones</h5>
                            <p class="mb-0">Ingrese las notas finales (0-100) para cada estudiante y asignatura. Los estudiantes serán promovidos automáticamente cuando TODAS sus asignaturas tengan una calificación ≥ 60 puntos.</p>
                        </div>

                        <!-- Sección de la Tabla (Desktop) -->
                        <div class="section-card table-container">
                            <div class="section-header">
                                <h4><i class="fas fa-edit"></i>Registro de Notas</h4>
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
                                                <th class="estado-column">Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($estudiantes as $estudiante): 
                                                $todas_notas_ingresadas = true;
                                                $todas_aprobadas = true;
                                                $tiene_notas = false;
                                                
                                                foreach ($asignaturas as $asignatura) {
                                                    $nota_existente = isset($notas_existentes[$estudiante['id']][$asignatura['id']]) ? $notas_existentes[$estudiante['id']][$asignatura['id']] : null;
                                                    if ($nota_existente !== null) {
                                                        $tiene_notas = true;
                                                        if ($nota_existente < 60) {
                                                            $todas_aprobadas = false;
                                                        }
                                                    } else {
                                                        $todas_notas_ingresadas = false;
                                                        $todas_aprobadas = false;
                                                    }
                                                }
                                                
                                                $clase_fila = '';
                                                if ($todas_notas_ingresadas) {
                                                    $clase_fila = $todas_aprobadas ? 'aprobado' : 'reprobado';
                                                } elseif ($tiene_notas) {
                                                    $clase_fila = 'promocion-pendiente';
                                                }
                                            ?>
                                                <tr class="<?= $clase_fila ?>">
                                                    <td class="estudiante-column">
                                                        <div class="nombre-estudiante">
                                                            <?= htmlspecialchars($estudiante['nombre'] . ' ' . $estudiante['apellidos']) ?>
                                                        </div>
                                                        <div class="ci-estudiante">
                                                            <?= htmlspecialchars($estudiante['carnet_identidad']) ?>
                                                        </div>
                                                    </td>
                                                    <?php foreach ($asignaturas as $asignatura): 
                                                        $nota_existente = isset($notas_existentes[$estudiante['id']][$asignatura['id']]) ? $notas_existentes[$estudiante['id']][$asignatura['id']] : '';
                                                    ?>
                                                        <td class="asignatura-cell">
                                                            <input type="number" 
                                                                   name="notas[<?= $estudiante['id'] ?>_<?= $asignatura['id'] ?>]" 
                                                                   class="form-control nota-input" 
                                                                   min="0" 
                                                                   max="100" 
                                                                   step="0.01" 
                                                                   value="<?= $nota_existente ?>" 
                                                                   placeholder="--"
                                                                   title="Nota para <?= htmlspecialchars($asignatura['nombre']) ?>">
                                                        </td>
                                                    <?php endforeach; ?>
                                                    <td class="estado-column">
                                                        <?php if ($todas_notas_ingresadas): ?>
                                                            <?php if ($todas_aprobadas): ?>
                                                                <span class="badge bg-success estado-badge">✅ Aprobado</span>
                                                            <?php else: ?>
                                                                <span class="badge bg-danger estado-badge">❌ Reprobado</span>
                                                            <?php endif; ?>
                                                        <?php elseif ($tiene_notas): ?>
                                                            <span class="badge bg-warning estado-badge">⏳ Pendiente</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary estado-badge">📝 Sin notas</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Leyenda de Asignaturas -->
                                <div class="leyenda-container">
                                    <strong><i class="fas fa-list me-2"></i>Leyenda de asignaturas:</strong>
                                    <?php 
                                    $leyenda = array();
                                    foreach ($asignaturas as $asignatura) {
                                        $nombre = $asignatura['nombre'];
                                        $abreviatura = $nombre;
                                        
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
                                            if (stripos($nombre, $palabra) !== false) {
                                                $abreviatura = str_ireplace($palabra, $abrev, $nombre);
                                                break;
                                            }
                                        }
                                        
                                        if (strlen($abreviatura) > 12) {
                                            $palabras = explode(' ', $nombre);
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
                                        
                                        $leyenda[] = "<strong>" . htmlspecialchars($abreviatura) . ":</strong> " . htmlspecialchars($nombre);
                                    }
                                    echo '<div class="mt-2">' . implode(' | ', $leyenda) . '</div>';
                                    ?>
                                </div>
                            </div>
                        </div>

                        <!-- Sección de Cards (Móviles) -->
                        <div class="estudiantes-cards-container">
                            <div class="section-card">
                                <div class="section-header">
                                    <h4><i class="fas fa-edit"></i>Registro de Notas</h4>
                                </div>
                                <div class="section-body">
                                    <?php foreach ($estudiantes as $estudiante): 
                                        $todas_notas_ingresadas = true;
                                        $todas_aprobadas = true;
                                        $tiene_notas = false;
                                        
                                        foreach ($asignaturas as $asignatura) {
                                            $nota_existente = isset($notas_existentes[$estudiante['id']][$asignatura['id']]) ? $notas_existentes[$estudiante['id']][$asignatura['id']] : null;
                                            if ($nota_existente !== null) {
                                                $tiene_notas = true;
                                                if ($nota_existente < 60) {
                                                    $todas_aprobadas = false;
                                                }
                                            } else {
                                                $todas_notas_ingresadas = false;
                                                $todas_aprobadas = false;
                                            }
                                        }
                                        
                                        $status_class = '';
                                        $status_text = '';
                                        if ($todas_notas_ingresadas) {
                                            $status_class = $todas_aprobadas ? 'bg-success' : 'bg-danger';
                                            $status_text = $todas_aprobadas ? '✅ Aprobado' : '❌ Reprobado';
                                        } elseif ($tiene_notas) {
                                            $status_class = 'bg-warning';
                                            $status_text = '⏳ Pendiente';
                                        } else {
                                            $status_class = 'bg-secondary';
                                            $status_text = '📝 Sin notas';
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
                                                <span class="badge <?= $status_class ?> estudiante-status">
                                                    <?= $status_text ?>
                                                </span>
                                            </div>
                                            
                                            <div class="asignaturas-grid">
                                                <?php foreach ($asignaturas as $asignatura): 
                                                    $nota_existente = isset($notas_existentes[$estudiante['id']][$asignatura['id']]) ? $notas_existentes[$estudiante['id']][$asignatura['id']] : '';
                                                    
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
                                                        <input type="number" 
                                                               name="notas[<?= $estudiante['id'] ?>_<?= $asignatura['id'] ?>]" 
                                                               class="form-control mobile-nota-input" 
                                                               min="0" 
                                                               max="100" 
                                                               step="0.01" 
                                                               value="<?= $nota_existente ?>" 
                                                               placeholder="--"
                                                               title="Nota para <?= htmlspecialchars($asignatura['nombre']) ?>">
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
                            <a href="<?= $base_url ?>/secretaria/estudiantes/listado?especialidad=<?= $especialidad_id ?>&grado=<?= $grado ?>" class="btn btn-secondary btn-lg me-3">
                                <i class="fas fa-arrow-left me-2"></i>Volver al Listado
                            </a>
                            <a href="<?= $base_url ?>/secretaria/notas/procesar-promociones?especialidad=<?= $especialidad_id ?>&grado=<?= $grado ?>" class="btn btn-warning-custom btn-lg me-3">
                                <i class="fas fa-graduation-cap me-2"></i>Procesar Promociones
                            </a>
                            <button type="button" class="btn btn-success-custom btn-lg" onclick="mostrarModal()">
                                <i class="fas fa-save me-2"></i>Guardar Todas las Notas
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- MODAL FUERA DEL FORMULARIO -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="confirmModalLabel">
                        <i class="fas fa-save me-2"></i>Confirmar Registro de Notas
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-chart-bar me-2"></i>Resumen Actual</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Estudiantes:</strong> <?= count($estudiantes) ?><br>
                                <strong>Asignaturas:</strong> <?= count($asignaturas) ?><br>
                                <strong>Notas posibles:</strong> <?= $total_notas_posibles ?>
                            </div>
                            <div class="col-md-6">
                                <strong class="text-success">✅ Ingresadas:</strong> <?= $notas_ingresadas ?><br>
                                <strong class="text-warning">⏳ Faltantes:</strong> <?= $notas_faltantes ?><br>
                                <strong class="text-info">📝 Completos:</strong> <?= $estudiantes_completos ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-warning">
                        <strong><i class="fas fa-exclamation-triangle me-2"></i>¿Está seguro de guardar todas las notas?</strong><br>
                        Esta acción actualizará los registros existentes y no se puede deshacer.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <button type="button" class="btn btn-success-custom" onclick="enviarFormulario()">
                        <i class="fas fa-check me-2"></i>Sí, Guardar Notas
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= $base_url ?>/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para mostrar el modal
        function mostrarModal() {
            // Validar que haya al menos una nota ingresada antes de mostrar el modal
            let algunaNotaIngresada = false;
            const inputs = document.querySelectorAll('.nota-input, .mobile-nota-input');
            
            inputs.forEach(input => {
                if (input.value.trim() !== '') {
                    algunaNotaIngresada = true;
                }
            });
            
            if (!algunaNotaIngresada) {
                alert('Debe ingresar al menos una nota para proceder.');
                return;
            }
            
            // Mostrar el modal usando Bootstrap
            const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
            modal.show();
        }

        // Función para enviar el formulario
        function enviarFormulario() {
            // Cerrar el modal primero
            const modal = bootstrap.Modal.getInstance(document.getElementById('confirmModal'));
            modal.hide();
            
            // Enviar el formulario
            document.getElementById('formNotas').submit();
        }

        // Validación del formulario
        document.getElementById('formNotas')?.addEventListener('submit', function(e) {
            let algunaNotaIngresada = false;
            let notasInvalidas = false;
            
            const inputs = document.querySelectorAll('.nota-input, .mobile-nota-input');
            inputs.forEach(input => {
                const valor = input.value.trim();
                if (valor !== '') {
                    algunaNotaIngresada = true;
                    const nota = parseFloat(valor);
                    if (isNaN(nota) || nota < 0 || nota > 100) {
                        notasInvalidas = true;
                        input.style.borderColor = 'red';
                    } else {
                        input.style.borderColor = '';
                    }
                }
            });
            
            if (!algunaNotaIngresada) {
                e.preventDefault();
                alert('Debe ingresar al menos una nota para proceder.');
                return false;
            }
            
            if (notasInvalidas) {
                e.preventDefault();
                alert('Todas las notas deben ser valores numéricos entre 0 y 100.');
                return false;
            }
        });

        // Mejorar UX
        document.querySelectorAll('.nota-input, .mobile-nota-input').forEach((input, index, inputs) => {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const nextIndex = index + 1;
                    if (nextIndex < inputs.length) {
                        inputs[nextIndex].focus();
                    }
                }
            });
            
            input.addEventListener('focus', function() {
                this.select();
            });
        });
    </script>
</body>
</html>