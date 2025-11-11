<?php
// Verificar autenticación y rol
if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: " . BASE_URL . "/");
    exit();
}

// Inicializar variables
$logs = $logs ?? [];
$usuarios_por_rol = $usuarios_por_rol ?? [];
$filtros = $filtros ?? [
    'usuario' => '',
    'fecha_inicio' => '',
    'fecha_fin' => ''
];
$filtrosActivos = $filtrosActivos ?? 0;

// Variables de paginación (deben venir del controlador)
$pagina_actual = $pagina_actual ?? 1;
$total_paginas = $total_paginas ?? 1;
$total_registros = $total_registros ?? 0;
$limite = $limite ?? 15;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de operaciones</title>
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
    }
    
    * {
      box-sizing: border-box;
    }
    
    body {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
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
    
    .dashboard-container {
      background: white;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
      padding: 2rem;
      margin-top: 1.5rem;
      width: 100%;
    }
    
    .section-title {
      color: var(--primary-color);
      font-weight: 600;
      margin-bottom: 1.5rem;
      position: relative;
      padding-bottom: 0.5rem;
      font-size: clamp(1.3rem, 3vw, 1.8rem);
    }
    
    .section-title:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 60px;
      height: 3px;
      background-color: var(--accent-color);
    }
    
    .filter-container {
      background: #f8f9fa;
      border-radius: 10px;
      padding: 1.5rem;
      margin-bottom: 2rem;
      border: 1px solid #e9ecef;
      width: 100%;
    }
    
    .form-label {
      font-weight: 500;
      color: var(--primary-color);
      margin-bottom: 0.5rem;
      font-size: clamp(0.9rem, 2vw, 1rem);
    }
    
    .form-control, .form-select {
      border-radius: 8px;
      border: 1px solid #dee2e6;
      padding: 0.6rem 0.75rem;
      transition: all 0.3s ease;
      width: 100%;
      font-size: clamp(0.9rem, 2vw, 1rem);
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--accent-color);
      box-shadow: 0 0 0 0.2rem rgba(26, 188, 156, 0.25);
    }
    
    .btn-filter {
      background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
      border: none;
      border-radius: 8px;
      padding: 0.6rem 1.2rem;
      font-weight: 500;
      transition: all 0.3s ease;
      color: white;
      width: 100%;
      font-size: clamp(0.9rem, 2vw, 1rem);
    }
    
    .btn-filter:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
      color: white;
    }
    
    .btn-reset {
      background: #6c757d;
      border: none;
      border-radius: 8px;
      padding: 0.6rem 1.2rem;
      font-weight: 500;
      transition: all 0.3s ease;
      color: white;
      width: 100%;
      font-size: clamp(0.9rem, 2vw, 1rem);
    }
    
    .btn-reset:hover {
      background: #5a6268;
      transform: translateY(-2px);
      color: white;
    }
    
    /* Estilos mejorados para la tabla */
    .table-container {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      background: white;
      margin-bottom: 2rem;
    }
    
    .table-responsive {
      border-radius: 12px;
    }
    
    .table thead {
      background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
      color: white;
    }
    
    .table th {
      border: none;
      padding: 1.25rem 1.5rem;
      font-weight: 600;
      font-size: 0.95rem;
      white-space: nowrap;
      position: relative;
    }
    
    .table th:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 2px;
      background: rgba(255, 255, 255, 0.3);
    }
    
    .table td {
      padding: 1.25rem 1.5rem;
      vertical-align: middle;
      border-color: #f1f3f4;
      font-size: 0.9rem;
      word-break: break-word;
      transition: background-color 0.2s ease;
    }
    
    .log-row:hover td {
      background-color: #f8f9fa;
    }
    
    /* Mejoras para la descripción del log */
    .log-desc {
      max-width: 400px;
      min-width: 250px;
    }
    
    .log-description-text {
      line-height: 1.5;
      font-size: 0.9rem;
      color: #555;
      word-wrap: break-word;
      white-space: normal;
    }
    
    /* Badge de rol mejorado */
    .badge-rol {
      background: linear-gradient(135deg, var(--accent-color), #16a085);
      color: white;
      padding: 0.5rem 0.8rem;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.8rem;
      display: inline-block;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .stats-card {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      border-radius: 8px;
      padding: 1.5rem;
      text-align: center;
      margin-bottom: 1.5rem;
    }
    
    .stats-card h3 {
      font-size: clamp(1.5rem, 4vw, 2rem);
      margin: 0.5rem 0;
    }
    
    .stats-card h5 {
      font-size: clamp(0.9rem, 2vw, 1rem);
      margin-bottom: 0.5rem;
    }
    
    /* Cards para logs en móviles */
    .log-card {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      border-left: 5px solid var(--accent-color);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .log-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
    }
    
    .log-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 1.2rem;
      flex-wrap: wrap;
      gap: 0.8rem;
    }
    
    .log-date {
      font-weight: bold;
      color: var(--primary-color);
      font-size: 1rem;
      display: flex;
      flex-direction: column;
    }
    
    .log-date .time {
      font-size: 0.85rem;
      color: #6c757d;
      margin-top: 0.2rem;
    }
    
    .log-user {
      font-weight: 700;
      color: var(--secondary-color);
      font-size: 1rem;
    }
    
    .log-details {
      display: grid;
      grid-template-columns: 1fr;
      gap: 0.8rem;
      margin-bottom: 1rem;
    }
    
    .log-detail {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.5rem 0;
      border-bottom: 1px solid #f1f3f4;
    }
    
    .detail-label {
      font-weight: 600;
      color: var(--primary-color);
      font-size: 0.9rem;
    }
    
    .detail-value {
      text-align: right;
      font-size: 0.9rem;
      font-weight: 500;
    }
    
    .log-description {
      margin-top: 1rem;
      padding-top: 1rem;
      border-top: 2px dashed #e9ecef;
    }
    
    .log-description .detail-label {
      font-size: 0.95rem;
      margin-bottom: 0.5rem;
      color: var(--dark-color);
    }
    
    /* Paginación */
    .pagination-container {
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 2rem 0 1rem 0;
      flex-wrap: wrap;
      gap: 1rem;
    }
    
    .pagination-info {
      color: var(--primary-color);
      font-weight: 500;
      font-size: 0.9rem;
    }
    
    .pagination {
      margin: 0;
    }
    
    .page-link {
      color: var(--primary-color);
      border: 1px solid #dee2e6;
      padding: 0.5rem 0.75rem;
      margin: 0 0.1rem;
      border-radius: 6px;
      transition: all 0.3s ease;
    }
    
    .page-link:hover {
      background-color: var(--light-color);
      border-color: var(--accent-color);
      color: var(--primary-color);
    }
    
    .page-item.active .page-link {
      background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
      border-color: var(--primary-color);
      color: white;
    }
    
    .page-item.disabled .page-link {
      color: #6c757d;
      background-color: #f8f9fa;
      border-color: #dee2e6;
    }
    
    /* Estados vacíos mejorados */
    .empty-state {
      text-align: center;
      padding: 4rem 2rem;
      color: #6c757d;
      background: #f8f9fa;
      border-radius: 10px;
      margin: 2rem 0;
    }
    
    .empty-state i {
      font-size: 4rem;
      margin-bottom: 1.5rem;
      opacity: 0.6;
    }
    
    .empty-state h5 {
      font-weight: 600;
      margin-bottom: 1rem;
      color: var(--primary-color);
    }
    
    /* Grid responsivo para formularios */
    .form-grid {
      display: grid;
      gap: 1rem;
    }
    
    /* Media Queries específicas */
    @media (max-width: 1200px) {
      .dashboard-container {
        padding: 1.5rem;
      }
      
      .filter-container {
        padding: 1.2rem;
      }
      
      .log-desc {
        max-width: 300px;
        min-width: 200px;
      }
    }
    
    @media (max-width: 992px) {
      .container {
        padding: 0 10px;
      }
      
      .dashboard-container {
        padding: 1.25rem;
        margin-top: 1rem;
        border-radius: 10px;
      }
      
      .filter-container {
        padding: 1rem;
        margin-bottom: 1.5rem;
      }
      
      .table th,
      .table td {
        padding: 1rem 1rem;
      }
      
      .log-desc {
        max-width: 250px;
        min-width: 180px;
      }
    }
    
    @media (max-width: 768px) {
      .section-title {
        text-align: center;
      }
      
      .section-title:after {
        left: 50%;
        transform: translateX(-50%);
      }
      
      .stats-card .row {
        flex-direction: column;
        gap: 1rem;
      }
      
      .table-container {
        display: none; /* Ocultamos tabla en móviles */
      }
      
      .logs-cards-container {
        display: block; /* Mostramos cards en móviles */
      }
      
      .form-grid {
        grid-template-columns: 1fr;
      }
      
      .pagination-container {
        flex-direction: column;
        gap: 0.8rem;
      }
      
      .pagination {
        flex-wrap: wrap;
        justify-content: center;
      }
      
      .page-link {
        padding: 0.4rem 0.6rem;
        font-size: 0.85rem;
      }
    }
    
    @media (min-width: 769px) {
      .logs-cards-container {
        display: none; /* Ocultamos cards en desktop */
      }
      
      .form-grid {
        grid-template-columns: repeat(4, 1fr);
      }
    }
    
    @media (max-width: 576px) {
      .container {
        padding: 0 8px;
      }
      
      .dashboard-container {
        padding: 1rem;
        margin-top: 0.8rem;
        border-radius: 8px;
      }
      
      .filter-container {
        padding: 0.8rem;
        margin-bottom: 1rem;
        border-radius: 8px;
      }
      
      .log-card {
        padding: 1.2rem;
        margin-bottom: 1.2rem;
        border-radius: 10px;
      }
      
      .log-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
      }
      
      .log-detail {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.3rem;
      }
      
      .detail-value {
        text-align: left;
        width: 100%;
      }
      
      .badge-rol {
        align-self: flex-start;
      }
      
      .stats-card {
        padding: 1rem;
      }
    }
    
    @media (max-width: 400px) {
      .log-header {
        flex-direction: column;
        align-items: flex-start;
      }
      
      .badge-rol {
        font-size: 0.75rem;
        padding: 0.4rem 0.7rem;
      }
    }
    
    /* Mejoras para accesibilidad */
    @media (prefers-reduced-motion: reduce) {
      .btn-filter:hover,
      .btn-reset:hover,
      .log-card:hover,
      .log-row:hover td {
        transform: none;
      }
    }
    
    /* Mejoras para impresión */
    @media print {
      .filter-container,
      .btn-filter,
      .btn-reset,
      .pagination-container {
        display: none !important;
      }
      
      .dashboard-container {
        box-shadow: none;
        margin: 0;
        padding: 0;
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
                <h1 class="h4 mb-0"><i class="fas fa-users-cog me-2"></i>Registro de Actividad del Sistema</h1>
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
  <?php include dirname(dirname(__DIR__)) . '/layouts/menu_admin.php'; ?>

  <!-- Main Content -->
  <div class="container my-4">
    <div class="dashboard-container">
      <h2 class="section-title">Registro de Actividades del Sistema</h2>
      
      <!-- Tarjeta de estadísticas -->
      <div class="stats-card">
        <div class="row">
          <div class="col-md-4">
            <h5 class="mb-1"><i class="fas fa-list me-1"></i>Total de Registros</h5>
            <h3 class="mb-0"><?= $total_registros ?></h3>
          </div>
          <div class="col-md-4">
            <h5 class="mb-1"><i class="fas fa-filter me-1"></i>Filtros Activos</h5>
            <h3 class="mb-0"><?= $filtrosActivos ?></h3>
          </div>
          <div class="col-md-4">
            <h5 class="mb-1"><i class="fas fa-file me-1"></i>Página Actual</h5>
            <h3 class="mb-0"><?= $pagina_actual ?> de <?= $total_paginas ?></h3>
          </div>
        </div>
      </div>

      <!-- Filtros -->
      <div class="filter-container">
        <form method="GET" action="">
          <!-- Mantener los parámetros de paginación en el formulario -->
          <input type="hidden" name="pagina" value="1">
          
          <div class="form-grid">
            <div>
              <label class="form-label">Usuario</label>
              <select name="usuario" class="form-select">
                <option value="">Todos los usuarios</option>
                <?php foreach ($usuarios_por_rol as $rol => $usuarios): ?>
                  <optgroup label="<?= htmlspecialchars($rol) ?>">
                    <?php foreach ($usuarios as $usuario): ?>
                      <option value="<?= htmlspecialchars($usuario) ?>" <?= $filtros['usuario'] === $usuario ? 'selected' : '' ?>>
                        <?= htmlspecialchars($usuario) ?>
                      </option>
                    <?php endforeach; ?>
                  </optgroup>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label class="form-label">Fecha inicial</label>
              <input type="date" name="fecha_inicio" class="form-control" value="<?= htmlspecialchars($filtros['fecha_inicio']) ?>">
            </div>
            <div>
              <label class="form-label">Fecha final</label>
              <input type="date" name="fecha_fin" class="form-control" value="<?= htmlspecialchars($filtros['fecha_fin']) ?>">
            </div>
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-filter">
                <i class="fas fa-search me-1"></i>Filtrar
              </button>
              <a href="?" class="btn btn-reset">
                <i class="fas fa-redo me-1"></i>Reiniciar
              </a>
            </div>
          </div>
        </form>
      </div>

      <!-- Información de paginación -->
      <div class="pagination-container">
        <div class="pagination-info">
          Mostrando <?= count($logs) ?> de <?= $total_registros ?> registros
        </div>
        <nav>
          <ul class="pagination">
            <?php if ($pagina_actual > 1): ?>
              <li class="page-item">
                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['pagina' => $pagina_actual - 1])) ?>" aria-label="Anterior">
                  <span aria-hidden="true">&laquo;</span>
                </a>
              </li>
            <?php else: ?>
              <li class="page-item disabled">
                <span class="page-link">&laquo;</span>
              </li>
            <?php endif; ?>

            <?php
            // Mostrar números de página
            $inicio = max(1, $pagina_actual - 2);
            $fin = min($total_paginas, $pagina_actual + 2);
            
            for ($i = $inicio; $i <= $fin; $i++):
            ?>
              <li class="page-item <?= $i == $pagina_actual ? 'active' : '' ?>">
                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['pagina' => $i])) ?>">
                  <?= $i ?>
                </a>
              </li>
            <?php endfor; ?>

            <?php if ($pagina_actual < $total_paginas): ?>
              <li class="page-item">
                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['pagina' => $pagina_actual + 1])) ?>" aria-label="Siguiente">
                  <span aria-hidden="true">&raquo;</span>
                </a>
              </li>
            <?php else: ?>
              <li class="page-item disabled">
                <span class="page-link">&raquo;</span>
              </li>
            <?php endif; ?>
          </ul>
        </nav>
      </div>

      <!-- Tabla de registros para desktop -->
      <div class="table-container d-none d-md-block">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Fecha y Hora</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Acción</th>
                <th>Descripción</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($logs)): ?>
                <tr>
                  <td colspan="5" class="text-center text-muted py-5">
                    <i class="fas fa-clipboard fa-3x mb-3 d-block"></i>
                    <h5 class="mb-2">No hay registros para los criterios seleccionados</h5>
                    <p class="text-muted mb-0">Intenta ajustar los filtros para ver más resultados</p>
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($logs as $log): ?>
                  <tr class="log-row">
                    <td>
                      <div class="fw-bold text-dark"><?= date('d/m/Y', strtotime($log['fecha'])) ?></div>
                      <div class="text-muted small"><?= date('H:i:s', strtotime($log['fecha'])) ?></div>
                    </td>
                    <td>
                      <div class="fw-bold text-primary"><?= htmlspecialchars($log['usuario']) ?></div>
                    </td>
                    <td>
                      <span class="badge-rol"><?= htmlspecialchars($log['rol']) ?></span>
                    </td>
                    <td>
                      <span class="fw-bold text-success"><?= htmlspecialchars($log['accion']) ?></span>
                    </td>
                    <td class="log-desc">
                      <div class="log-description-text"><?= htmlspecialchars($log['descripcion']) ?></div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Cards de registros para móviles -->
      <div class="logs-cards-container d-md-none">
        <?php if (empty($logs)): ?>
          <div class="empty-state">
            <i class="fas fa-clipboard fa-3x mb-3"></i>
            <h5 class="mb-2">No hay registros para los criterios seleccionados</h5>
            <p class="text-muted">Intenta ajustar los filtros para ver más resultados</p>
          </div>
        <?php else: ?>
          <?php foreach ($logs as $log): ?>
            <div class="log-card">
              <div class="log-header">
                <div class="log-date">
                  <?= date('d/m/Y', strtotime($log['fecha'])) ?>
                  <span class="time"><?= date('H:i:s', strtotime($log['fecha'])) ?></span>
                </div>
                <span class="badge-rol"><?= htmlspecialchars($log['rol']) ?></span>
              </div>
              <div class="log-details">
                <div class="log-detail">
                  <span class="detail-label">Usuario:</span>
                  <span class="detail-value log-user"><?= htmlspecialchars($log['usuario']) ?></span>
                </div>
                <div class="log-detail">
                  <span class="detail-label">Acción:</span>
                  <span class="detail-value fw-bold text-success"><?= htmlspecialchars($log['accion']) ?></span>
                </div>
              </div>
              <div class="log-description">
                <div class="detail-label mb-2">Descripción:</div>
                <div class="log-description-text"><?= htmlspecialchars($log['descripcion']) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- Paginación inferior -->
      <div class="pagination-container">
        <div class="pagination-info">
          Página <?= $pagina_actual ?> de <?= $total_paginas ?>
        </div>
        <nav>
          <ul class="pagination">
            <?php if ($pagina_actual > 1): ?>
              <li class="page-item">
                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['pagina' => $pagina_actual - 1])) ?>">
                  <i class="fas fa-chevron-left me-1"></i> Anterior
                </a>
              </li>
            <?php endif; ?>

            <?php if ($pagina_actual < $total_paginas): ?>
              <li class="page-item">
                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['pagina' => $pagina_actual + 1])) ?>">
                  Siguiente <i class="fas fa-chevron-right ms-1"></i>
                </a>
              </li>
            <?php endif; ?>
          </ul>
        </nav>
      </div>
    </div>
  </div>

  <script src="<?= $base_url ?>/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Auto-focus en el primer campo del formulario
      const firstInput = document.querySelector('form input, form select');
      if (firstInput) {
        firstInput.focus();
      }
      
      // Validación de fechas
      const fechaInicio = document.querySelector('input[name="fecha_inicio"]');
      const fechaFin = document.querySelector('input[name="fecha_fin"]');
      
      if (fechaInicio && fechaFin) {
        fechaInicio.addEventListener('change', function() {
          if (fechaFin.value && this.value > fechaFin.value) {
            fechaFin.value = this.value;
          }
        });
        
        fechaFin.addEventListener('change', function() {
          if (fechaInicio.value && this.value < fechaInicio.value) {
            fechaInicio.value = this.value;
          }
        });
      }

      // Resetear a página 1 cuando se aplican filtros
      document.querySelector('form').addEventListener('submit', function() {
        this.querySelector('input[name="pagina"]').value = 1;
      });
    });
  </script>
</body>
</html>