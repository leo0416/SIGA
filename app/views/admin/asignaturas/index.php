<?php
// Verificar autenticación y rol
if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: " . BASE_URL . "/");
    exit();
}

// Inicializar variables
$especialidades = $especialidades ?? [];
$filtro_esp = $filtro_esp ?? 0;
$filtro_grado = $filtro_grado ?? 0;
$asignaturas = $asignaturas ?? [];
$errores = $errores ?? [];
$mensajes = $mensajes ?? [];

// Calcular estadísticas
$total_asignaturas = count($asignaturas);
$asignaturas_activas = count(array_filter($asignaturas, fn($a) => $a['estado'] === 'ACTIVA'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Asignaturas</title>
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
      padding: 1.5rem;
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
    
    .btn-primary-custom {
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
    
    .btn-primary-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
      color: white;
    }
    
    .btn-success-custom {
      background: linear-gradient(to right, var(--success-color), #1e7e34);
      border: none;
      border-radius: 8px;
      padding: 0.6rem 1.2rem;
      font-weight: 500;
      transition: all 0.3s ease;
      color: white;
      width: 100%;
      font-size: clamp(0.9rem, 2vw, 1rem);
    }
    
    .btn-success-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
      color: white;
    }
    
    .table-container {
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      width: 100%;
    }
    
    .table thead {
      background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
      color: white;
    }
    
    .table th {
      border: none;
      padding: 1rem 0.75rem;
      font-weight: 500;
      font-size: clamp(0.8rem, 2vw, 0.9rem);
      white-space: nowrap;
    }
    
    .table td {
      padding: 0.75rem;
      vertical-align: middle;
      border-color: #f1f3f4;
      font-size: clamp(0.8rem, 2vw, 0.9rem);
      word-break: break-word;
    }
    
    .badge-activa {
      background: var(--success-color);
      color: white;
      padding: 0.35rem 0.65rem;
      border-radius: 20px;
      font-weight: 500;
      font-size: clamp(0.7rem, 2vw, 0.8rem);
      display: inline-block;
    }
    
    .badge-inactiva {
      background: #6c757d;
      color: white;
      padding: 0.35rem 0.65rem;
      border-radius: 20px;
      font-weight: 500;
      font-size: clamp(0.7rem, 2vw, 0.8rem);
      display: inline-block;
    }
    
    .btn-action {
      padding: 0.4rem 0.8rem;
      font-size: clamp(0.8rem, 2vw, 0.85rem);
      border-radius: 6px;
      margin: 0.1rem;
      width: 100%;
      max-width: 120px;
    }
    
    .alert-custom {
      border-radius: 8px;
      border: none;
      padding: 1rem;
      text-align: center;
      width: 100%;
    }
    
    .mass-actions {
      background: #f8f9fa;
      border-radius: 10px;
      padding: 1rem;
      margin-bottom: 1.5rem;
      border: 1px solid #e9ecef;
      width: 100%;
    }
    
    .checkbox-col {
      width: 40px;
      text-align: center;
    }
    
    .estado-col {
      width: 100px;
      text-align: center;
    }
    
    .acciones-col {
      width: 140px;
      text-align: center;
    }
    
    .seleccion-todos {
      font-size: clamp(0.8rem, 2vw, 0.85rem);
      margin-right: 10px;
    }
    
    .stats-card {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      border-radius: 8px;
      padding: 1rem;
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
    
    /* Cards para asignaturas en móviles */
    .asignatura-card {
      background: white;
      border-radius: 8px;
      padding: 1rem;
      margin-bottom: 1rem;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      border-left: 4px solid var(--accent-color);
    }
    
    .asignatura-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 0.8rem;
      flex-wrap: wrap;
      gap: 0.5rem;
    }
    
    .asignatura-name {
      font-weight: bold;
      color: var(--primary-color);
      font-size: 1rem;
    }
    
    .asignatura-details {
      display: grid;
      grid-template-columns: 1fr;
      gap: 0.5rem;
    }
    
    .asignatura-detail {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.3rem 0;
      border-bottom: 1px solid #f1f3f4;
    }
    
    .detail-label {
      font-weight: 600;
      color: var(--primary-color);
      font-size: 0.85rem;
    }
    
    .detail-value {
      text-align: right;
      font-size: 0.85rem;
    }
    
    .card-actions {
      margin-top: 1rem;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }
    
    /* Grid responsivo para formularios */
    .form-grid {
      display: grid;
      gap: 1rem;
    }
    
    /* Media Queries específicas */
    @media (max-width: 1200px) {
      .dashboard-container {
        padding: 1.2rem;
      }
      
      .filter-container {
        padding: 1.2rem;
      }
    }
    
    @media (max-width: 992px) {
      .container {
        padding: 0 10px;
      }
      
      .dashboard-container {
        padding: 1rem;
        margin-top: 1rem;
        border-radius: 10px;
      }
      
      .filter-container {
        padding: 1rem;
        margin-bottom: 1.5rem;
      }
      
      .table th,
      .table td {
        padding: 0.6rem 0.5rem;
      }
    }
    
    @media (max-width: 768px) {
      
      
      .stats-card .row {
        flex-direction: column;
        gap: 1rem;
      }
      
      .table-container {
        display: none; /* Ocultamos tabla en móviles */
      }
      
      .asignaturas-cards-container {
        display: block; /* Mostramos cards en móviles */
      }
      
      .form-grid {
        grid-template-columns: 1fr;
      }
      
      .checkbox-col, .estado-col, .acciones-col {
        width: auto;
      }
      
      .mass-actions .row {
        flex-direction: column;
        gap: 1rem;
      }
    }
    
    @media (min-width: 769px) {
      .asignaturas-cards-container {
        display: none; /* Ocultamos cards en desktop */
      }
      
      .form-grid {
        grid-template-columns: repeat(3, 1fr);
      }
    }
    
    @media (max-width: 576px) {
      .container {
        padding: 0 8px;
      }
      
      .dashboard-container {
        padding: 0.8rem;
        margin-top: 0.8rem;
        border-radius: 8px;
      }
      
      .filter-container {
        padding: 0.8rem;
        margin-bottom: 1rem;
        border-radius: 8px;
      }
      
      .asignatura-card {
        padding: 0.8rem;
        margin-bottom: 0.8rem;
      }
      
      .asignatura-detail {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.2rem;
      }
      
      .detail-value {
        text-align: left;
        width: 100%;
      }
      
      .stats-card {
        padding: 0.8rem;
      }
      
      .btn-action {
        max-width: 100%;
      }
    }
    
    @media (max-width: 400px) {
      .admin-header h1 {
        font-size: 1.1rem;
      }
      
      .user-info, .logout-btn {
        width: 100%;
        text-align: center;
      }
      
      .asignatura-header {
        flex-direction: column;
        align-items: flex-start;
      }
      
      .badge-activa, .badge-inactiva {
        font-size: 0.75rem;
        padding: 0.3rem 0.6rem;
      }
    }
    
    /* Estados vacíos */
    .empty-state {
      text-align: center;
      padding: 3rem 1rem;
      color: #6c757d;
    }
    
    .empty-state i {
      font-size: 3rem;
      margin-bottom: 1rem;
      opacity: 0.5;
    }
    
    /* Mejoras para accesibilidad */
    @media (prefers-reduced-motion: reduce) {
      .btn-primary-custom:hover,
      .btn-success-custom:hover,
      .logout-btn:hover {
        transform: none;
      }
    }
    
    /* Mejoras para impresión */
    @media print {
      .admin-header,
      .filter-container,
      .btn-primary-custom,
      .btn-success-custom {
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
          <h1 class="h4 mb-0"><i class="fas fa-book me-2"></i>Gestión de Asignaturas por Especialidad y Grado</h1>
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
      <h2 class="section-title">Gestión de Asignaturas por Especialidad y Grado</h2>
      
      <?php foreach ($errores as $e): ?>
        <div class="alert alert-danger alert-custom">
          <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($e) ?>
        </div>
      <?php endforeach; ?>
      <?php foreach ($mensajes as $m): ?>
        <div class="alert alert-success alert-custom">
          <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($m) ?>
        </div>
      <?php endforeach; ?>

      <!-- Filtros -->
      <div class="filter-container">
        <form method="GET" id="filtroForm">
          <div class="form-grid">
            <div>
              <label class="form-label">Especialidad</label>
              <select name="especialidad" class="form-select" required>
                <option value="">Seleccione una especialidad</option>
                <?php foreach ($especialidades as $idEsp => $nombreEsp): ?>
                  <option value="<?= (int)$idEsp ?>" <?= $filtro_esp === (int)$idEsp ? 'selected' : '' ?>>
                    <?= htmlspecialchars($nombreEsp) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label class="form-label">Grado</label>
              <select name="grado" class="form-select" required>
                <option value="">Seleccione un grado</option>
                <option value="1" <?= $filtro_grado === 1 ? 'selected' : '' ?>>1º año</option>
                <option value="2" <?= $filtro_grado === 2 ? 'selected' : '' ?>>2º año</option>
                <option value="3" <?= $filtro_grado === 3 ? 'selected' : '' ?>>3º año</option>
              </select>
            </div>
            <div>
              <button type="submit" class="btn btn-primary-custom">
                <i class="fas fa-filter me-1"></i>Filtrar
              </button>
            </div>
          </div>
        </form>
      </div>

      <?php if ($filtro_esp && $filtro_grado): ?>
        <!-- Estadísticas -->
        <div class="stats-card">
          <div class="row">
            <div class="col-md-6">
              <h5 class="mb-1"><i class="fas fa-book me-1"></i>Total de Asignaturas</h5>
              <h3 class="mb-0"><?= $total_asignaturas ?></h3>
            </div>
            <div class="col-md-6">
              <h5 class="mb-1"><i class="fas fa-chart-pie me-1"></i>Estado</h5>
              <h3 class="mb-0"><?= $asignaturas_activas ?> Activas</h3>
            </div>
          </div>
        </div>

        <!-- Formulario para nueva asignatura -->
        <form method="POST" class="form-grid align-items-end mb-4" id="formNuevaAsignatura">
          <input type="hidden" name="especialidad" value="<?= (int)$filtro_esp ?>">
          <input type="hidden" name="grado" value="<?= (int)$filtro_grado ?>">
          <div>
            <label class="form-label">Nueva Asignatura</label>
            <input type="text" name="nombre" class="form-control" placeholder="Ingrese el nombre de la asignatura" required>
          </div>
          <div class="d-grid">
            <button type="submit" class="btn btn-success-custom">
              <i class="fas fa-plus me-1"></i>Agregar Asignatura
            </button>
          </div>
        </form>

        <?php if (!empty($asignaturas)): ?>
          <!-- Acciones masivas -->
          <div class="mass-actions">
            <form method="POST" id="formAccionesMasivas">
              <div class="row g-2 align-items-center">
                <div class="col-auto">
                  <span class="seleccion-todos">
                    <input type="checkbox" id="seleccionarTodos" class="form-check-input">
                    <label for="seleccionarTodos" class="form-check-label">Seleccionar todos</label>
                  </span>
                </div>
                <div class="col-auto">
                  <select name="accion_masiva" class="form-select" id="selectAccionMasiva" required>
                    <option value="">Acción masiva...</option>
                    <option value="activar">✅ Activar seleccionadas</option>
                    <option value="inactivar">⏸️ Inactivar seleccionadas</option>
                    <option value="eliminar">🗑️ Eliminar seleccionadas</option>
                  </select>
                </div>
                <div class="col-auto">
                  <button type="button" class="btn btn-warning btn-sm" id="btnAplicarMasivo">
                    <i class="fas fa-play me-1"></i>Aplicar
                  </button>
                </div>
                <div class="col-auto">
                  <span class="badge bg-secondary" id="contadorSeleccionadas">0 seleccionadas</span>
                </div>
              </div>
              
              <!-- Aquí van los checkboxes ocultos que se actualizarán dinámicamente -->
              <div id="checkboxesOcultos"></div>
            </form>
          </div>
        <?php endif; ?>

        <!-- Tabla de asignaturas para desktop -->
        <div class="table-container d-none d-md-block">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead>
                <tr>
                  <th class="checkbox-col">
                    <input type="checkbox" id="checkAll" class="form-check-input">
                  </th>
                  <th>Asignatura</th>
                  <th class="estado-col">Estado</th>
                  <th class="acciones-col">Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($asignaturas)): ?>
                  <?php foreach ($asignaturas as $a): ?>
                    <tr>
                      <td class="checkbox-col">
                        <input type="checkbox" name="asignatura_<?= (int)$a['id'] ?>" value="<?= (int)$a['id'] ?>" class="form-check-input checkbox-asignatura">
                      </td>
                      <td>
                        <form method="POST" class="d-flex gap-2 align-items-center">
                          <input type="hidden" name="editar_id" value="<?= (int)$a['id'] ?>">
                          <input type="text" name="editar_nombre" value="<?= htmlspecialchars($a['nombre']) ?>" class="form-control" required>
                          <button type="submit" class="btn btn-warning btn-action">
                            <i class="fas fa-edit"></i>
                          </button>
                        </form>
                      </td>
                      <td class="text-center">
                        <?php if ($a['estado'] === 'ACTIVA'): ?>
                          <span class="badge-activa"><i class="fas fa-check me-1"></i>Activa</span>
                        <?php else: ?>
                          <span class="badge-inactiva"><i class="fas fa-pause me-1"></i>Inactiva</span>
                        <?php endif; ?>
                      </td>
                      <td class="text-center action-buttons">
                        <div class="btn-group btn-group-sm" role="group">
                          <?php if ($a['estado'] === 'ACTIVA'): ?>
                            <a href="<?= $base_url ?>/admin/asignaturas?inactivar=<?= (int)$a['id'] ?>&especialidad=<?= $filtro_esp ?>&grado=<?= $filtro_grado ?>" 
                               class="btn btn-outline-warning btn-cambiar-estado"
                               title="Inactivar">
                              <i class="fas fa-pause"></i>
                            </a>
                          <?php else: ?>
                            <a href="<?= $base_url ?>/admin/asignaturas?activar=<?= (int)$a['id'] ?>&especialidad=<?= $filtro_esp ?>&grado=<?= $filtro_grado ?>" 
                               class="btn btn-outline-success btn-cambiar-estado"
                               title="Activar">
                              <i class="fas fa-play"></i>
                            </a>
                          <?php endif; ?>
                          <button type="button"
                             class="btn btn-outline-danger btn-eliminar"
                             data-id="<?= (int)$a['id'] ?>"
                             data-nombre="<?= htmlspecialchars($a['nombre'], ENT_QUOTES) ?>"
                             title="Eliminar asignatura">
                            <i class="fas fa-trash"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                      <i class="fas fa-book fa-2x mb-3 d-block"></i>
                      No hay asignaturas registradas para esta especialidad y grado.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Cards de asignaturas para móviles -->
        <div class="asignaturas-cards-container d-md-none">
          <?php if (empty($asignaturas)): ?>
            <div class="empty-state">
              <i class="fas fa-book fa-3x mb-3"></i>
              <p>No hay asignaturas registradas para esta especialidad y grado.</p>
            </div>
          <?php else: ?>
            <?php foreach ($asignaturas as $a): ?>
              <div class="asignatura-card">
                <div class="asignatura-header">
                  <div class="asignatura-name"><?= htmlspecialchars($a['nombre']) ?></div>
                  <span class="<?= $a['estado'] === 'ACTIVA' ? 'badge-activa' : 'badge-inactiva' ?>">
                    <?= $a['estado'] === 'ACTIVA' ? '<i class="fas fa-check me-1"></i>Activa' : '<i class="fas fa-pause me-1"></i>Inactiva' ?>
                  </span>
                </div>
                <div class="asignatura-details">
                  <div class="asignatura-detail">
                    <span class="detail-label">Estado:</span>
                    <span class="detail-value">
                      <?= $a['estado'] === 'ACTIVA' ? 'Activa' : 'Inactiva' ?>
                    </span>
                  </div>
                </div>
                <div class="card-actions">
                  <form method="POST" class="d-flex gap-2">
                    <input type="hidden" name="editar_id" value="<?= (int)$a['id'] ?>">
                    <input type="text" name="editar_nombre" value="<?= htmlspecialchars($a['nombre']) ?>" class="form-control" required>
                    <button type="submit" class="btn btn-warning btn-action">
                      <i class="fas fa-edit me-1"></i>Editar
                    </button>
                  </form>
                  <div class="d-flex gap-2">
                    <?php if ($a['estado'] === 'ACTIVA'): ?>
                      <a href="<?= $base_url ?>/admin/asignaturas?inactivar=<?= (int)$a['id'] ?>&especialidad=<?= $filtro_esp ?>&grado=<?= $filtro_grado ?>" 
                         class="btn btn-outline-warning btn-action">
                        <i class="fas fa-pause me-1"></i>Inactivar
                      </a>
                    <?php else: ?>
                      <a href="<?= $base_url ?>/admin/asignaturas?activar=<?= (int)$a['id'] ?>&especialidad=<?= $filtro_esp ?>&grado=<?= $filtro_grado ?>" 
                         class="btn btn-outline-success btn-action">
                        <i class="fas fa-play me-1"></i>Activar
                      </a>
                    <?php endif; ?>
                    <button type="button"
                       class="btn btn-outline-danger btn-action btn-eliminar"
                       data-id="<?= (int)$a['id'] ?>"
                       data-nombre="<?= htmlspecialchars($a['nombre'], ENT_QUOTES) ?>">
                      <i class="fas fa-trash me-1"></i>Eliminar
                    </button>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Modal de confirmación para eliminación individual -->
  <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="confirmDeleteLabel">
            <i class="fas fa-exclamation-triangle text-warning me-2"></i>Confirmar eliminación
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <p id="confirmDeleteMessage" class="mb-2"></p>
          <p class="small text-muted mb-0">Esta acción eliminará la asignatura seleccionada. Si existen registros relacionados (notas, matrículas), la eliminación puede fallar o generar inconsistencias. Asegúrate de revisar dependencias antes de continuar.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
          <a href="#" id="confirmDeleteBtn" class="btn btn-danger">
            <i class="fas fa-trash me-1"></i>Eliminar
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal de confirmación para acciones masivas -->
  <div class="modal fade" id="confirmMasivoModal" tabindex="-1" aria-labelledby="confirmMasivoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="confirmMasivoLabel">
            <i class="fas fa-tasks text-warning me-2"></i>Confirmar acción masiva
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <p id="confirmMasivoMessage" class="mb-2"></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" id="confirmMasivoBtn" class="btn btn-warning">Confirmar</button>
        </div>
      </div>
    </div>
  </div>

  <script src="<?= $base_url ?>/js/bootstrap.bundle.min.js"></script>
  <script>
    (function () {
      // Modales
      const deleteModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
      const masivoModal = new bootstrap.Modal(document.getElementById('confirmMasivoModal'));
      
      const confirmDeleteMessage = document.getElementById('confirmDeleteMessage');
      const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
      const confirmMasivoMessage = document.getElementById('confirmMasivoMessage');
      const confirmMasivoBtn = document.getElementById('confirmMasivoBtn');

      // Funcionalidad de selección múltiple
      const checkAll = document.getElementById('checkAll');
      const checkboxes = document.querySelectorAll('.checkbox-asignatura');
      const contador = document.getElementById('contadorSeleccionadas');
      const seleccionarTodos = document.getElementById('seleccionarTodos');
      const btnAplicarMasivo = document.getElementById('btnAplicarMasivo');
      const selectAccionMasiva = document.getElementById('selectAccionMasiva');
      const formAccionesMasivas = document.getElementById('formAccionesMasivas');
      const checkboxesOcultos = document.getElementById('checkboxesOcultos');

      function actualizarContador() {
        const seleccionados = document.querySelectorAll('.checkbox-asignatura:checked').length;
        if (contador) {
          contador.textContent = seleccionados + ' seleccionadas';
        }
      }

      // Función para actualizar los checkboxes ocultos en el formulario
      function actualizarCheckboxesOcultos() {
        if (!checkboxesOcultos) return;
        
        // Limpiar checkboxes anteriores
        checkboxesOcultos.innerHTML = '';
        
        // Agregar checkboxes ocultos para los seleccionados
        const seleccionados = document.querySelectorAll('.checkbox-asignatura:checked');
        seleccionados.forEach((checkbox, index) => {
          const inputOculto = document.createElement('input');
          inputOculto.type = 'hidden';
          inputOculto.name = 'asignaturas_seleccionadas[]';
          inputOculto.value = checkbox.value;
          checkboxesOcultos.appendChild(inputOculto);
        });
      }

      if (checkAll) {
        checkAll.addEventListener('change', function() {
          checkboxes.forEach(checkbox => {
            checkbox.checked = checkAll.checked;
          });
          actualizarContador();
          actualizarCheckboxesOcultos();
        });
      }

      if (seleccionarTodos) {
        seleccionarTodos.addEventListener('change', function() {
          checkboxes.forEach(checkbox => {
            checkbox.checked = seleccionarTodos.checked;
          });
          if (checkAll) checkAll.checked = seleccionarTodos.checked;
          actualizarContador();
          actualizarCheckboxesOcultos();
        });
      }

      checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
          actualizarContador();
          actualizarCheckboxesOcultos();
        });
      });

      // Acción masiva con modal
      if (btnAplicarMasivo) {
        btnAplicarMasivo.addEventListener('click', function() {
          const seleccionados = document.querySelectorAll('.checkbox-asignatura:checked');
          const accion = selectAccionMasiva.value;
          
          if (seleccionados.length === 0) {
            alert('Debe seleccionar al menos una asignatura.');
            return;
          }
          
          if (!accion) {
            alert('Debe seleccionar una acción.');
            return;
          }
          
          // Actualizar checkboxes ocultos antes de mostrar el modal
          actualizarCheckboxesOcultos();
          
          let mensaje = '';
          if (accion === 'eliminar') {
            mensaje = `¿Está seguro de eliminar ${seleccionados.length} asignatura(s)? Esta acción es irreversible.`;
          } else if (accion === 'inactivar') {
            mensaje = `¿Está seguro de inactivar ${seleccionados.length} asignatura(s)?`;
          } else if (accion === 'activar') {
            mensaje = `¿Está seguro de activar ${seleccionados.length} asignatura(s)?`;
          }
          
          confirmMasivoMessage.textContent = mensaje;
          
          confirmMasivoBtn.onclick = function() {
            formAccionesMasivas.submit();
          };
          
          masivoModal.show();
        });
      }

      // Eliminación individual
      document.addEventListener('click', function (e) {
        const target = e.target.closest('.btn-eliminar');
        if (!target) return;
        e.preventDefault();

        const id = target.getAttribute('data-id');
        const nombre = target.getAttribute('data-nombre');

        confirmDeleteMessage.textContent = `Estás a punto de eliminar la asignatura: "${nombre}". ¿Deseas continuar?`;

        const urlParams = new URLSearchParams(window.location.search);
        const especialidad = urlParams.get('especialidad') || '';
        const grado = urlParams.get('grado') || '';

        let redirect = `<?= $base_url ?>/admin/asignaturas?eliminar=${encodeURIComponent(id)}`;
        if (especialidad) redirect += `&especialidad=${encodeURIComponent(especialidad)}`;
        if (grado) redirect += `&grado=${encodeURIComponent(grado)}`;

        confirmDeleteBtn.setAttribute('href', redirect);
        deleteModal.show();
      });

      // Inicializar contador y checkboxes ocultos
      actualizarContador();
      actualizarCheckboxesOcultos();
    })();
  </script>
</body>
</html>