<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Listado de certificados</title>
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
      max-width: 1400px;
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
      width: 100%;
    }
    
    .card-header-custom {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      padding: clamp(1.5rem, 4vw, 2.5rem);
      text-align: center;
      border-bottom: none;
    }
    
    .card-header-custom h2 {
      margin: 0;
      font-weight: 600;
      font-size: clamp(1.5rem, 4vw, 2.2rem);
      line-height: 1.3;
    }
    
    .card-body-custom {
      padding: clamp(1.2rem, 3vw, 2rem);
    }
    
    .filter-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
      padding: 1.5rem;
      margin-bottom: 2rem;
      border: 1px solid rgba(0, 0, 0, 0.05);
      width: 100%;
    }
    
    .form-label {
      font-weight: 600;
      color: var(--primary-color);
      margin-bottom: 0.5rem;
      font-size: clamp(0.9rem, 2vw, 1rem);
    }
    
    .form-control, .form-select {
      border: 2px solid #e9ecef;
      border-radius: 10px;
      padding: 0.75rem 1rem;
      transition: all 0.3s ease;
      font-size: clamp(0.9rem, 2vw, 1rem);
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--secondary-color);
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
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
      max-width: 200px;
      text-decoration: none;
    }
    
    .btn-primary-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
      color: white;
    }
    
    .btn-secondary-custom {
      background: linear-gradient(135deg, #6c757d, #495057);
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
      max-width: 200px;
      text-decoration: none;
    }
    
    .btn-secondary-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
      color: white;
    }
    
    .btn-certificado {
      background: linear-gradient(135deg, var(--success-color), #20c997);
      color: white;
      padding: 8px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      font-size: clamp(0.8rem, 2vw, 0.9rem);
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      width: 100%;
      max-width: 200px;
    }
    
    .btn-certificado:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
      color: white;
    }
    
    .btn-exportar {
      background: linear-gradient(135deg, var(--warning-color), #e67e22);
      color: white;
      padding: 8px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      font-size: clamp(0.8rem, 2vw, 0.9rem);
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      border: none;
      width: 100%;
      max-width: 200px;
    }
    
    .btn-exportar:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(243, 156, 18, 0.3);
      color: white;
    }
    
    .table-custom {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      width: 100%;
    }
    
    .table-custom thead {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
    }
    
    .table-custom th {
      border: none;
      padding: 1rem;
      font-weight: 600;
      font-size: clamp(0.8rem, 2vw, 0.95rem);
      white-space: nowrap;
    }
    
    .table-custom td {
      padding: 1rem;
      vertical-align: middle;
      border-color: #f1f3f4;
      font-size: clamp(0.8rem, 2vw, 0.95rem);
      word-break: break-word;
    }
    
    .table-custom tbody tr {
      transition: all 0.3s ease;
    }
    
    .table-custom tbody tr:hover {
      background-color: #f8f9fa;
      transform: translateY(-1px);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    .badge-custom {
      background: var(--warning-color);
      color: white;
      font-weight: 600;
      padding: 0.4rem 0.7rem;
      border-radius: 20px;
      font-size: clamp(0.7rem, 2vw, 0.8rem);
      margin-left: 0.5rem;
    }
    
    .badge-inactive {
      background: #6c757d;
    }
    
    .badge-graduated {
      background: var(--success-color);
    }
    
    .results-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
      padding: 1rem;
      background: linear-gradient(135deg, #f8f9fa, #e9ecef);
      border-radius: 12px;
      flex-wrap: wrap;
      gap: 1rem;
    }
    
    .results-title {
      color: var(--primary-color);
      font-weight: 600;
      margin: 0;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: clamp(1rem, 2.5vw, 1.25rem);
      flex-wrap: wrap;
    }
    
    .alert-custom {
      border-radius: 12px;
      border: none;
      padding: 1.25rem;
      text-align: center;
      width: 100%;
    }
    
    .alert-success-custom {
      background: linear-gradient(135deg, var(--success-color), #20c997);
      color: white;
    }
    
    .alert-warning-custom {
      background: linear-gradient(135deg, var(--warning-color), #e67e22);
      color: white;
    }
    
    .alert-danger-custom {
      background: linear-gradient(135deg, var(--danger-color), #c0392b);
      color: white;
    }
    
    .student-count {
      background: var(--accent-color);
      color: white;
      padding: 0.3rem 0.8rem;
      border-radius: 20px;
      font-size: clamp(0.8rem, 2vw, 0.9rem);
      font-weight: 600;
      margin-left: 1rem;
    }
    
    .empty-state {
      text-align: center;
      padding: 3rem;
      color: #6c757d;
    }
    
    .empty-state i {
      font-size: clamp(2rem, 6vw, 3rem);
      margin-bottom: 1rem;
      opacity: 0.5;
    }
    
    .animation-container {
      text-align: center;
      margin: 1rem 0;
    }
    
    .certificate-animation {
      font-size: clamp(2rem, 6vw, 3rem);
      animation: float 3s ease-in-out infinite;
    }
    
    .filter-buttons {
      display: flex;
      gap: 10px;
      width: 100%;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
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
      font-family: monospace;
    }
    
    .estudiante-details {
      display: grid;
      grid-template-columns: 1fr;
      gap: 0.8rem;
    }
    
    .estudiante-detail {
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
    }
    
    .card-actions {
      margin-top: 1rem;
      display: flex;
      justify-content: center;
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
      
      .filter-card {
        padding: 1.2rem;
      }
    }
    
    @media (max-width: 992px) {
      .main-container {
        padding: 10px;
      }
      
      .card-body-custom {
        padding: 1rem;
      }
      
      .filter-card {
        padding: 1rem;
        margin-bottom: 1.5rem;
      }
      
      .table-custom th,
      .table-custom td {
        padding: 0.8rem 0.6rem;
      }
      
      .results-header {
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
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
      
      .filter-buttons {
        flex-direction: column;
      }
      
      .btn-primary-custom,
      .btn-secondary-custom,
      .btn-certificado,
      .btn-exportar {
        max-width: 100%;
      }
      
      .results-title {
        font-size: 1.1rem;
      }
      
      .student-count {
        margin-left: 0.5rem;
        margin-top: 0.5rem;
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
      
      .filter-card {
        padding: 0.8rem;
        border-radius: 12px;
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
      
      .estudiante-detail {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.3rem;
      }
      
      .detail-value {
        text-align: left;
        width: 100%;
      }
      
      .card-actions {
        margin-top: 1rem;
      }
      
      .actions-container {
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
      }
      
      .empty-state {
        padding: 2rem;
      }
    }
    
    @media (max-width: 400px) {
      .estudiante-name {
        font-size: 0.9rem;
      }
      
      .badge-custom {
        font-size: 0.75rem;
        padding: 0.3rem 0.6rem;
      }
      
      .student-count {
        font-size: 0.8rem;
        padding: 0.2rem 0.6rem;
      }
      
      .results-title {
        flex-direction: column;
        align-items: flex-start;
      }
    }
    
    /* Mejoras para accesibilidad */
    @media (prefers-reduced-motion: reduce) {
      .btn-primary-custom:hover,
      .btn-secondary-custom:hover,
      .btn-certificado:hover,
      .btn-exportar:hover,
      .table-custom tbody tr:hover {
        transform: none;
      }
      
      .certificate-animation {
        animation: none;
      }
    }
    
    /* Mejoras para impresión */
    @media print {
      .btn-primary-custom,
      .btn-secondary-custom,
      .btn-certificado,
      .btn-exportar,
      .actions-container,
      .filter-card {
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
   <!-- Menú -->
   <?php 
  // Incluir el menú de secretaría
  require dirname(__DIR__, 2) . '/layouts/menu_secretaria.php'; 
  ?>

  <div class="main-container">
    <!-- Header Animado -->
    <div class="card-main mb-4">
      <div class="card-header-custom">
        <div class="animation-container">
          <div class="certificate-animation">
            <i class="fas fa-scroll"></i>
          </div>
        </div>
        <h2>Certificados de Estudiantes</h2>
        <div class="subtitle">Listado de graduados</div>
      </div>
    </div>

    <!-- Contenido Principal -->
    <div class="card-main">
      <div class="card-body-custom">
        <!-- Filtro de búsqueda -->
        <div class="filter-card">
          <h4 class="text-primary mb-4"><i class="fas fa-filter me-2"></i>Filtrar Estudiantes Graduados</h4>
          <form method="GET" class="row g-4">
            <div class="col-md-6">
              <label for="especialidad" class="form-label">Especialidad</label>
              <select name="especialidad" id="especialidad" class="form-select">
                <option value="">Todas las especialidades</option>
                <?php foreach ($especialidades as $esp) { ?>
                  <option value="<?= (int)$esp['id'] ?>" <?php if (isset($_GET['especialidad']) && (string)$_GET['especialidad'] === (string)$esp['id']) echo 'selected'; ?>>
                    <?= htmlspecialchars($esp['nombre']) ?><?php if ((int)$esp['activo'] === 0) echo ' (Deshabilitada)'; ?>
                  </option>
                <?php } ?>
              </select>
            </div>

            <div class="col-md-4">
              <label for="busqueda" class="form-label">Buscar por nombre</label>
              <input type="text" name="busqueda" id="busqueda" class="form-control" 
                     placeholder="Nombre o apellidos..." value="<?= htmlspecialchars(isset($_GET['busqueda']) ? $_GET['busqueda'] : '') ?>">
            </div>

            <div class="col-md-2 d-grid align-items-end">
              <div class="filter-buttons">
                <button type="submit" class="btn btn-primary-custom">
                  <i class="fas fa-search me-2"></i>Buscar
                </button>
                <?php $hasFilters = (isset($_GET['especialidad']) && $_GET['especialidad'] !== '') || (isset($_GET['busqueda']) && trim($_GET['busqueda']) !== ''); ?>
                <?php if ($hasFilters) { ?>
                  <a href="<?= $base_url ?>/secretaria/certificados" class="btn btn-secondary-custom" title="Limpiar filtros">
                    <i class="fas fa-times"></i>
                  </a>
                <?php } else { ?>
                  <!-- placeholder to keep layout -->
                  <span style="width:44px;display:inline-block"></span>
                <?php } ?>
              </div>
            </div>

            <div class="col-12">
              <div class="form-text text-muted">
                <i class="fas fa-info-circle me-1"></i>Filtra los estudiantes graduados por especialidad o nombre
              </div>
            </div>
          </form>
        </div>

        <!-- Resultados -->
        <?php if ($total_estudiantes > 0) { ?>
            <!-- Encabezado de Resultados -->
            <div class="results-header">
              <div>
                <h4 class="results-title">
                  <i class="fas fa-graduation-cap"></i>Estudiantes Graduados
                  <?php if (!empty($especialidad_filtrada)) { ?>
                    - <?= htmlspecialchars($especialidad_filtrada) ?>
                  <?php } ?>
                  <span class="student-count"><?= $total_estudiantes ?> estudiantes</span>
                </h4>
                <?php if (isset($_GET['busqueda']) && !empty(trim($_GET['busqueda']))) { ?>
                  <p class="text-muted mb-0 mt-1">
                    Búsqueda: "<?= htmlspecialchars($_GET['busqueda']) ?>"
                  </p>
                <?php } ?>
              </div>
              
              <!-- Botón para exportar -->
              <div>
                <?php
                // Construir URL para exportar manteniendo los filtros
                $exportUrl = $base_url . "/secretaria/certificados?exportar=csv";
                if (isset($_GET['especialidad']) && $_GET['especialidad'] !== '') {
                    $exportUrl .= "&especialidad=" . urlencode($_GET['especialidad']);
                }
                if (isset($_GET['busqueda']) && !empty(trim($_GET['busqueda']))) {
                    $exportUrl .= "&busqueda=" . urlencode($_GET['busqueda']);
                }
                ?>
                <a href="<?= $exportUrl ?>" class="btn-exportar">
                  <i class="fas fa-file-export me-2"></i>Exportar a CSV
                </a>
              </div>
            </div>

            <!-- Paginación -->
            <?php if (isset($total_pages) && $total_pages > 1) { ?>
              <?php
                // Reconstruir query string preservando filtros pero cambiando page
                $qs = [];
                if (isset($_GET['especialidad']) && $_GET['especialidad'] !== '') $qs['especialidad'] = $_GET['especialidad'];
                if (isset($_GET['busqueda']) && trim($_GET['busqueda']) !== '') $qs['busqueda'] = $_GET['busqueda'];
              ?>
              <nav aria-label="Paginación" class="mt-3">
                <ul class="pagination justify-content-center">
                  <?php for ($p = 1; $p <= $total_pages; $p++) {
                    $qs['page'] = $p;
                    $link = $base_url . '/secretaria/certificados?' . http_build_query($qs);
                    $active = $p === (int)($page ?? 1);
                  ?>
                    <li class="page-item <?= $active ? 'active' : '' ?>"><a class="page-link" href="<?= $link ?>"><?= $p ?></a></li>
                  <?php } ?>
                </ul>
              </nav>
            <?php } ?>

            <!-- Tabla de Resultados (Desktop) -->
            <div class="table-responsive table-container">
              <table class="table table-custom">
                <thead>
                  <tr>
                    <th>Nombre Completo</th>
                    <th>Carnet de Identidad</th>
                    <th>Especialidad</th>
                    <th class="text-center">Certificado</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($estudiantes as $est) { 
                    $id = (int)$est['id'];
                    $nombre = htmlspecialchars(trim($est['nombre'] . ' ' . $est['apellidos']));
                    $especialidad = htmlspecialchars($est['especialidad']);
                    $espActivo = (int)$est['esp_activo'];
                    $url = $base_url . '/secretaria/certificados/generar?id=' . urlencode((string)$id);
                  ?>
                    <tr>
                      <td>
                        <strong><?= $nombre ?></strong>
                      </td>
                      <td>
                        <code><?= htmlspecialchars($est['carnet_identidad']) ?></code>
                      </td>
                      <td>
                        <?= $especialidad ?>
                        <?php if ($espActivo === 0) { ?>
                          <span class="badge-custom badge-inactive">Deshabilitada</span>
                        <?php } ?>
                      </td>
                      <td class="text-center">
                        <a href="<?= $url ?>" class="btn-certificado">
                          <i class="fas fa-file-pdf me-1"></i>Generar Certificado
                        </a>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>

            <!-- Cards de Resultados (Móviles) -->
            <div class="estudiantes-cards-container">
              <?php foreach ($estudiantes as $est) { 
                $id = (int)$est['id'];
                $nombre = htmlspecialchars(trim($est['nombre'] . ' ' . $est['apellidos']));
                $especialidad = htmlspecialchars($est['especialidad']);
                $espActivo = (int)$est['esp_activo'];
                $url = $base_url . '/secretaria/certificados/generar?id=' . urlencode((string)$id);
              ?>
                <div class="estudiante-card">
                  <div class="estudiante-header">
                    <div>
                      <div class="estudiante-name"><?= $nombre ?></div>
                      <div class="estudiante-ci">CI: <?= htmlspecialchars($est['carnet_identidad']) ?></div>
                    </div>
                  </div>
                  <div class="estudiante-details">
                    <div class="estudiante-detail">
                      <span class="detail-label">Especialidad:</span>
                      <span class="detail-value">
                        <?= $especialidad ?>
                        <?php if ($espActivo === 0) { ?>
                          <span class="badge-custom badge-inactive">Deshabilitada</span>
                        <?php } ?>
                      </span>
                    </div>
                  </div>
                  <div class="card-actions">
                    <a href="<?= $url ?>" class="btn-certificado">
                      <i class="fas fa-file-pdf me-1"></i>Generar Certificado
                    </a>
                  </div>
                </div>
              <?php } ?>
            </div>

          <?php } else { ?>
            <div class="alert alert-warning-custom alert-custom">
              <i class="fas fa-exclamation-triangle me-2"></i>
              <?php if (isset($_GET['especialidad']) || isset($_GET['busqueda'])) { ?>
                ❌ No se encontraron estudiantes graduados con esos criterios de búsqueda.
              <?php } else { ?>
                📝 No hay estudiantes graduados registrados en el sistema.
              <?php } ?>
            </div>
          <?php } ?>
      </div>
    </div>
  </div>

  <script src="<?= $base_url ?>/js/bootstrap.bundle.min.js"></script>
</body>
</html>