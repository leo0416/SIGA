<?php
// Variables por defecto para evitar warnings
$especialidades = $especialidades ?? [];
$estudiantes = $estudiantes ?? [];
$total_estudiantes = $total_estudiantes ?? 0;
$busqueda = $busqueda ?? '';
$especialidad_id = $especialidad_id ?? '';
$grado_raw = $grado_raw ?? '';
$grado_int = $grado_int ?? null;
$gradoTexto = $gradoTexto ?? '';
$mostrarResultados = $mostrarResultados ?? false;
$eliminado = $eliminado ?? false;
$error = $error ?? '';
$base_url = $base_url ?? BASE_URL;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Listado de estudiantes</title>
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
      backdrop-filter: blur(10px);
      overflow: hidden;
      width: 100%;
    }
    
    .card-header-custom {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      padding: 1.5rem;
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
      padding: 1.5rem;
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
    }
    
    .form-control, .form-select {
      border: 2px solid #e9ecef;
      border-radius: 10px;
      padding: 0.75rem 1rem;
      transition: all 0.3s ease;
      width: 100%;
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
      width: 100%;
    }
    
    .btn-primary-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
    }
    
    .btn-success-custom {
      background: linear-gradient(135deg, var(--success-color), #20c997);
      border: none;
      border-radius: 10px;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
      width: 100%;
    }
    
    .btn-success-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
    }
    
    .btn-info-custom {
      background: linear-gradient(135deg, var(--accent-color), #16a085);
      border: none;
      border-radius: 10px;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
      width: 100%;
    }
    
    .btn-info-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(26, 188, 156, 0.4);
    }
    
    .btn-view {
      background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
      color: white;
      padding: 8px 12px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.85rem;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      width: 100%;
      max-width: 120px;
      margin: 2px 0;
    }
    
    .btn-view:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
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
      margin: 2px;
      display: inline-block;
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
      font-size: clamp(1.1rem, 3vw, 1.3rem);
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
      margin-left: 0.5rem;
    }
    
    .animation-container {
      text-align: center;
      margin: 1rem 0;
      width: 100%;
    }
    
    .students-animation {
      font-size: clamp(2rem, 8vw, 3rem);
      animation: float 3s ease-in-out infinite;
    }
    
    .search-highlight {
      background-color: #fff3cd;
      font-weight: bold;
      padding: 2px 4px;
      border-radius: 4px;
    }
    
    .search-section {
      background: linear-gradient(135deg, #e3f2fd, #bbdefb);
      border-radius: 12px;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      border-left: 4px solid var(--secondary-color);
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
    
    /* Estilos para cards en móviles */
    .student-card {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      margin-bottom: 1rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      border-left: 4px solid var(--secondary-color);
    }
    
    .student-card-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 1rem;
      flex-wrap: wrap;
      gap: 0.5rem;
    }
    
    .student-name {
      font-weight: 600;
      color: var(--primary-color);
      font-size: 1.1rem;
      margin: 0;
    }
    
    .student-details {
      display: grid;
      grid-template-columns: 1fr;
      gap: 0.8rem;
    }
    
    .student-detail {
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
      text-align: center;
    }
    
    /* Media Queries específicas */
    @media (max-width: 1200px) {
      .card-body-custom {
        padding: 1.2rem;
      }
      
      .filter-card, .search-section {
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
      
      .filter-card, .search-section {
        padding: 1rem;
        margin-bottom: 1.5rem;
      }
      
      .table-custom th,
      .table-custom td {
        padding: 0.8rem 0.6rem;
      }
    }
    
    @media (max-width: 768px) {
      .card-header-custom {
        padding: 1rem;
      }
      
      .card-header-custom h2 {
        font-size: 1.5rem;
      }
      
      .results-header {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
      }
      
      .results-title {
        justify-content: center;
        text-align: center;
      }
      
      .students-animation {
        font-size: 2.5rem;
      }
      
      .table-custom {
        display: none; /* Ocultamos la tabla en móviles */
      }
      
      .student-cards-container {
        display: block; /* Mostramos las cards en móviles */
      }
      
      .search-section h4,
      .filter-card h4 {
        font-size: 1.2rem;
        text-align: center;
      }
    }
    
    @media (min-width: 769px) {
      .student-cards-container {
        display: none; /* Ocultamos las cards en desktop */
      }
    }
    
    @media (max-width: 576px) {
      .main-container {
        padding: 8px;
      }
      
      .card-body-custom {
        padding: 0.8rem;
      }
      
      .filter-card, .search-section {
        padding: 0.8rem;
        margin-bottom: 1rem;
        border-radius: 10px;
      }
      
      .student-card {
        padding: 1rem;
        margin-bottom: 0.8rem;
      }
      
      .student-name {
        font-size: 1rem;
      }
      
      .detail-label,
      .detail-value {
        font-size: 0.85rem;
      }
      
      .btn-view {
        max-width: 100%;
        padding: 10px 16px;
      }
      
      .form-control, .form-select {
        padding: 0.6rem 0.8rem;
      }
    }
    
    @media (max-width: 400px) {
      .main-container {
        padding: 5px;
      }
      
      .card-header-custom h2 {
        font-size: 1.3rem;
      }
      
      .student-card {
        padding: 0.8rem;
      }
      
      .student-detail {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.3rem;
      }
      
      .detail-value {
        text-align: left;
        width: 100%;
      }
      
      .badge-custom {
        font-size: 0.75rem;
        padding: 0.3rem 0.6rem;
      }
    }
    
    /* Mejoras para formularios en móviles */
    .form-grid {
      display: grid;
      gap: 1rem;
    }
    
    @media (max-width: 768px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
    }
    
    @media (min-width: 769px) {
      .form-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      }
    }
    
    /* Estilos para el estado vacío */
    .empty-state {
      text-align: center;
      padding: 3rem 1rem;
      color: #6c757d;
    }
    
    .empty-state i {
      font-size: 4rem;
      margin-bottom: 1rem;
      opacity: 0.5;
    }
  </style>
</head>
<body>
  <?php require dirname(__DIR__, 2) . '/layouts/menu_secretaria.php'; ?>
  <div class="main-container">
    <div class="card-main mb-4">
      <div class="card-header-custom">
        <div class="animation-container">
          <div class="students-animation">
            <i class="fas fa-users"></i>
          </div>
        </div>
        <h2>Listado de Estudiantes</h2>
        <div class="subtitle">Gestión de los estudiantes del centro educativo</div>
      </div>
    </div>
    
    <?php if ($eliminado): ?>
      <div class="alert alert-success-custom alert-custom mb-4">
        <i class="fas fa-check-circle me-2"></i>✅ Estudiante eliminado satisfactoriamente
      </div>
    <?php endif; ?>
    
    <div class="card-main">
      <div class="card-body-custom">
        <!-- Búsqueda Global -->
        <div class="search-section">
          <h4 class="text-primary mb-4"><i class="fas fa-search me-2"></i>Búsqueda Global de Estudiantes</h4>
          <form method="GET" class="form-grid">
            <div>
              <label for="busqueda" class="form-label">Buscar estudiante</label>
              <input type="text" class="form-control" id="busqueda" name="busqueda" value="<?= htmlspecialchars($busqueda) ?>" placeholder="Escriba nombre, apellidos, carnet de identidad...">
            </div>
            <div class="d-grid align-items-end">
              <button type="submit" class="btn btn-primary-custom">
                <i class="fas fa-search me-2"></i>Buscar Estudiantes
              </button>
            </div>
          </form>
          <div class="mt-3">
            <div class="form-text text-muted">
              <i class="fas fa-lightbulb me-1"></i>La búsqueda funciona con nombres, apellidos o carnet (insensible a tildes). Ejemplo: "Diaz" encontrará "Díaz"
            </div>
          </div>
        </div>

        <!-- Filtros por Especialidad y Grado -->
        <div class="filter-card">
          <h4 class="text-primary mb-4"><i class="fas fa-filter me-2"></i>Filtrar por Especialidad y Grado</h4>
          <form method="GET" class="form-grid">
            <div>
              <label for="especialidad" class="form-label">Especialidad</label>
              <select name="especialidad" id="especialidad" class="form-select">
                <option value="">Seleccione la especialidad</option>
                <?php foreach ($especialidades as $esp): ?>
                  <option value="<?= (int)$esp['id'] ?>" <?= ($especialidad_id == $esp['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($esp['nombre']) ?><?= ((int)$esp['activo'] === 0) ? ' (Deshabilitada)' : '' ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="grado" class="form-label">Grado</label>
              <select name="grado" id="grado" class="form-select">
                <option value="">Seleccione</option>
                <option value="1" <?= ($grado_raw === '1') ? 'selected' : '' ?>>1er año</option>
                <option value="2" <?= ($grado_raw === '2') ? 'selected' : '' ?>>2do año</option>
                <option value="3" <?= ($grado_raw === '3') ? 'selected' : '' ?>>3er año</option>
                <option value="0" <?= ($grado_raw === '0') ? 'selected' : '' ?>>Graduado</option>
                <option value="-1" <?= ($grado_raw === '-1') ? 'selected' : '' ?>>No activos</option>
              </select>
            </div>
            <div class="d-grid align-items-end">
              <button type="submit" class="btn btn-info-custom">
                <i class="fas fa-filter me-2"></i>Filtrar
              </button>
            </div>
          </form>
          <div class="mt-3">
            <div class="form-text text-muted">
              <i class="fas fa-info-circle me-1"></i>La opción "No activos" muestra estudiantes que pertenecieron a la especialidad pero actualmente no están activos
            </div>
          </div>
        </div>

        <?php
        // Función para normalizar texto (quitar tildes)
        function normalizarTexto($texto) {
          if (empty($texto)) return '';
          $texto = mb_strtolower($texto, 'UTF-8');
          $buscar = array('á', 'é', 'í', 'ó', 'ú', 'ñ', 'ü', 'à', 'è', 'ì', 'ò', 'ù');
          $reemplazar = array('a', 'e', 'i', 'o', 'u', 'n', 'u', 'a', 'e', 'i', 'o', 'u');
          $texto = str_replace($buscar, $reemplazar, $texto);
          return $texto;
        }
        
        function resaltarCoincidencia($texto, $busqueda) {
          if (empty($busqueda) || empty($texto)) return htmlspecialchars($texto);
          $textoNormalizado = normalizarTexto($texto);
          $busquedaNormalizada = normalizarTexto($busqueda);
          $pos = mb_stripos($textoNormalizado, $busquedaNormalizada);
          if ($pos !== false) {
            $longitud = mb_strlen($busqueda);
            $coincidencia = mb_substr($texto, $pos, $longitud);
            $textoResaltado = str_replace($coincidencia, "<span class='search-highlight'>" . htmlspecialchars($coincidencia) . "</span>", $texto);
            return $textoResaltado;
          }
          return htmlspecialchars($texto);
        }
        ?>
        
        <?php if ($error): ?>
          <div class="alert alert-danger-custom alert-custom"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if ($mostrarResultados): ?>
          <?php if ($total_estudiantes > 0): ?>
            <div class="results-header">
              <div>
                <h4 class="results-title">
                  <i class="fas fa-list-check"></i>
                  <?php if (!empty($busqueda)): ?>
                    Resultados de Búsqueda
                  <?php else: ?>
                    Resultados - <?= htmlspecialchars($gradoTexto) ?>
                  <?php endif; ?>
                  <span class="student-count"><?= $total_estudiantes ?> estudiantes</span>
                </h4>
                <?php if (!empty($busqueda)): ?>
                  <p class="text-muted mb-0 mt-1">
                    <i class="fas fa-search me-1"></i>Búsqueda: "<?= htmlspecialchars($busqueda) ?>"
                  </p>
                <?php endif; ?>
              </div>
              <?php if (empty($busqueda) && isset($grado_int) && in_array($grado_int, [1,2,3])): ?>
              <a href="<?= $base_url ?>/secretaria/notas/registro-masivo?especialidad=<?= $especialidad_id ?>&grado=<?= $grado_int ?>" class="btn btn-success-custom">
                <i class="fas fa-edit me-2"></i>Registro Masivo de Notas
              </a>
              <?php endif; ?>
            </div>

            <!-- Tabla para desktop -->
            <div class="table-responsive d-none d-md-block">
              <table class="table table-custom">
                <thead>
                  <tr>
                    <th>Nombre Completo</th>
                    <th>Carnet de Identidad</th>
                    <th>Especialidad</th>
                    <th>Grado</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($estudiantes as $row):
                    $nombre = $row['nombre'] ?? '';
                    $apellidos = $row['apellidos'] ?? '';
                    $carnet = $row['carnet_identidad'] ?? '';
                    $especialidad_nombre = $row['especialidad_nombre'] ?? '–';
                    $estado = $row['estado'] ?? 'Inactivo';
                    $gradoCell = '-';
                    if (isset($row['grado']) && $row['grado'] !== null && $row['grado'] !== '') {
                      $gradoInt = (int)$row['grado'];
                      $gradoCell = $gradoInt === 0 ? 'Graduado' : (string)$gradoInt . 'º';
                    }
                    $espActivo = (int)($row['esp_activo'] ?? 1);
                    $nombreCompleto = $nombre . ' ' . $apellidos;
                    if (!empty($busqueda)) {
                      $nombreCompletoMostrar = resaltarCoincidencia($nombreCompleto, $busqueda);
                      $carnetMostrar = resaltarCoincidencia($carnet, $busqueda);
                    } else {
                      $nombreCompletoMostrar = htmlspecialchars($nombreCompleto);
                      $carnetMostrar = htmlspecialchars($carnet);
                    }
                  ?>
                    <tr>
                      <td><strong><?= $nombreCompletoMostrar ?></strong></td>
                      <td><code><?= $carnetMostrar ?></code></td>
                      <td>
                        <?= htmlspecialchars($especialidad_nombre) ?>
                        <?php if ($espActivo === 0): ?>
                          <span class="badge-custom badge-inactive">Deshabilitada</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <span class="badge-custom <?= ($gradoInt === 0) ? 'badge-graduated' : '' ?>">
                          <?= htmlspecialchars($gradoCell) ?>
                        </span>
                      </td>
                      <td>
                        <?php if ($estado === 'ACTIVO'): ?>
                          <span class="badge-custom" style="background: var(--success-color);">Activo</span>
                        <?php else: ?>
                          <span class="badge-custom badge-inactive"><?= htmlspecialchars($estado) ?></span>
                        <?php endif; ?>
                      </td>
                      <td class="text-center">
                        <a href="<?= $base_url ?>/secretaria/estudiantes/perfil/<?= (int)$row['id'] ?>" class="btn-view">
                          <i class="fas fa-eye me-1"></i>Ver Perfil
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <!-- Cards para móviles -->
            <div class="student-cards-container d-md-none">
              <?php foreach ($estudiantes as $row):
                $nombre = $row['nombre'] ?? '';
                $apellidos = $row['apellidos'] ?? '';
                $carnet = $row['carnet_identidad'] ?? '';
                $especialidad_nombre = $row['especialidad_nombre'] ?? '–';
                $estado = $row['estado'] ?? 'Inactivo';
                $gradoCell = '-';
                if (isset($row['grado']) && $row['grado'] !== null && $row['grado'] !== '') {
                  $gradoInt = (int)$row['grado'];
                  $gradoCell = $gradoInt === 0 ? 'Graduado' : (string)$gradoInt . 'º año';
                }
                $espActivo = (int)($row['esp_activo'] ?? 1);
                $nombreCompleto = $nombre . ' ' . $apellidos;
                if (!empty($busqueda)) {
                  $nombreCompletoMostrar = resaltarCoincidencia($nombreCompleto, $busqueda);
                  $carnetMostrar = resaltarCoincidencia($carnet, $busqueda);
                } else {
                  $nombreCompletoMostrar = htmlspecialchars($nombreCompleto);
                  $carnetMostrar = htmlspecialchars($carnet);
                }
              ?>
                <div class="student-card">
                  <div class="student-card-header">
                    <h5 class="student-name"><?= $nombreCompletoMostrar ?></h5>
                    <span class="badge-custom <?= ($gradoInt === 0) ? 'badge-graduated' : '' ?>">
                      <?= htmlspecialchars($gradoCell) ?>
                    </span>
                  </div>
                  <div class="student-details">
                    <div class="student-detail">
                      <span class="detail-label">Carnet:</span>
                      <span class="detail-value"><code><?= $carnetMostrar ?></code></span>
                    </div>
                    <div class="student-detail">
                      <span class="detail-label">Especialidad:</span>
                      <span class="detail-value">
                        <?= htmlspecialchars($especialidad_nombre) ?>
                        <?php if ($espActivo === 0): ?>
                          <span class="badge-custom badge-inactive">Deshabilitada</span>
                        <?php endif; ?>
                      </span>
                    </div>
                    <div class="student-detail">
                      <span class="detail-label">Estado:</span>
                      <span class="detail-value">
                        <?php if ($estado === 'ACTIVO'): ?>
                          <span class="badge-custom" style="background: var(--success-color);">Activo</span>
                        <?php else: ?>
                          <span class="badge-custom badge-inactive"><?= htmlspecialchars($estado) ?></span>
                        <?php endif; ?>
                      </span>
                    </div>
                  </div>
                  <div class="card-actions">
                    <a href="<?= $base_url ?>/secretaria/estudiantes/perfil/<?= (int)$row['id'] ?>" class="btn-view">
                      <i class="fas fa-eye me-1"></i>Ver Perfil Completo
                    </a>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            
          <?php else: ?>
            <div class="alert alert-warning-custom alert-custom">
              <i class="fas fa-exclamation-triangle me-2"></i>
              <?php if (!empty($busqueda)): ?>
                ❌ No se encontraron estudiantes con la búsqueda "<?= htmlspecialchars($busqueda) ?>".
              <?php else: ?>
                ❌ No se encontraron estudiantes con esos criterios de filtro.
              <?php endif; ?>
            </div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
  
  <script src="<?= $base_url ?>/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const busquedaInput = document.getElementById('busqueda');
      if (busquedaInput && busquedaInput.value === '') {
        busquedaInput.focus();
      }
      
      // Limpiar filtros cuando se escribe en búsqueda
      busquedaInput.addEventListener('input', function() {
        if (this.value.length > 0) {
          document.getElementById('especialidad').value = '';
          document.getElementById('grado').value = '';
        }
      });
      
      // Limpiar búsqueda cuando se selecciona un filtro
      const especialidadSelect = document.getElementById('especialidad');
      const gradoSelect = document.getElementById('grado');
      
      if (especialidadSelect) {
        especialidadSelect.addEventListener('change', function() {
          if (this.value !== '') {
            busquedaInput.value = '';
          }
        });
      }
      
      if (gradoSelect) {
        gradoSelect.addEventListener('change', function() {
          if (this.value !== '') {
            busquedaInput.value = '';
          }
        });
      }
    });
  </script>
</body>
</html>