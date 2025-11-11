<?php
// Verificar autenticación y rol
if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
    header("Location: " . $base_url . "/");
    exit();
}

// Variables del controlador - INICIALIZAR TODAS CON VALORES POR DEFECTO
$tablas_existen = $tablas_existen ?? false;
$especialidades = $especialidades ?? [];
$anios = $anios ?? [];
$bajas = $bajas ?? [];
$filtro_especialidad = $filtro_especialidad ?? '';
$filtro_anio = $filtro_anio ?? '';
$filtro_busqueda = $filtro_busqueda ?? '';
$filtro_grado = $filtro_grado ?? '';
$filtro_fecha_desde = $filtro_fecha_desde ?? '';
$filtro_fecha_hasta = $filtro_fecha_hasta ?? '';
$filtro_usuario = $filtro_usuario ?? '';
$filtro_motivo = $filtro_motivo ?? '';
$hay_filtros = $hay_filtros ?? false;
$msj_ok = $msj_ok ?? null;
$msj_err = $msj_err ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Historial de Bajas - SIGA</title>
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
    
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
    }
    
    .main-container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 20px;
    }
    
    .card-main {
      border: none;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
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
      font-size: 2.2rem;
    }
    
    .card-body-custom {
      padding: 2rem;
    }
    
    .filtros-container {
      background: linear-gradient(135deg, #f8f9fa, #e9ecef);
      border-radius: 15px;
      padding: 1.5rem;
      margin-bottom: 2rem;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
      border: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .btn-primary-custom {
      background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
      border: none;
      border-radius: 10px;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
    }
    
    .btn-primary-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
      color: white;
    }
    
    .btn-back {
      background: linear-gradient(135deg, #6c757d, #5a6268);
      border: none;
      border-radius: 10px;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
      text-decoration: none;
    }
    
    .btn-back:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
      color: white;
      text-decoration: none;
    }
    
    .table-custom {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      background: white;
    }
    
    .table-custom thead {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
    }
    
    .table-custom th {
      border: none;
      padding: 1rem;
      font-weight: 600;
      font-size: 0.95rem;
    }
    
    .table-custom td {
      padding: 1rem;
      vertical-align: middle;
      border-color: #f1f3f4;
    }
    
    .badge-custom {
      background: var(--warning-color);
      color: white;
      font-weight: 600;
      padding: 0.4rem 0.7rem;
      border-radius: 20px;
      font-size: 0.8rem;
    }
    
    .badge-success {
      background: var(--success-color);
    }
    
    .badge-danger {
      background: var(--danger-color);
    }
    
    .badge-info {
      background: var(--secondary-color);
    }
    
    .badge-secondary {
      background: #6c757d;
    }
    
    .alert-custom {
      border-radius: 12px;
      border: none;
      padding: 1.25rem;
      text-align: center;
      margin-bottom: 1.5rem;
    }
    
    .alert-success-custom {
      background: linear-gradient(135deg, var(--success-color), #20c997);
      color: white;
    }
    
    .alert-danger-custom {
      background: linear-gradient(135deg, var(--danger-color), #c0392b);
      color: white;
    }
    
    .alert-warning-custom {
      background: linear-gradient(135deg, var(--warning-color), #e67e22);
      color: white;
    }
    
    .animation-container {
      text-align: center;
      margin: 1rem 0;
    }
    
    .students-animation {
      font-size: 3rem;
      animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
    
    .empty-state {
      text-align: center;
      padding: 3rem;
      color: #6c757d;
    }
    
    .empty-state i {
      font-size: 4rem;
      margin-bottom: 1rem;
      opacity: 0.5;
    }
    
    .btn-outline-primary {
      border: 1px solid var(--secondary-color);
      color: var(--secondary-color);
      transition: all 0.3s ease;
    }
    
    .btn-outline-primary:hover {
      background: var(--secondary-color);
      color: white;
      transform: translateY(-1px);
    }
    
    .modal-content {
      border-radius: 15px;
      border: none;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }
    
    .modal-header {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      border-bottom: none;
      border-radius: 15px 15px 0 0;
      padding: 1.5rem;
    }
    
    .modal-title {
      font-weight: 600;
    }
    
    .modal-body {
      padding: 2rem;
    }
    
    .modal-footer {
      border-top: none;
      padding: 1.5rem;
      background: #f8f9fa;
      border-radius: 0 0 15px 15px;
    }

    /* Estilos para filtros mejorados */
    .input-group .btn-outline-secondary:hover {
      background-color: #dc3545;
      border-color: #dc3545;
      color: white;
    }

    .badge .btn-close {
      font-size: 0.7rem;
      padding: 0.3rem;
    }

    #filtrosAvanzados {
      background: rgba(255, 255, 255, 0.7);
      border-radius: 10px;
      padding: 1rem;
      margin-top: 1rem;
      border: 1px dashed #dee2e6;
    }

    /* Animaciones suaves */
    .form-select, .form-control {
      transition: all 0.3s ease;
    }

    .form-select:focus, .form-control:focus {
      transform: translateY(-1px);
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }
    
    @media (max-width: 768px) {
      .card-header-custom h2 {
        font-size: 1.8rem;
      }
      
      .card-body-custom {
        padding: 1.5rem;
      }
      
      .table-responsive {
        font-size: 0.9rem;
      }
      
      .filtros-container .row {
        gap: 1rem;
      }

      #filtrosActivos .d-flex {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
      }
    }
    
    @media (max-width: 576px) {
      .main-container {
        padding: 10px;
      }
      
      .btn-back {
        width: 100%;
        justify-content: center;
      }
    }
  </style>
</head>
<body>
  <!-- Menu -->
  <?php require dirname(__DIR__, 2) . '/layouts/menu_secretaria.php'; ?>

  <div class="main-container">
    <!-- Mensajes Flash -->
    <?php if (!empty($msj_ok)): ?>
      <div class="alert alert-success-custom alert-custom">
        <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($msj_ok) ?>
      </div>
    <?php endif; ?>
    <?php if (!empty($msj_err)): ?>
      <div class="alert alert-danger-custom alert-custom">
        <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($msj_err) ?>
      </div>
    <?php endif; ?>

    <!-- Botón Atrás -->
    <a href="<?= $base_url ?>/secretaria/estudiantes/listado" class="btn btn-back">
      <i class="fas fa-arrow-left me-2"></i>Volver al listado de estudiantes
    </a>

    <!-- Tarjeta Principal -->
    <div class="card-main">
      <div class="card-header-custom">
        <div class="animation-container">
          <div class="students-animation">
            <i class="fas fa-archive"></i>
          </div>
        </div>
        <h2>Historial de Bajas</h2>
        <div class="subtitle">Registro de estudiantes eliminados del sistema</div>
      </div>
      
      <div class="card-body-custom">
        <?php if (!$tablas_existen): ?>
          <div class="alert alert-warning-custom alert-custom">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Las tablas de historial de bajas no están creadas. Los estudiantes eliminados no se están archivando.
            <br><small>Contacte al administrador del sistema para crear las tablas necesarias.</small>
          </div>
        <?php else: ?>
          <!-- Filtros Mejorados -->
          <div class="filtros-container">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0 text-primary">
                <i class="fas fa-sliders-h me-2"></i>Filtros Avanzados
              </h5>
              <div>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="limpiarFiltros()">
                  <i class="fas fa-broom me-1"></i>Limpiar
                </button>
                <button type="button" class="btn btn-sm btn-outline-info" onclick="toggleFiltrosAvanzados()">
                  <i class="fas fa-cogs me-1"></i>Avanzados
                </button>
              </div>
            </div>

            <form method="GET" action="<?= $base_url ?>/secretaria/bajas" id="filtrosForm" class="row g-3">
              <!-- Filtros Básicos -->
              <div class="col-md-3">
                <label for="especialidad" class="form-label">
                  <i class="fas fa-book me-1"></i>Especialidad
                </label>
                <select name="especialidad" id="especialidad" class="form-select" onchange="actualizarContador()">
                  <option value="">Todas las especialidades</option>
                  <?php foreach ($especialidades as $id => $nombre): ?>
                    <option value="<?= $id ?>" <?= $filtro_especialidad == $id ? 'selected' : '' ?>>
                      <?= htmlspecialchars($nombre) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              
              <div class="col-md-2">
                <label for="anio" class="form-label">
                  <i class="fas fa-calendar me-1"></i>Año
                </label>
                <select name="anio" id="anio" class="form-select" onchange="actualizarContador()">
                  <option value="">Todos</option>
                  <?php foreach ($anios as $anio): ?>
                    <option value="<?= $anio ?>" <?= $filtro_anio == $anio ? 'selected' : '' ?>>
                      <?= $anio ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-md-2">
                <label for="grado_baja" class="form-label">
                  <i class="fas fa-graduation-cap me-1"></i>Grado
                </label>
                <select name="grado_baja" id="grado_baja" class="form-select" onchange="actualizarContador()">
                  <option value="">Todos</option>
                  <option value="0" <?= $filtro_grado == '0' ? 'selected' : '' ?>>Graduados</option>
                  <option value="1" <?= $filtro_grado == '1' ? 'selected' : '' ?>>1° Año</option>
                  <option value="2" <?= $filtro_grado == '2' ? 'selected' : '' ?>>2° Año</option>
                  <option value="3" <?= $filtro_grado == '3' ? 'selected' : '' ?>>3° Año</option>
                </select>
              </div>
              
              <div class="col-md-3">
                <label for="busqueda" class="form-label">
                  <i class="fas fa-search me-1"></i>Búsqueda
                </label>
                <div class="input-group">
                  <input type="text" name="busqueda" id="busqueda" class="form-control" 
                         placeholder="Nombre, apellidos, CI..." 
                         value="<?= htmlspecialchars($filtro_busqueda) ?>"
                         oninput="debounceSearch()">
                  <button type="button" class="btn btn-outline-secondary" onclick="limpiarBusqueda()">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
              
              <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary-custom w-100">
                  <i class="fas fa-filter me-2"></i>Filtrar
                  <span id="contadorFiltros" class="badge bg-light text-dark ms-1">0</span>
                </button>
              </div>

              <!-- Filtros Avanzados (Ocultos inicialmente) -->
              <div id="filtrosAvanzados" class="row g-3 mt-2" style="display: none;">
                <div class="col-md-3">
                  <label for="fecha_desde" class="form-label">
                    <i class="fas fa-calendar-minus me-1"></i>Fecha desde
                  </label>
                  <input type="date" name="fecha_desde" id="fecha_desde" 
                         class="form-control" value="<?= htmlspecialchars($filtro_fecha_desde) ?>">
                </div>
                
                <div class="col-md-3">
                  <label for="fecha_hasta" class="form-label">
                    <i class="fas fa-calendar-plus me-1"></i>Fecha hasta
                  </label>
                  <input type="date" name="fecha_hasta" id="fecha_hasta" 
                         class="form-control" value="<?= htmlspecialchars($filtro_fecha_hasta) ?>">
                </div>
                
                <div class="col-md-3">
                  <label for="usuario_baja" class="form-label">
                    <i class="fas fa-user me-1"></i>Usuario baja
                  </label>
                  <input type="text" name="usuario_baja" id="usuario_baja" class="form-control"
                         placeholder="Usuario que dio de baja..."
                         value="<?= htmlspecialchars($filtro_usuario) ?>">
                </div>
                
                <div class="col-md-3">
                  <label for="motivo_baja" class="form-label">
                    <i class="fas fa-comment me-1"></i>Motivo
                  </label>
                  <select name="motivo_baja" id="motivo_baja" class="form-select">
                    <option value="">Todos los motivos</option>
                    <option value="ELIMINACIÓN POR SECRETARÍA" <?= $filtro_motivo == 'ELIMINACIÓN POR SECRETARÍA' ? 'selected' : '' ?>>Eliminación por secretaría</option>
                    <option value="SOLICITUD DEL ESTUDIANTE" <?= $filtro_motivo == 'SOLICITUD DEL ESTUDIANTE' ? 'selected' : '' ?>>Solicitud del estudiante</option>
                    <option value="FINALIZACIÓN DE ESTUDIOS" <?= $filtro_motivo == 'FINALIZACIÓN DE ESTUDIOS' ? 'selected' : '' ?>>Finalización de estudios</option>
                  </select>
                </div>
              </div>
            </form>

            <!-- Estado de filtros activos -->
            <div id="filtrosActivos" class="mt-3">
              <?php if ($hay_filtros): ?>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                  <small class="text-muted">Filtros activos:</small>
                  <?php if (!empty($filtro_especialidad) && isset($especialidades[$filtro_especialidad])): ?>
                    <span class="badge bg-primary">
                      Especialidad: <?= htmlspecialchars($especialidades[$filtro_especialidad]) ?>
                      <button type="button" class="btn-close btn-close-white ms-1" onclick="removerFiltro('especialidad')"></button>
                    </span>
                  <?php endif; ?>
                  <?php if (!empty($filtro_anio)): ?>
                    <span class="badge bg-success">
                      Año: <?= $filtro_anio ?>
                      <button type="button" class="btn-close btn-close-white ms-1" onclick="removerFiltro('anio')"></button>
                    </span>
                  <?php endif; ?>
                  <?php if (!empty($filtro_grado)): ?>
                    <span class="badge bg-warning text-dark">
                      Grado: <?= $filtro_grado == '0' ? 'Graduado' : $filtro_grado . '° Año' ?>
                      <button type="button" class="btn-close ms-1" onclick="removerFiltro('grado_baja')"></button>
                    </span>
                  <?php endif; ?>
                  <?php if (!empty($filtro_busqueda)): ?>
                    <span class="badge bg-info">
                      Búsqueda: "<?= htmlspecialchars($filtro_busqueda) ?>"
                      <button type="button" class="btn-close btn-close-white ms-1" onclick="removerFiltro('busqueda')"></button>
                    </span>
                  <?php endif; ?>
                  <a href="<?= $base_url ?>/secretaria/bajas" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-times me-1"></i>Quitar todos
                  </a>
                </div>
              <?php endif; ?>
            </div>
          </div>

          <!-- Tabla de Resultados -->
          <?php if (empty($bajas)): ?>
            <div class="empty-state">
              <i class="fas fa-inbox"></i>
              <?php if (!$hay_filtros): ?>
                <h3>Seleccione filtros para buscar</h3>
                <p>Utilice los filtros de arriba para visualizar los estudiantes dados de baja.</p>
              <?php else: ?>
                <h3>No hay registros de bajas</h3>
                <p>No se encontraron estudiantes dados de baja con los criterios seleccionados.</p>
                <a href="<?= $base_url ?>/secretaria/bajas" class="btn btn-primary-custom mt-3">
                  <i class="fas fa-times me-2"></i>Limpiar filtros
                </a>
              <?php endif; ?>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover table-custom">
                <thead>
                  <tr>
                    <th>Estudiante</th>
                    <th>Carnet Identidad</th>
                    <th>Especialidad</th>
                    <th>Grado</th>
                    <th>Fecha de Baja</th>
                    <th>Usuario</th>
                    <th>Registros</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($bajas as $baja): ?>
                    <tr>
                      <td>
                        <strong><?= htmlspecialchars($baja['nombre'] . ' ' . $baja['apellidos']) ?></strong>
                      </td>
                      <td><?= htmlspecialchars($baja['carnet_identidad']) ?></td>
                      <td>
                        <?php 
                        if (isset($baja['especialidad_nombre']) && !empty($baja['especialidad_nombre'])) {
                            echo htmlspecialchars($baja['especialidad_nombre']);
                        } else {
                            // Si no hay nombre, mostrar el ID como fallback
                            echo 'Especialidad ID: ' . htmlspecialchars($baja['especialidad_id']);
                        }
                        ?>
                      </td>
                      <td>
                        <?php if ($baja['grado'] == 0): ?>
                          <span class="badge badge-custom badge-success">Graduado</span>
                        <?php else: ?>
                          <span class="badge badge-custom"><?= $baja['grado'] ?>° Grado</span>
                        <?php endif; ?>
                      </td>
                      <td><?= date('d/m/Y H:i', strtotime($baja['fecha_baja'])) ?></td>
                      <td><?= htmlspecialchars($baja['usuario_baja']) ?></td>
                      <td>
                        <small class="text-muted">
                          <i class="fas fa-sticky-note me-1"></i><?= $baja['total_notas'] ?> notas<br>
                          <i class="fas fa-users me-1"></i><?= $baja['total_representantes'] ?> representantes
                        </small>
                      </td>
                      <td>
                        <button class="btn btn-sm btn-outline-primary" 
                                onclick="verDetalles(<?= $baja['id'] ?>)"
                                title="Ver detalles completos">
                          <i class="fas fa-eye"></i>
                        </button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            
            <!-- Información de resultados -->
            <div class="mt-3 text-center text-muted">
              <small>
                <i class="fas fa-info-circle me-1"></i>
                Mostrando <?= count($bajas) ?> registro(s) de bajas
                <?php if ($hay_filtros): ?>
                  - <a href="<?= $base_url ?>/secretaria/bajas" class="text-decoration-none">Ver todos</a>
                <?php endif; ?>
              </small>
            </div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Modal para detalles -->
  <div class="modal fade" id="detallesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">
            <i class="fas fa-user-graduate me-2"></i>Detalles del Estudiante Dado de Baja
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="detallesContent">
          <div class="text-center">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Cargando...</span>
            </div>
            <p class="mt-2">Cargando información del estudiante...</p>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times me-1"></i>Cerrar
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="<?= $base_url ?>/js/bootstrap.bundle.min.js"></script>
  <script>
    // Variables para debounce
    let searchTimeout;

    // Función para búsqueda con debounce
    function debounceSearch() {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(() => {
        actualizarContador();
        // Auto-submit después de 1.5 segundos sin escribir
        if (document.getElementById('busqueda').value.length >= 2) {
          document.getElementById('filtrosForm').submit();
        }
      }, 1500);
    }

    // Mostrar/ocultar filtros avanzados
    function toggleFiltrosAvanzados() {
      const avanzados = document.getElementById('filtrosAvanzados');
      const boton = event.target;
      
      if (avanzados.style.display === 'none') {
        avanzados.style.display = 'block';
        boton.innerHTML = '<i class="fas fa-cogs me-1"></i>Básicos';
        boton.classList.remove('btn-outline-info');
        boton.classList.add('btn-info', 'text-white');
      } else {
        avanzados.style.display = 'none';
        boton.innerHTML = '<i class="fas fa-cogs me-1"></i>Avanzados';
        boton.classList.remove('btn-info', 'text-white');
        boton.classList.add('btn-outline-info');
      }
    }

    // Contador de filtros activos
    function actualizarContador() {
      const form = document.getElementById('filtrosForm');
      const formData = new FormData(form);
      let filtrosActivos = 0;
      
      for (let [key, value] of formData.entries()) {
        if (value && key !== 'busqueda') {
          filtrosActivos++;
        }
      }
      
      const contador = document.getElementById('contadorFiltros');
      contador.textContent = filtrosActivos;
      
      if (filtrosActivos > 0) {
        contador.classList.remove('bg-light', 'text-dark');
        contador.classList.add('bg-warning', 'text-dark');
      } else {
        contador.classList.remove('bg-warning', 'text-dark');
        contador.classList.add('bg-light', 'text-dark');
      }
    }

    // Limpiar todos los filtros
    function limpiarFiltros() {
      if (confirm('¿Estás seguro de que quieres limpiar todos los filtros?')) {
        window.location.href = '<?= $base_url ?>/secretaria/bajas';
      }
    }

    // Limpiar solo la búsqueda
    function limpiarBusqueda() {
      document.getElementById('busqueda').value = '';
      document.getElementById('filtrosForm').submit();
    }

    // Remover filtro individual
    function removerFiltro(filtro) {
      const url = new URL(window.location.href);
      url.searchParams.delete(filtro);
      window.location.href = url.toString();
    }

    function verDetalles(id) {
      // Mostrar spinner de carga
      document.getElementById('detallesContent').innerHTML = `
        <div class="text-center py-4">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Cargando...</span>
          </div>
          <p class="mt-2">Cargando información del estudiante...</p>
        </div>
      `;
      
      const modal = new bootstrap.Modal(document.getElementById('detallesModal'));
      modal.show();
      
      // Hacer la petición al endpoint correcto
      fetch(`<?= $base_url ?>/secretaria/estudiantes/detalles-baja/${id}`)
        .then(response => {
          if (!response.ok) {
            // Si el servidor responde con error, obtener el mensaje de error
            return response.text().then(errorText => {
              throw new Error(errorText || `Error ${response.status}: ${response.statusText}`);
            });
          }
          return response.text();
        })
        .then(data => {
          document.getElementById('detallesContent').innerHTML = data;
        })
        .catch(error => {
          console.error('Error:', error);
          document.getElementById('detallesContent').innerHTML = `
            <div class="alert alert-danger m-3">
              <i class="fas fa-exclamation-triangle me-2"></i>
              <strong>Error:</strong> ${error.message}
            </div>
          `;
        });
    }

    // Inicializar contador al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
      actualizarContador();
      
      // Auto-enfoque en búsqueda
      const busquedaInput = document.getElementById('busqueda');
      if (busquedaInput) {
        busquedaInput.focus();
      }
      
      // Atajos de teclado
      document.addEventListener('keydown', function(e) {
        // Ctrl + F para enfocar en búsqueda
        if (e.ctrlKey && e.key === 'f') {
          e.preventDefault();
          document.getElementById('busqueda').focus();
        }
        
        // Escape para limpiar búsqueda
        if (e.key === 'Escape') {
          const busquedaInput = document.getElementById('busqueda');
          if (document.activeElement === busquedaInput && busquedaInput.value) {
            busquedaInput.value = '';
            busquedaInput.focus();
          }
        }
      });
    });
  </script>
</body>
</html>