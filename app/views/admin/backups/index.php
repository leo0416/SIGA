<?php
// Verificar autenticación y rol
if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: " . BASE_URL . "/");
    exit();
}

// Inicializar variables
$mensajeExito = $mensajeExito ?? '';
$mensajeError = $mensajeError ?? '';
$backups = $backups ?? [];
$alertas = $alertas ?? [];
$estadisticas = $estadisticas ?? [];
$csrf_token = $csrf_token ?? '';
$configAutomatica = $configAutomatica ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Backups • Centro de Estudios</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="<?php echo $base_url; ?>/img/favicon/favicon-96x96.png" sizes="96x96" />
  <link rel="icon" type="image/svg+xml" href="<?php echo $base_url; ?>/img/favicon/favicon.svg" />
  <link rel="shortcut icon" href="<?php echo $base_url; ?>/img/favicon/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="<?php echo $base_url; ?>/img/favicon/apple-touch-icon.png" />
  <link rel="manifest" href="<?php echo $base_url; ?>/img/favicon/site.webmanifest" />
  <link href="<?php echo $base_url; ?>/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo $base_url; ?>/css/font-awesome/css/all.min.css">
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
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
      padding: 2rem;
      margin-top: 2rem;
    }
    
    .section-title {
      color: var(--primary-color);
      font-weight: 600;
      margin-bottom: 1.5rem;
      position: relative;
      padding-bottom: 0.5rem;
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
    
    .card {
      border: none;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
      margin-bottom: 1.5rem;
      transition: all 0.3s ease;
    }
    
    .card:hover {
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.12);
    }
    
    .card-header {
      background-color: white;
      border-bottom: 1px solid rgba(0, 0, 0, 0.08);
      padding: 1.25rem 1.5rem;
      font-weight: 600;
      color: var(--primary-color);
    }
    
    .card-body {
      padding: 1.5rem;
    }
    
    .btn-primary-custom {
      background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
      border: none;
      border-radius: 8px;
      padding: 0.6rem 1.2rem;
      font-weight: 500;
      transition: all 0.3s ease;
      color: white;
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
    }
    
    .btn-success-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
      color: white;
    }
    
    .btn-warning-custom {
      background: linear-gradient(to right, var(--warning-color), #e67e22);
      border: none;
      border-radius: 8px;
      padding: 0.6rem 1.2rem;
      font-weight: 500;
      transition: all 0.3s ease;
      color: white;
    }
    
    .btn-warning-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
      color: white;
    }
    
    .btn-danger-custom {
      background: linear-gradient(to right, var(--danger-color), #c0392b);
      border: none;
      border-radius: 8px;
      padding: 0.6rem 1.2rem;
      font-weight: 500;
      transition: all 0.3s ease;
      color: white;
    }
    
    .btn-danger-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
      color: white;
    }
    
    .btn-info-custom {
      background: linear-gradient(to right, var(--info-color), #138496);
      border: none;
      border-radius: 8px;
      padding: 0.6rem 1.2rem;
      font-weight: 500;
      transition: all 0.3s ease;
      color: white;
    }
    
    .btn-info-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(23, 162, 184, 0.4);
      color: white;
    }
    
    .form-control, .form-select {
      border-radius: 8px;
      border: 1px solid #dee2e6;
      padding: 0.6rem 0.75rem;
      transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--accent-color);
      box-shadow: 0 0 0 0.2rem rgba(26, 188, 156, 0.25);
    }
    
    .menu-container {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
      padding: 1rem;
      margin-bottom: 1.5rem;
    }
    
    .alert-custom {
      border-radius: 8px;
      border: none;
      padding: 0.75rem 1rem;
    }
    
    .output-box {
      background-color: #f8f9fa;
      border-radius: 6px;
      padding: 0.75rem;
      margin-top: 1rem;
      font-size: 0.9rem;
      min-height: 50px;
    }
    
    .action-icon {
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
      color: var(--primary-color);
    }
    
    .stats-card {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      border-radius: 8px;
      padding: 1rem;
      text-align: center;
      margin-bottom: 1.5rem;
    }
    
    .alerta-critico {
      border-left: 4px solid var(--danger-color);
      background: linear-gradient(135deg, #fff5f5, #fed7d7);
    }
    
    .alerta-advertencia {
      border-left: 4px solid var(--warning-color);
      background: linear-gradient(135deg, #fffaf0, #feebc8);
    }
    
    .alerta-info {
      border-left: 4px solid var(--info-color);
      background: linear-gradient(135deg, #f0f9ff, #e1f5fe);
    }
    
    .backup-item {
      border: 1px solid #e9ecef;
      border-radius: 8px;
      padding: 1rem;
      margin-bottom: 0.75rem;
      transition: all 0.3s ease;
    }
    
    .backup-item:hover {
      border-color: var(--accent-color);
      box-shadow: 0 2px 8px rgba(26, 188, 156, 0.15);
    }
    
    .badge-tipo {
      font-size: 0.7rem;
      padding: 0.25rem 0.5rem;
    }
    
    .progress {
      height: 8px;
      border-radius: 4px;
    }
    
    .estadistica-card {
      text-align: center;
      padding: 1rem;
      border-radius: 8px;
      background: white;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .estadistica-valor {
      font-size: 1.5rem;
      font-weight: bold;
      color: var(--primary-color);
    }
    
    .estadistica-label {
      font-size: 0.85rem;
      color: #6c757d;
    }
    
    .modal-content {
      border-radius: 10px;
      border: none;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    
    .modal-header {
      background-color: var(--primary-color);
      color: white;
      border-radius: 10px 10px 0 0;
      padding: 1.25rem 1.5rem;
    }
    
    .modal-title {
      font-weight: 600;
    }
    
    .btn-close {
      filter: invert(1);
    }
    
    /* Estilos para el panel de backup automático */
    .config-item {
      padding: 0.5rem 0;
      border-bottom: 1px solid #eee;
    }
    
    .config-item:last-child {
      border-bottom: none;
    }
    
    .config-label {
      font-weight: 600;
      color: #2c3e50;
      font-size: 0.9rem;
    }
    
    .config-value {
      color: #7f8c8d;
      font-size: 0.9rem;
    }
    
    .config-badge {
      font-size: 0.75rem;
    }
    
    @media (max-width: 768px) {
      .dashboard-container {
        padding: 1rem;
      }
      
      .card-body {
        padding: 1rem;
      }
      
      .btn-action {
        margin-bottom: 0.5rem;
        width: 100%;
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
          <h1 class="h4 mb-0"><i class="fas fa-database me-2"></i>Administración de Backups</h1>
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

  <!-- Menú administrativo -->
  <?php include dirname(dirname(__DIR__)) . '/layouts/menu_admin.php'; ?>

  <!-- Main Content -->
  <div class="container my-4">
    <div class="dashboard-container">
      <h2 class="section-title">Gestión de Copias de Seguridad</h2>
      
      <!-- Mensajes de éxito/error -->
      <?php if ($mensajeExito): ?>
        <div class="alert alert-success alert-custom">
          <i class="fas fa-check-circle me-2"></i><?= $mensajeExito ?>
        </div>
      <?php endif; ?>
      <?php if ($mensajeError): ?>
        <div class="alert alert-danger alert-custom">
          <i class="fas fa-exclamation-circle me-2"></i><?= $mensajeError ?>
        </div>
      <?php endif; ?>

      <!-- Sistema de Alertas -->
      <?php if (!empty($alertas)): ?>
        <div class="mb-4">
          <h5 class="mb-3"><i class="fas fa-bell me-2"></i>Alertas del Sistema</h5>
          <?php foreach ($alertas as $alerta): ?>
            <div class="alert alert-<?= $alerta['tipo'] === 'critico' ? 'danger' : ($alerta['tipo'] === 'advertencia' ? 'warning' : 'info') ?> alert-custom d-flex align-items-center">
              <i class="<?= $alerta['icono'] ?> me-2 fa-lg"></i>
              <span><?= $alerta['mensaje'] ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <!-- Estadísticas -->
      <div class="row mb-4">
        <div class="col-md-3">
          <div class="estadistica-card">
            <div class="estadistica-valor"><?= $estadisticas['total'] ?? 0 ?></div>
            <div class="estadistica-label">Total Backups</div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="estadistica-card">
            <div class="estadistica-valor"><?= $estadisticas['tamaño_total'] ?? '0 B' ?></div>
            <div class="estadistica-label">Espacio Usado</div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="estadistica-card">
            <div class="estadistica-valor"><?= $estadisticas['por_tipo']['sql'] ?? 0 ?></div>
            <div class="estadistica-label">Backups SQL</div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="estadistica-card">
            <div class="estadistica-valor">
              <?php if ($configAutomatica && $configAutomatica['habilitado']): ?>
                <i class="fas fa-check text-success"></i>
              <?php else: ?>
                <i class="fas fa-times text-danger"></i>
              <?php endif; ?>
            </div>
            <div class="estadistica-label">Auto Backup</div>
          </div>
        </div>
      </div>

      <div class="row g-4">
        <!-- Exportar -->
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              <i class="fas fa-download me-2"></i>Exportar Base de Datos
            </div>
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                  <i class="fas fa-download text-primary fa-lg"></i>
                </div>
                <div>
                  <h5 class="mb-1">Generar Copia de Seguridad</h5>
                  <p class="text-muted mb-0">Crea un archivo .sql comprimido con toda la estructura y datos actuales.</p>
                </div>
              </div>
              <button id="btnExport" class="btn btn-primary-custom w-100">
                <i class="fas fa-download me-2"></i>Generar Backup
              </button>
              <div class="progress mt-2 d-none" id="progressExport">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
              </div>
              <div id="outputExport" class="output-box"></div>
            </div>
          </div>
        </div>

        <!-- Importar -->
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              <i class="fas fa-upload me-2"></i>Importar Base de Datos
            </div>
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                  <i class="fas fa-upload text-warning fa-lg"></i>
                </div>
                <div>
                  <h5 class="mb-1">Restaurar desde Archivo</h5>
                  <p class="text-muted mb-0">Reemplaza la base de datos actual por el contenido de un archivo .sql o .zip.</p>
                </div>
              </div>
              
              <form id="formImport" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <div class="mb-3">
                  <label class="form-label fw-semibold">Seleccionar archivo .sql o .zip</label>
                  <input type="file" name="sqlfile" accept=".sql,.zip,.txt" class="form-control" required>
                </div>
                <div class="form-check mb-3">
                  <input type="checkbox" id="confirmImport" class="form-check-input">
                  <label for="confirmImport" class="form-check-label">
                    Confirmo que deseo reemplazar la base de datos actual
                  </label>
                </div>
                <button class="btn btn-warning-custom w-100" type="submit">
                  <i class="fas fa-upload me-2"></i>Importar y Reemplazar
                </button>
              </form>
              <div id="outputImport" class="output-box"></div>
            </div>
          </div>
        </div>

        <!-- Backup Automático Resumido -->
        <div class="col-md-6">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <div>
                <i class="fas fa-robot me-2"></i>Backup Automático
              </div>
              <a href="<?= $base_url ?>/admin/backups/automatico" class="btn btn-sm btn-info-custom">
                <i class="fas fa-cog me-1"></i>Gestionar
              </a>
            </div>
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <div class="bg-info bg-opacity-10 p-3 rounded-circle me-3">
                  <i class="fas fa-robot text-info fa-lg"></i>
                </div>
                <div>
                  <h5 class="mb-1">Programación Automática</h5>
                  <p class="text-muted mb-0">Configura backups automáticos según tu preferencia.</p>
                </div>
              </div>

              <div id="panelConfiguracionResumen">
                <?php if ($configAutomatica): ?>
                  <div class="config-item">
                    <div class="config-label">Estado:</div>
                    <div class="config-value">
                      <?php if ($configAutomatica['habilitado']): ?>
                        <span class="badge bg-success config-badge">HABILITADO</span>
                      <?php else: ?>
                        <span class="badge bg-secondary config-badge">DESHABILITADO</span>
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="config-item">
                    <div class="config-label">Frecuencia:</div>
                    <div class="config-value">
                      <?= ucfirst($configAutomatica['frecuencia']) ?>
                      <?php if ($configAutomatica['frecuencia'] === 'semanal'): ?>
                        (<?= ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'][$configAutomatica['dia_semana'] - 1] ?>)
                      <?php elseif ($configAutomatica['frecuencia'] === 'mensual'): ?>
                        (Día <?= $configAutomatica['dia_mes'] ?>)
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="config-item">
                    <div class="config-label">Hora ejecución:</div>
                    <div class="config-value"><?= $configAutomatica['hora_ejecucion'] ?></div>
                  </div>
                  <div class="config-item">
                    <div class="config-label">Próxima ejecución:</div>
                    <div class="config-value">
                      <?php if ($configAutomatica['proxima_ejecucion'] && $configAutomatica['proxima_ejecucion'] !== '0000-00-00 00:00:00'): ?>
                        <?= date('d/m/Y H:i', strtotime($configAutomatica['proxima_ejecucion'])) ?>
                      <?php else: ?>
                        No programada
                      <?php endif; ?>
                    </div>
                  </div>
                <?php else: ?>
                  <div class="text-center text-muted py-3">
                    <i class="fas fa-cog fa-2x mb-2 d-block"></i>
                    <p>No hay configuración de backup automático</p>
                    <a href="<?= $base_url ?>/admin/backups/automatico" class="btn btn-info-custom btn-sm">
                      <i class="fas fa-plus me-1"></i>Configurar Ahora
                    </a>
                  </div>
                <?php endif; ?>
              </div>

              <div class="mt-3">
                <a href="<?= $base_url ?>/admin/backups/automatico" class="btn btn-info-custom w-100">
                  <i class="fas fa-cog me-2"></i>Gestionar Configuración Automática
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Limpiar Base de Datos -->
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              <i class="fas fa-broom me-2"></i>Limpiar Base de Datos
            </div>
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <div class="bg-danger bg-opacity-10 p-3 rounded-circle me-3">
                  <i class="fas fa-exclamation-triangle text-danger fa-lg"></i>
                </div>
                <div>
                  <h5 class="mb-1">Eliminar Todas las Tablas</h5>
                  <p class="text-muted mb-0">Se creará automáticamente una copia de seguridad antes de eliminar todas las tablas de la base de datos.</p>
                </div>
              </div>
              <button id="btnClean" class="btn btn-danger-custom w-100">
                <i class="fas fa-broom me-2"></i>Limpiar Base de Datos
              </button>
              <div id="outputClean" class="output-box"></div>
            </div>
          </div>
        </div>

        <!-- Historial de Backups -->
        <div class="col-12">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <div>
                <i class="fas fa-history me-2"></i>Historial de Backups
              </div>
              <button id="btnRefreshBackups" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-sync-alt me-1"></i>Actualizar
              </button>
            </div>
            <div class="card-body">
              <div id="listaBackups">
                <?php if (!empty($backups)): ?>
                  <?php foreach ($backups as $backup): ?>
                    <div class="backup-item">
                      <div class="row align-items-center">
                        <div class="col-md-3">
                          <div class="d-flex align-items-center">
                            <i class="fas fa-<?= $backup['tipo'] === 'zip' ? 'file-archive' : 'file-code' ?> text-primary me-2"></i>
                            <div>
                              <strong class="d-block"><?= htmlspecialchars($backup['nombre']) ?></strong>
                              <small class="text-muted"><?= $backup['fecha_formateada'] ?></small>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-2">
                          <span class="badge bg-<?= $backup['tipo'] === 'zip' ? 'success' : 'info' ?> badge-tipo">
                            <?= strtoupper($backup['tipo']) ?>
                          </span>
                        </div>
                        <div class="col-md-2">
                          <small class="text-muted"><?= $backup['tamaño'] ?></small>
                        </div>
                        <div class="col-md-5 text-end">
                          <button class="btn btn-sm btn-info-custom btn-action btn-verificar" data-nombre="<?= htmlspecialchars($backup['nombre']) ?>">
                            <i class="fas fa-check-circle me-1"></i>Verificar
                          </button>
                          <button class="btn btn-sm btn-success-custom btn-action btn-descargar" data-nombre="<?= htmlspecialchars($backup['nombre']) ?>">
                            <i class="fas fa-download me-1"></i>Descargar
                          </button>
                          <button class="btn btn-sm btn-danger-custom btn-action btn-eliminar" data-nombre="<?= htmlspecialchars($backup['nombre']) ?>">
                            <i class="fas fa-trash me-1"></i>Eliminar
                          </button>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="text-center text-muted py-4">
                    <i class="fas fa-database fa-3x mb-3 d-block"></i>
                    <p>No hay backups disponibles</p>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="mt-4 small text-muted">
        <i class="fas fa-info-circle me-1"></i>
        Backups y logs: <code>storage/backups/</code>. 
        Los backups antiguos se eliminan automáticamente después de 30 días.
      </div>
    </div>
  </div>

  <!-- Modal confirmación (reutilizable) -->
  <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">
            <i class="fas fa-exclamation-triangle text-warning me-2"></i>Confirmar acción
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <p id="confirmText" class="mb-2"></p>
          <p class="small text-muted mb-0" id="confirmDetails"></p>
        </div>
        <div class="modal-footer">
          <button type="button" id="confirmCancel" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" id="confirmAccept" class="btn btn-danger">Aceptar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal resultados verificación -->
  <div class="modal fade" id="verificationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">
            <i class="fas fa-check-circle text-success me-2"></i>Resultado de Verificación
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div id="verificationResult"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>

  <script src="<?php echo $base_url; ?>/js/bootstrap.bundle.min.js"></script>
  <script>
    // CSRF Token para todas las peticiones
    const CSRF_TOKEN = '<?= $csrf_token ?>';

    document.addEventListener('DOMContentLoaded', function () {
      var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      tooltipTriggerList.forEach(function (el) { new bootstrap.Tooltip(el); });
    });

    // Función mejorada para peticiones AJAX
    async function postFormData(fd) {
      try {
        // Asegurar que siempre se envíe el CSRF token
        if (!fd.get('csrf_token')) {
          fd.append('csrf_token', CSRF_TOKEN);
        }

        const resp = await fetch('<?= $base_url ?>/admin/backups', {
          method: 'POST', 
          body: fd,
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        });
        
        if (!resp.ok) {
          throw new Error(`Error HTTP: ${resp.status}`);
        }
        
        const contentType = resp.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
          const text = await resp.text();
          throw new Error('Respuesta no JSON: ' + text.substring(0, 200));
        }
        
        return await resp.json();
      } catch (error) {
        console.error('Error en postFormData:', error);
        return { 
          ok: false, 
          error: 'Error de conexión: ' + error.message 
        };
      }
    }

    // Simulación de progreso para exportación
    function simularProgreso() {
      const progressBar = document.getElementById('progressExport');
      const bar = progressBar.querySelector('.progress-bar');
      
      progressBar.classList.remove('d-none');
      let progress = 0;
      
      const interval = setInterval(() => {
        progress += Math.random() * 15;
        if (progress >= 90) {
          progress = 90; // Mantener en 90% hasta que termine realmente
        }
        bar.style.width = progress + '%';
      }, 300);
      
      return interval;
    }

    // Export
    document.getElementById('btnExport').addEventListener('click', async () => {
      const out = document.getElementById('outputExport');
      const progressInterval = simularProgreso();
      
      out.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin me-2"></i>Creando copia de seguridad...</div>';
      
      const fd = new FormData(); 
      fd.append('action', 'export');
      fd.append('csrf_token', CSRF_TOKEN);
      
      const res = await postFormData(fd);
      
      clearInterval(progressInterval);
      document.getElementById('progressExport').classList.add('d-none');
      
      if (res.ok) {
        const tipo = res.comprimido ? 'ZIP comprimido' : 'SQL';
        out.innerHTML = `<div class="text-success">
          <i class="fas fa-check-circle me-2"></i>Copia creada exitosamente (${tipo}): 
          <a href="../${res.file}" target="_blank" rel="noopener" class="fw-bold">${res.file}</a>
        </div>`;
        
        // Actualizar lista de backups
        if (res.backups) {
          actualizarListaBackups(res.backups);
        }
      } else {
        out.innerHTML = '<div class="text-danger"><i class="fas fa-times-circle me-2"></i>Error al crear copia: ' + (res.error || JSON.stringify(res)) + '</div>';
      }
    });

    // Clean DB with confirmation modal
    (function () {
      const modalEl = document.getElementById('confirmModal');
      const confirmText = document.getElementById('confirmText');
      const confirmDetails = document.getElementById('confirmDetails');
      const confirmAccept = document.getElementById('confirmAccept');
      const bsModal = new bootstrap.Modal(modalEl);

      document.getElementById('btnClean').addEventListener('click', () => {
        confirmText.textContent = 'Se creará una copia de seguridad y luego se eliminarán todas las tablas. Esta operación es irreversible desde esta interfaz. ¿Deseas continuar?';
        confirmDetails.textContent = 'Se recomienda descargar una copia de seguridad manual antes de proceder.';
        bsModal.show();
        
        confirmAccept.onclick = async function () {
          bsModal.hide();
          const out = document.getElementById('outputClean');
          out.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin me-2"></i>Creando copia y eliminando tablas...</div>';
          
          const fd = new FormData(); 
          fd.append('action', 'clean_db');
          fd.append('csrf_token', CSRF_TOKEN);
          
          const res = await postFormData(fd);
          if (res.ok) {
            out.innerHTML = `<div class="text-success">
              <i class="fas fa-check-circle me-2"></i>${res.message || 'Base de datos limpiada.'}
            </div>`;
            
            // Actualizar lista de backups
            if (res.backups) {
              actualizarListaBackups(res.backups);
            }
          } else {
            out.innerHTML = `<div class="text-danger">
              <i class="fas fa-times-circle me-2"></i>Error al limpiar la base: ${res.error || JSON.stringify(res)}
              ${res.backup ? ' (backup: ' + res.backup + ')' : ''}
            </div>`;
          }
        };
      });
    })();

    // Import
    document.getElementById('formImport').addEventListener('submit', async (e) => {
      e.preventDefault();
      const out = document.getElementById('outputImport');
      const fileInput = e.currentTarget.querySelector('input[type=file]');
      
      if (!fileInput.files[0]) { 
        out.innerHTML = '<div class="text-warning"><i class="fas fa-exclamation-triangle me-2"></i>Selecciona un archivo .sql o .zip</div>'; 
        return; 
      }
      
      if (!document.getElementById('confirmImport').checked) { 
        out.innerHTML = '<div class="text-warning"><i class="fas fa-exclamation-triangle me-2"></i>Marca la casilla de confirmación.</div>'; 
        return; 
      }
      
      const modalEl = document.getElementById('confirmModal');
      const confirmText = document.getElementById('confirmText');
      const confirmDetails = document.getElementById('confirmDetails');
      const confirmAccept = document.getElementById('confirmAccept');
      const bsModal = new bootstrap.Modal(modalEl);
      
      confirmText.textContent = 'La importación reemplazará la base de datos actual. Se creará una copia previa automáticamente. ¿Continuar?';
      confirmDetails.textContent = 'Esta operación no se puede deshacer. Asegúrate de tener una copia de seguridad reciente.';
      bsModal.show();
      
      confirmAccept.onclick = async function () {
        bsModal.hide();
        out.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin me-2"></i>Subiendo y ejecutando importación...</div>';
        
        const fd = new FormData();
        fd.append('action', 'import');
        fd.append('confirm', 'yes');
        fd.append('csrf_token', CSRF_TOKEN);
        fd.append('sqlfile', fileInput.files[0]);

        const res = await postFormData(fd);
        if (res.ok) {
          let msg = `<div class="text-success"><i class="fas fa-check-circle me-2"></i>${res.message || 'Importación completada.'}`;
          if (res.backup_before_import) msg += ` (copia previa: ${res.backup_before_import})`;
          msg += '</div>';
          out.innerHTML = msg;
          
          // Actualizar lista de backups
          if (res.backups) {
            actualizarListaBackups(res.backups);
          }
        } else {
          let msg = `<div class="text-danger"><i class="fas fa-times-circle me-2"></i>Error en la importación: ${res.error || JSON.stringify(res)}`;
          if (res.backup_before_import) msg += ` (copia creada: ${res.backup_before_import})`;
          if (res.restore_error) msg += ` (error al restaurar backup: ${res.restore_error})`;
          msg += '</div>';
          out.innerHTML = msg;
        }
      };
    });

    // Gestión de backups existentes
    document.addEventListener('click', function (e) {
      // Actualizar lista
      if (e.target.closest('#btnRefreshBackups')) {
        actualizarListaBackupsDesdeServidor();
      }
      
      // Verificar backup
      const btnVerificar = e.target.closest('.btn-verificar');
      if (btnVerificar) {
        const nombre = btnVerificar.getAttribute('data-nombre');
        verificarBackup(nombre);
      }
      
      // Descargar backup
      const btnDescargar = e.target.closest('.btn-descargar');
      if (btnDescargar) {
        const nombre = btnDescargar.getAttribute('data-nombre');
        descargarBackup(nombre);
      }
      
      // Eliminar backup
      const btnEliminar = e.target.closest('.btn-eliminar');
      if (btnEliminar) {
        const nombre = btnEliminar.getAttribute('data-nombre');
        eliminarBackup(nombre);
      }
    });

    // Funciones para gestión de backups
    async function actualizarListaBackupsDesdeServidor() {
      const fd = new FormData();
      fd.append('action', 'listar');
      fd.append('csrf_token', CSRF_TOKEN);
      
      const res = await postFormData(fd);
      if (res.ok && res.backups) {
        actualizarListaBackups(res.backups);
      }
    }

    function actualizarListaBackups(backups) {
      const lista = document.getElementById('listaBackups');
      
      if (backups.length === 0) {
        lista.innerHTML = `
          <div class="text-center text-muted py-4">
            <i class="fas fa-database fa-3x mb-3 d-block"></i>
            <p>No hay backups disponibles</p>
          </div>
        `;
        return;
      }
      
      let html = '';
      backups.forEach(backup => {
        html += `
          <div class="backup-item">
            <div class="row align-items-center">
              <div class="col-md-3">
                <div class="d-flex align-items-center">
                  <i class="fas fa-${backup.tipo === 'zip' ? 'file-archive' : 'file-code'} text-primary me-2"></i>
                  <div>
                    <strong class="d-block">${escapeHtml(backup.nombre)}</strong>
                    <small class="text-muted">${backup.fecha_formateada}</small>
                  </div>
                </div>
              </div>
              <div class="col-md-2">
                <span class="badge bg-${backup.tipo === 'zip' ? 'success' : 'info'} badge-tipo">
                  ${backup.tipo.toUpperCase()}
                </span>
              </div>
              <div class="col-md-2">
                <small class="text-muted">${backup.tamaño}</small>
              </div>
              <div class="col-md-5 text-end">
                <button class="btn btn-sm btn-info-custom btn-action btn-verificar" data-nombre="${escapeHtml(backup.nombre)}">
                  <i class="fas fa-check-circle me-1"></i>Verificar
                </button>
                <button class="btn btn-sm btn-success-custom btn-action btn-descargar" data-nombre="${escapeHtml(backup.nombre)}">
                  <i class="fas fa-download me-1"></i>Descargar
                </button>
                <button class="btn btn-sm btn-danger-custom btn-action btn-eliminar" data-nombre="${escapeHtml(backup.nombre)}">
                  <i class="fas fa-trash me-1"></i>Eliminar
                </button>
              </div>
            </div>
          </div>
        `;
      });
      
      lista.innerHTML = html;
    }

    async function verificarBackup(nombre) {
        const fd = new FormData();
        fd.append('action', 'verificar');
        fd.append('csrf_token', CSRF_TOKEN);
        fd.append('nombre', nombre);
        
        const res = await postFormData(fd);
        const modal = new bootstrap.Modal(document.getElementById('verificationModal'));
        const resultDiv = document.getElementById('verificationResult');
        
        if (res.ok) {
            let html = `
                <div class="text-success">
                    <i class="fas fa-check-circle fa-2x mb-3 d-block"></i>
                    <h5>Backup Verificado Correctamente</h5>
                    <p>${res.message}</p>
            `;
            
            // Mostrar tipo de archivo
            if (res.tipo_archivo) {
                html += `<p><strong>Tipo de archivo:</strong> ${res.tipo_archivo.toUpperCase()}</p>`;
            }
            
            // Mostrar tablas esenciales si está disponible
            if (res.tablas_esenciales) {
                html += `<p><strong>Tablas esenciales:</strong> ${res.tablas_esenciales}</p>`;
            }
            
            // Mostrar tamaño si está disponible
            if (res.tamaño) {
                html += `<p><strong>Tamaño:</strong> ${res.tamaño}</p>`;
            }
            
            // Mostrar advertencia si existe
            if (res.advertencia) {
                html += `<div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    ${res.advertencia}
                </div>`;
            }
            
            html += `</div>`;
            resultDiv.innerHTML = html;
        } else {
            let html = `
                <div class="text-danger">
                    <i class="fas fa-exclamation-triangle fa-2x mb-3 d-block"></i>
                    <h5>Error en Verificación</h5>
                    <p>${res.error}</p>
            `;
            
            // Mostrar tablas faltantes si están disponibles
            if (res.tablas_faltantes && res.tablas_faltantes.length > 0) {
                html += `<p><strong>Tablas faltantes:</strong> ${res.tablas_faltantes.join(', ')}</p>`;
            }
            
            html += `</div>`;
            resultDiv.innerHTML = html;
        }
        
        modal.show();
    }

    async function descargarBackup(nombre) {
      const fd = new FormData();
      fd.append('action', 'descargar');
      fd.append('csrf_token', CSRF_TOKEN);
      fd.append('nombre', nombre);
      
      // Crear un formulario temporal para la descarga
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = '<?= $base_url ?>/admin/backups';
      form.style.display = 'none';
      
      for (let [key, value] of fd) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = value;
        form.appendChild(input);
      }
      
      document.body.appendChild(form);
      form.submit();
      document.body.removeChild(form);
    }

    async function eliminarBackup(nombre) {
      const modalEl = document.getElementById('confirmModal');
      const confirmText = document.getElementById('confirmText');
      const confirmDetails = document.getElementById('confirmDetails');
      const confirmAccept = document.getElementById('confirmAccept');
      const bsModal = new bootstrap.Modal(modalEl);

      confirmText.textContent = `¿Estás seguro de que deseas eliminar el backup "${nombre}"?`;
      confirmDetails.textContent = 'Esta acción no se puede deshacer. El archivo será eliminado permanentemente.';
      bsModal.show();
      
      confirmAccept.onclick = async function () {
        bsModal.hide();
        
        const fd = new FormData();
        fd.append('action', 'eliminar');
        fd.append('csrf_token', CSRF_TOKEN);
        fd.append('nombre', nombre);
        
        const res = await postFormData(fd);
        if (res.ok) {
          // Mostrar mensaje de éxito
          const alerta = document.createElement('div');
          alerta.className = 'alert alert-success alert-custom';
          alerta.innerHTML = `<i class="fas fa-check-circle me-2"></i>${res.message}`;
          document.querySelector('.dashboard-container').prepend(alerta);
          
          // Actualizar lista
          if (res.backups) {
            actualizarListaBackups(res.backups);
          }
          
          // Remover alerta después de 5 segundos
          setTimeout(() => alerta.remove(), 5000);
        } else {
          const alerta = document.createElement('div');
          alerta.className = 'alert alert-danger alert-custom';
          alerta.innerHTML = `<i class="fas fa-times-circle me-2"></i>Error: ${res.error}`;
          document.querySelector('.dashboard-container').prepend(alerta);
          
          setTimeout(() => alerta.remove(), 5000);
        }
      };
    }

    // Utilidad para escape HTML
    function escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
    }
  </script>
</body>
</html>