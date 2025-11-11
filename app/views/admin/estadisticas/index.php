<?php
// Verificar autenticación y rol
if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: " . BASE_URL . "/");
    exit();
}

// Inicializar variables
$totales = $totales ?? [];
$especialidades = $especialidades ?? [];
$grados = $grados ?? [];
$sexos = $sexos ?? [];
$estados = $estados ?? [];
$graduados = $graduados ?? [];
$suspensos = $suspensos ?? [];
$totalSuspensos = $totalSuspensos ?? 0;
$estadisticasEspecialidades = $estadisticasEspecialidades ?? [];
$especialidadesDetalle = $especialidadesDetalle ?? [];
$js_datos = $js_datos ?? '{}';
$initialView = $initialView ?? 'todas';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Estadísticas • Centro de Estudios</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="<?= $base_url ?>/img/favicon/favicon-96x96.png" sizes="96x96" />
  <link rel="icon" type="image/svg+xml" href="<?= $base_url ?>/img/favicon/favicon.svg" />
  <link rel="shortcut icon" href="<?= $base_url ?>/img/favicon/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="<?= $base_url ?>/img/favicon/apple-touch-icon.png" />
  <link rel="manifest" href="<?= $base_url ?>/img/favicon/site.webmanifest" />
  <link href="<?= $base_url ?>/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome desde CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    .dashboard-container {
      background: white;
      border-radius: 16px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
      padding: 2rem;
      margin-top: 2rem;
      border: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .section-title {
      color: var(--primary-color);
      font-weight: 700;
      margin-bottom: 2rem;
      position: relative;
      padding-bottom: 0.75rem;
      font-size: 1.8rem;
    }
    
    .section-title:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 80px;
      height: 4px;
      background: linear-gradient(90deg, var(--accent-color), var(--secondary-color));
      border-radius: 2px;
    }
    
    /* Tarjetas de estadísticas principales - COMPACTAS */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 1rem;
      margin-bottom: 2.5rem;
    }
    
    .stat-card {
      background: linear-gradient(135deg, #ffffff, #f8f9fa);
      border-radius: 12px;
      padding: 1rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
      border: 1px solid rgba(0, 0, 0, 0.04);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      text-align: center;
    }
    
    .stat-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
    }
    
    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--secondary-color), var(--accent-color));
    }
    
    .stat-icon {
      width: 45px;
      height: 45px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 0.75rem auto;
      font-size: 1.2rem;
      color: white;
    }
    
    .stat-icon.vigentes { background: linear-gradient(135deg, var(--secondary-color), #2980b9); }
    .stat-icon.notas { background: linear-gradient(135deg, var(--info-color), #138496); }
    .stat-icon.graduados { background: linear-gradient(135deg, var(--success-color), #1e7e34); }
    .stat-icon.bajas { background: linear-gradient(135deg, var(--danger-color), #c0392b); }
    .stat-icon.suspensos { background: linear-gradient(135deg, var(--warning-color), #212529); }
    
    .stat-value {
      font-size: 1.8rem;
      font-weight: 800;
      color: var(--primary-color);
      line-height: 1;
      margin-bottom: 0.25rem;
    }
    
    .stat-label {
      color: #6c757d;
      font-size: 0.8rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      line-height: 1.2;
    }
    
    /* Tarjetas de gráficos */
    .chart-card {
      background: white;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      margin-bottom: 2rem;
      border: 1px solid rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
      overflow: hidden;
    }
    
    .chart-card:hover {
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }
    
    .chart-header {
      background: linear-gradient(135deg, #f8f9fa, #e9ecef);
      padding: 1.25rem 1.5rem;
      border-bottom: 1px solid rgba(0, 0, 0, 0.06);
      font-weight: 700;
      color: var(--primary-color);
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    
    .chart-header i {
      color: var(--secondary-color);
      font-size: 1.2rem;
    }
    
    .chart-body {
      padding: 1.5rem;
    }
    
    /* Gráficos compactos */
    .chart-compact {
      max-height: 280px;
      height: 280px;
    }
    
    .chart-small {
      max-height: 220px;
      height: 220px;
    }
    
    .chart-mini {
      max-height: 180px;
      height: 180px;
    }
    
    /* Botones y controles */
    .btn-modern {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      border: none;
      border-radius: 12px;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      transition: all 0.3s ease;
      color: white;
      box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
    }
    
    .btn-modern:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
      color: white;
    }
    
    .btn-export {
      background: linear-gradient(135deg, var(--success-color), #1e7e34);
      box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }
    
    .btn-export:hover {
      box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
    }
    
    .view-select {
      background: white;
      border: 2px solid #e9ecef;
      border-radius: 12px;
      padding: 0.75rem 1rem;
      font-weight: 600;
      color: var(--primary-color);
      transition: all 0.3s ease;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    
    .view-select:focus {
      border-color: var(--accent-color);
      box-shadow: 0 0 0 3px rgba(26, 188, 156, 0.2);
    }
    
    /* Grid de gráficos */
    .charts-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    
    /* Tablas mejoradas */
    .table-modern {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
    }
    
    .table-modern thead {
      background: linear-gradient(135deg, var(--primary-color), #34495e);
      color: white;
    }
    
    .table-modern th {
      border: none;
      padding: 1rem;
      font-weight: 600;
      font-size: 0.9rem;
    }
    
    .table-modern td {
      padding: 0.875rem 1rem;
      vertical-align: middle;
      border-color: #f1f3f4;
    }
    
    .badge-modern {
      padding: 0.4rem 0.8rem;
      border-radius: 8px;
      font-weight: 700;
      font-size: 0.8rem;
    }
    
    .badge-act {
      background: linear-gradient(135deg, var(--success-color), #1e7e34);
      color: white;
    }
    
    .badge-inact {
      background: linear-gradient(135deg, #6c757d, #5a6268);
      color: white;
    }
    
    .nota-baja {
      color: var(--danger-color);
      font-weight: 800;
      background: rgba(231, 76, 60, 0.1);
      padding: 0.25rem 0.5rem;
      border-radius: 6px;
    }
    
    /* Navegación por pestañas */
    .nav-tabs-custom {
      background: white;
      border-radius: 12px;
      padding: 0.5rem;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
      margin-bottom: 2rem;
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
    }
    
    .nav-tab-custom {
      padding: 0.75rem 1.25rem;
      border-radius: 10px;
      border: none;
      background: transparent;
      color: #6c757d;
      font-weight: 600;
      transition: all 0.3s ease;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .nav-tab-custom:hover {
      background: rgba(52, 152, 219, 0.1);
      color: var(--secondary-color);
    }
    
    .nav-tab-custom.active {
      background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
      color: white;
      box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
    }
    
    /* Secciones */
    .view-section {
      display: none;
    }
    
    .section-hidden {
      display: none !important;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .dashboard-container {
        padding: 1.5rem;
        margin-top: 1rem;
      }
      
      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 0.8rem;
      }
      
      .charts-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
      }
      
      .chart-compact {
        max-height: 240px;
        height: 240px;
      }
      
      .chart-small {
        max-height: 200px;
        height: 200px;
      }
      
      .section-title {
        font-size: 1.5rem;
      }
      
      .stat-value {
        font-size: 1.6rem;
      }
      
      .nav-tabs-custom {
        flex-direction: column;
      }
    }
    
    @media (max-width: 480px) {
      .stats-grid {
        grid-template-columns: 1fr;
        gap: 0.8rem;
      }
    }
    
    /* Animaciones */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .fade-in {
      animation: fadeIn 0.5s ease-out;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="admin-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h4 mb-0"><i class="fas fa-chart-bar me-2"></i>Estadisticas del Centro</h1>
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
    <div class="dashboard-container fade-in">
      <h2 class="section-title">📈 Panel de Métricas del Centro</h2>
      
      <!-- Controles principales -->
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div class="d-flex gap-2 align-items-center flex-wrap">
          <a href="<?= $base_url ?>/admin/estadisticas?export=1" class="btn btn-modern btn-export">
            <i class="fas fa-file-excel me-2"></i>Exportar Reporte
          </a>
          
        </div>
        <div class="text-muted small">
          <i class="fas fa-sync-alt me-1"></i>Actualizado en tiempo real
        </div>
      </div>

      <!-- Navegación por pestañas -->
      <div class="nav-tabs-custom">
        <button class="nav-tab-custom active" data-view="todas">
          <i class="fas fa-th-large"></i> Vista Completa
        </button>
        <button class="nav-tab-custom" data-view="general">
          <i class="fas fa-tachometer-alt"></i> Resumen
        </button>
        <button class="nav-tab-custom" data-view="distribucion">
          <i class="fas fa-chart-bar"></i> Distribuciones
        </button>
        <button class="nav-tab-custom" data-view="rendimiento">
          <i class="fas fa-chart-line"></i> Rendimiento
        </button>
        <button class="nav-tab-custom" data-view="especialidades">
          <i class="fas fa-graduation-cap"></i> Especialidades
        </button>
      </div>

      <!-- SECCIÓN: Estadísticas principales -->
      <div class="view-section" data-section="general">
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-icon vigentes">
              <i class="fas fa-users"></i>
            </div>
            <div class="stat-value"><?= htmlspecialchars($totales['total_vigentes'] ?? 0) ?></div>
            <div class="stat-label">Estudiantes Vigentes</div>
          </div>
          
          <div class="stat-card">
            <div class="stat-icon notas">
              <i class="fas fa-clipboard-check"></i>
            </div>
            <div class="stat-value"><?= htmlspecialchars($totales['total_con_notas'] ?? 0) ?></div>
            <div class="stat-label">Con Calificaciones</div>
          </div>
          
          <div class="stat-card">
            <div class="stat-icon graduados">
              <i class="fas fa-user-graduate"></i>
            </div>
            <div class="stat-value"><?= htmlspecialchars($totales['total_graduados'] ?? 0) ?></div>
            <div class="stat-label">Graduados</div>
          </div>
          
          <div class="stat-card">
            <div class="stat-icon bajas">
              <i class="fas fa-user-times"></i>
            </div>
            <div class="stat-value"><?= htmlspecialchars($totales['total_bajas'] ?? 0) ?></div>
            <div class="stat-label">Bajas</div>
          </div>
          
          <div class="stat-card">
            <div class="stat-icon suspensos">
              <i class="fas fa-skull"></i>
            </div>
            <div class="stat-value"><?= htmlspecialchars($totalSuspensos) ?></div>
            <div class="stat-label">Suspensos</div>
          </div>
        </div>
      </div>

      <!-- SECCIÓN: Distribuciones -->
      <div class="view-section" data-section="distribucion">
        <div class="charts-grid">
          <div class="chart-card">
            <div class="chart-header">
              <i class="fas fa-venus-mars"></i>Distribución por Género
            </div>
            <div class="chart-body">
              <div class="chart-mini"><canvas id="genderChart"></canvas></div>
            </div>
          </div>
          
          <div class="chart-card">
            <div class="chart-header">
              <i class="fas fa-layer-group"></i>Distribución por Grado
            </div>
            <div class="chart-body">
              <div class="chart-mini"><canvas id="gradesChart"></canvas></div>
            </div>
          </div>
          
          <div class="chart-card">
            <div class="chart-header">
              <i class="fas fa-list-alt"></i>Estados Académicos
            </div>
            <div class="chart-body">
              <div class="chart-mini"><canvas id="statesChart"></canvas></div>
            </div>
          </div>
        </div>
      </div>

      <!-- SECCIÓN: Rendimiento -->
      <div class="view-section" data-section="rendimiento">
        <div class="row">
          <div class="col-lg-6 mb-4">
            <div class="chart-card">
              <div class="chart-header">
                <i class="fas fa-exclamation-triangle"></i>Estudiantes con Suspensos
              </div>
              <div class="chart-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div class="stat-value text-warning"><?= htmlspecialchars($totalSuspensos) ?></div>
                  <div class="stat-label">Estudiantes con notas < 60</div>
                </div>
                <div class="table-responsive">
                  <table class="table table-modern table-sm">
                    <thead>
                      <tr>
                        <th>Estudiante</th>
                        <th>Grado</th>
                        <th>Asignatura</th>
                        <th>Nota</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
                      $currentStudent = null;
                      $count = 0;
                      foreach ($suspensos as $s): 
                        if ($count >= 8) break;
                        $studentKey = $s['estudiante_id'] . '-' . $s['estudiante_nombre'] . '-' . $s['estudiante_apellidos'];
                      ?>
                        <tr>
                          <td>
                            <?php if ($currentStudent !== $studentKey): ?>
                              <strong><?= htmlspecialchars($s['estudiante_nombre'] . ' ' . $s['estudiante_apellidos']) ?></strong>
                              <?php $currentStudent = $studentKey; ?>
                            <?php endif; ?>
                          </td>
                          <td><?= (int)$s['grado'] ?>º</td>
                          <td class="small"><?= htmlspecialchars($s['asignatura']) ?></td>
                          <td><span class="nota-baja"><?= htmlspecialchars($s['nota']) ?></span></td>
                        </tr>
                      <?php 
                        $count++;
                      endforeach; ?>
                      <?php if (empty($suspensos)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">No hay estudiantes con suspensos</td></tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-lg-6 mb-4">
            <div class="chart-card">
              <div class="chart-header">
                <i class="fas fa-user-graduate"></i>Graduados por Especialidad
              </div>
              <div class="chart-body">
                <div class="chart-small"><canvas id="specialitiesGraduadosChart"></canvas></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- SECCIÓN: Especialidades -->
      <div class="view-section" data-section="especialidades">
        <div class="row">
          <div class="col-lg-6 mb-4">
            <div class="chart-card">
              <div class="chart-header">
                <i class="fas fa-graduation-cap"></i>Alumnos por Especialidad
              </div>
              <div class="chart-body">
                <div class="chart-compact"><canvas id="specialitiesChart"></canvas></div>
              </div>
            </div>
          </div>
          
          <div class="col-lg-6 mb-4">
            <div class="chart-card">
              <div class="chart-header">
                <i class="fas fa-toggle-on"></i>Estado de Especialidades
              </div>
              <div class="chart-body">
                <div class="chart-mini"><canvas id="espEstadoChart"></canvas></div>
                <div class="row text-center mt-3">
                  <div class="col-4">
                    <div class="stat-value"><?= $estadisticasEspecialidades['total_especialidades'] ?? 0 ?></div>
                    <div class="stat-label">Total</div>
                  </div>
                  <div class="col-4">
                    <div class="stat-value text-success"><?= $estadisticasEspecialidades['activas'] ?? 0 ?></div>
                    <div class="stat-label">Activas</div>
                  </div>
                  <div class="col-4">
                    <div class="stat-value text-secondary"><?= $estadisticasEspecialidades['inactivas'] ?? 0 ?></div>
                    <div class="stat-label">Inactivas</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="chart-card">
          <div class="chart-header">
            <i class="fas fa-list"></i>Detalle de Especialidades
          </div>
          <div class="chart-body">
            <div class="table-responsive">
              <table class="table table-modern">
                <thead>
                  <tr>
                    <th>Especialidad</th>
                    <th>Estado</th>
                    <th>Alumnos Vigentes</th>
                    <th>ID</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($especialidadesDetalle as $esp): ?>
                    <tr>
                      <td>
                        <i class="fas fa-graduation-cap text-primary me-2"></i>
                        <strong><?= htmlspecialchars($esp['nombre'] ?? 'Sin nombre') ?></strong>
                      </td>
                      <td>
                        <?php if ((int)$esp['activo'] === 1): ?>
                          <span class="badge-modern badge-act">ACTIVA</span>
                        <?php else: ?>
                          <span class="badge-modern badge-inact">INACTIVA</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <span class="stat-value" style="font-size: 1.2rem;"><?= (int)$esp['alumnos_vigentes'] ?></span>
                      </td>
                      <td class="text-muted">#<?= (int)$esp['id'] ?></td>
                    </tr>
                  <?php endforeach; ?>
                  <?php if (empty($especialidadesDetalle)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">No hay especialidades registradas</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="<?= $base_url ?>/js/bootstrap.bundle.min.js"></script>
  <script src="<?= $base_url ?>/js/chart.js"></script>
  <script>
    // Datos desde PHP
    const datos = <?= $js_datos ?>;
    
    // Paleta de colores mejorada
    const palette = [
      '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b',
      '#858796', '#5a5c69', '#2e59d9', '#6f42c1', '#20c997',
      '#fd7e14', '#e83e8c', '#6610f2', '#6f42c1', '#d63384'
    ];
    
    function colorAt(i) { return palette[i % palette.length]; }

    // Opciones modernas para Chart.js
    const modernOptions = {
      maintainAspectRatio: false,
      responsive: true,
      plugins: {
        legend: { 
          position: 'bottom', 
          labels: { 
            boxWidth: 12, 
            padding: 12, 
            font: { size: 11, weight: '600' },
            color: '#2c3e50'
          } 
        },
        tooltip: { 
          bodyFont: { size: 12 }, 
          titleFont: { size: 12 },
          backgroundColor: 'rgba(44, 62, 80, 0.9)',
          cornerRadius: 8
        }
      }
    };

    // Gráficos de distribución compactos
    function renderGenderChart() {
      const el = document.getElementById('genderChart');
      if (!el || el._rendered) return;
      const labels = datos.sexos.map(r => r.sexo || 'Desconocido');
      const data = datos.sexos.map(r => Number(r.cnt));
      const colors = labels.map((_,i) => colorAt(i));
      
      new Chart(el.getContext('2d'), { 
        type: 'doughnut',
        data: { 
          labels, 
          datasets: [{ 
            data, 
            backgroundColor: colors,
            borderColor: '#fff',
            borderWidth: 2,
            hoverOffset: 8
          }] 
        }, 
        options: modernOptions 
      });
      el._rendered = true;
    }

    function renderGradesChart() {
      const el = document.getElementById('gradesChart');
      if (!el || el._rendered) return;
      const labels = datos.grados.map(r => (r.grado === null ? 'N/A' : `${r.grado}º Año`));
      const data = datos.grados.map(r => Number(r.cnt));
      const colors = labels.map((_,i) => colorAt(i));
      
      new Chart(el.getContext('2d'), {
        type: 'pie',
        data: { 
          labels, 
          datasets: [{ 
            data, 
            backgroundColor: colors,
            borderColor: '#fff',
            borderWidth: 2
          }] 
        },
        options: modernOptions
      });
      el._rendered = true;
    }

    function renderStatesChart() {
      const el = document.getElementById('statesChart');
      if (!el || el._rendered) return;
      const labels = datos.estados.map(r => r.estado || 'Otro');
      const data = datos.estados.map(r => Number(r.cnt));
      const colors = labels.map((_,i) => colorAt(i));
      
      new Chart(el.getContext('2d'), {
        type: 'polarArea',
        data: { 
          labels, 
          datasets: [{ 
            data, 
            backgroundColor: colors,
            borderColor: '#fff',
            borderWidth: 1
          }] 
        },
        options: modernOptions
      });
      el._rendered = true;
    }

    function renderSpecialitiesChart() {
      const el = document.getElementById('specialitiesChart');
      if (!el || el._rendered) return;
      const labels = datos.especialidades.map(r => r.name || 'Sin nombre');
      const data = datos.especialidades.map(r => Number(r.cnt));
      const colors = labels.map((_,i) => colorAt(i));
      
      new Chart(el.getContext('2d'), {
        type: 'bar',
        data: { 
          labels, 
          datasets: [{ 
            label: 'Alumnos', 
            data, 
            backgroundColor: colors,
            borderColor: colors.map(c => c.replace('0.8', '1')),
            borderWidth: 1,
            borderRadius: 6,
            borderSkipped: false,
          }] 
        },
        options: {
          ...modernOptions,
          indexAxis: 'y',
          plugins: { legend: { display: false } },
          scales: {
            x: { 
              beginAtZero: true, 
              ticks: { precision: 0 },
              grid: { color: 'rgba(0,0,0,0.05)' }
            },
            y: { 
              ticks: { autoSkip: false },
              grid: { display: false }
            }
          }
        }
      });
      el._rendered = true;
    }

    function renderGraduadosChart() {
      const el = document.getElementById('specialitiesGraduadosChart');
      if (!el || el._rendered) return;
      const labels = datos.graduados.map(r => r.name || 'Sin nombre');
      const data = datos.graduados.map(r => Number(r.cnt));
      const colors = labels.map((_,i) => colorAt(i));
      
      new Chart(el.getContext('2d'), {
        type: 'bar',
        data: { 
          labels, 
          datasets: [{ 
            label: 'Graduados', 
            data, 
            backgroundColor: colors.map(c => c + 'CC'),
            borderColor: colors,
            borderWidth: 2,
            borderRadius: 4
          }] 
        },
        options: {
          ...modernOptions,
          plugins: { legend: { display: false } },
          scales: {
            y: { 
              beginAtZero: true, 
              ticks: { precision: 0 },
              grid: { color: 'rgba(0,0,0,0.05)' }
            },
            x: { 
              grid: { display: false }
            }
          }
        }
      });
      el._rendered = true;
    }

    function renderEspEstadoChart() {
      const el = document.getElementById('espEstadoChart');
      if (!el || el._rendered) return;
      const labels = ['Activas', 'Inactivas'];
      const data = [Number(datos.espEstado.activas||0), Number(datos.espEstado.inactivas||0)];
      const colors = ['#1cc88a', '#858796'];
      
      new Chart(el.getContext('2d'), {
        type: 'doughnut',
        data: { 
          labels, 
          datasets: [{ 
            data, 
            backgroundColor: colors,
            borderColor: '#fff',
            borderWidth: 3,
            hoverOffset: 12
          }] 
        },
        options: {
          ...modernOptions,
          cutout: '70%',
          plugins: {
            ...modernOptions.plugins,
            legend: { position: 'bottom' }
          }
        }
      });
      el._rendered = true;
    }

    // Sistema de navegación mejorado
    (function(){
      const viewSections = {
        'todas': ['general', 'distribucion', 'rendimiento', 'especialidades'],
        'general': ['general'],
        'distribucion': ['distribucion'],
        'rendimiento': ['rendimiento'],
        'especialidades': ['especialidades']
      };

      const viewSelect = document.getElementById('viewSelect');
      const navTabs = document.querySelectorAll('.nav-tab-custom');
      const sections = document.querySelectorAll('.view-section');
      let currentView = '<?= $initialView ?>' || 'todas';

      function showView(view) {
        // Actualizar navegación
        navTabs.forEach(tab => {
          tab.classList.toggle('active', tab.dataset.view === view);
        });
        
        if (viewSelect) {
          viewSelect.value = view;
        }

        // Mostrar/ocultar secciones
        sections.forEach(section => {
          const shouldShow = viewSections[view]?.includes(section.dataset.section);
          section.style.display = shouldShow ? 'block' : 'none';
        });

        // Renderizar gráficos cuando sean visibles
        setTimeout(() => {
          if (view === 'todas' || view === 'distribucion') {
            renderGenderChart();
            renderGradesChart();
            renderStatesChart();
          }
          if (view === 'todas' || view === 'rendimiento') {
            renderGraduadosChart();
          }
          if (view === 'todas' || view === 'especialidades') {
            renderSpecialitiesChart();
            renderEspEstadoChart();
          }
        }, 100);

        // Actualizar URL
        history.replaceState(null, '', `?view=${encodeURIComponent(view)}`);
      }

      // Event listeners
      navTabs.forEach(tab => {
        tab.addEventListener('click', () => {
          currentView = tab.dataset.view;
          showView(currentView);
        });
      });

      if (viewSelect) {
        viewSelect.addEventListener('change', (e) => {
          currentView = e.target.value;
          showView(currentView);
        });
      }

      // Inicializar
      showView(currentView);
    })();
  </script>
</body>
</html>