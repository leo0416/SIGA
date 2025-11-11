<?php
// Verificar autenticación y rol
if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: " . BASE_URL . "/");
    exit();
}

// Inicializar variables
$mensajeExito = $mensajeExito ?? '';
$mensajeError = $mensajeError ?? '';
$configAutomatica = $configAutomatica ?? [];
$csrf_token = $csrf_token ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Backup Automático • Centro de Estudios</title>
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
    }
    
    .config-value {
      color: #7f8c8d;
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
          <h1 class="h4 mb-0"><i class="fas fa-robot me-2"></i>Backup Automático</h1>
        </div>
        <div class="d-flex align-items-center">
          <div class="user-info me-3">
            <i class="fas fa-user-circle me-1"></i>
            <span><?= htmlspecialchars($_SESSION['user']) ?></span>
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
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title mb-0">Configuración de Backup Automático</h2>
        
      </div>
      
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

      <div class="row">
        <!-- Panel de Configuración Actual -->
        <div class="col-md-4 mb-4">
          <div class="card h-100">
            <div class="card-header bg-info text-white">
              <i class="fas fa-cog me-2"></i>Configuración Actual
            </div>
            <div class="card-body">
              <div id="panelConfiguracion">
                <?php if ($configAutomatica && $configAutomatica['id'] > 0): ?>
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
                    <div class="config-label">Tipo:</div>
                    <div class="config-value"><?= ucfirst($configAutomatica['tipo']) ?></div>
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
                    <div class="config-value"><?= substr($configAutomatica['hora_ejecucion'], 0, 5) ?></div>
                  </div>
                  <div class="config-item">
                    <div class="config-label">Mantener backups:</div>
                    <div class="config-value"><?= $configAutomatica['mantener_backups'] ?> días</div>
                  </div>
                  <div class="config-item">
                    <div class="config-label">Última ejecución:</div>
                    <div class="config-value">
                      <?php if ($configAutomatica['ultima_ejecucion'] && $configAutomatica['ultima_ejecucion'] !== '0000-00-00 00:00:00'): ?>
                        <?= date('d/m/Y H:i', strtotime($configAutomatica['ultima_ejecucion'])) ?>
                      <?php else: ?>
                        Nunca
                      <?php endif; ?>
                    </div>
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
                  <div class="text-center text-muted py-4">
                    <i class="fas fa-cog fa-2x mb-3 d-block"></i>
                    <p>No hay configuración de backup automático</p>
                    <p class="small">Configura el backup automático usando el formulario</p>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Formulario de Configuración -->
        <div class="col-md-8">
          <div class="card">
            <div class="card-header">
              <i class="fas fa-edit me-2"></i>Configurar Backup Automático
            </div>
            <div class="card-body">
              <form id="formConfigAutomatico">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="row g-3">
                  <!-- Habilitado -->
                  <div class="col-md-12">
                    <div class="form-check form-switch">
                      <input class="form-check-input" type="checkbox" id="habilitado" name="habilitado" value="1" 
                             <?= ($configAutomatica && $configAutomatica['habilitado']) ? 'checked' : '' ?>>
                      <label class="form-check-label fw-semibold" for="habilitado">
                        Habilitar backup automático
                      </label>
                    </div>
                  </div>

                  <!-- Tipo de Backup -->
                  <div class="col-md-6">
                    <label class="form-label fw-semibold">Tipo de backup</label>
                    <select class="form-select" name="tipo" id="tipo">
                      <option value="completo" <?= ($configAutomatica && $configAutomatica['tipo'] === 'completo') ? 'selected' : '' ?>>Completo</option>
                      <option value="incremental" <?= ($configAutomatica && $configAutomatica['tipo'] === 'incremental') ? 'selected' : '' ?>>Incremental</option>
                    </select>
                  </div>

                  <!-- Frecuencia -->
                  <div class="col-md-6">
                    <label class="form-label fw-semibold">Frecuencia</label>
                    <select class="form-select" name="frecuencia" id="frecuencia">
                      <option value="diario" <?= ($configAutomatica && $configAutomatica['frecuencia'] === 'diario') ? 'selected' : '' ?>>Diario</option>
                      <option value="semanal" <?= ($configAutomatica && $configAutomatica['frecuencia'] === 'semanal') ? 'selected' : '' ?>>Semanal</option>
                      <option value="mensual" <?= ($configAutomatica && $configAutomatica['frecuencia'] === 'mensual') ? 'selected' : '' ?>>Mensual</option>
                    </select>
                  </div>

                  <!-- Hora de Ejecución -->
                  <div class="col-md-4">
                    <label class="form-label fw-semibold">Hora de ejecución</label>
                    <input type="time" class="form-control" name="hora_ejecucion" id="hora_ejecucion" 
                           value="<?= $configAutomatica ? substr($configAutomatica['hora_ejecucion'], 0, 5) : '02:00' ?>">
                  </div>

                  <!-- Día de la semana (solo para frecuencia semanal) -->
                  <div class="col-md-4" id="container_dia_semana" style="display: none;">
                    <label class="form-label fw-semibold">Día de la semana</label>
                    <select class="form-select" name="dia_semana" id="dia_semana">
                      <option value="1" <?= ($configAutomatica && $configAutomatica['dia_semana'] == 1) ? 'selected' : '' ?>>Lunes</option>
                      <option value="2" <?= ($configAutomatica && $configAutomatica['dia_semana'] == 2) ? 'selected' : '' ?>>Martes</option>
                      <option value="3" <?= ($configAutomatica && $configAutomatica['dia_semana'] == 3) ? 'selected' : '' ?>>Miércoles</option>
                      <option value="4" <?= ($configAutomatica && $configAutomatica['dia_semana'] == 4) ? 'selected' : '' ?>>Jueves</option>
                      <option value="5" <?= ($configAutomatica && $configAutomatica['dia_semana'] == 5) ? 'selected' : '' ?>>Viernes</option>
                      <option value="6" <?= ($configAutomatica && $configAutomatica['dia_semana'] == 6) ? 'selected' : '' ?>>Sábado</option>
                      <option value="7" <?= ($configAutomatica && $configAutomatica['dia_semana'] == 7) ? 'selected' : '' ?>>Domingo</option>
                    </select>
                  </div>

                  <!-- Día del mes (solo para frecuencia mensual) -->
                  <div class="col-md-4" id="container_dia_mes" style="display: none;">
                    <label class="form-label fw-semibold">Día del mes</label>
                    <select class="form-select" name="dia_mes" id="dia_mes">
                      <?php for ($i = 1; $i <= 31; $i++): ?>
                        <option value="<?= $i ?>" <?= ($configAutomatica && $configAutomatica['dia_mes'] == $i) ? 'selected' : '' ?>><?= $i ?></option>
                      <?php endfor; ?>
                    </select>
                  </div>

                  <!-- Mantener backups -->
                  <div class="col-md-4">
                    <label class="form-label fw-semibold">Mantener backups (días)</label>
                    <input type="number" class="form-control" name="mantener_backups" id="mantener_backups" 
                          min="1" max="365" value="<?= $configAutomatica ? $configAutomatica['mantener_backups'] : '30' ?>">
                  </div>
                </div>

                <div class="mt-4">
                  <button type="submit" class="btn btn-info-custom me-2">
                    <i class="fas fa-save me-2"></i>Guardar Configuración
                  </button>
                  <button type="button" id="btnEjecutarAhora" class="btn btn-success-custom">
                    <i class="fas fa-play me-2"></i>Ejecutar Ahora
                  </button>
                  <a href="<?= $base_url ?>/admin/backups" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-2"></i>Cancelar
                  </a>
                </div>
              </form>

              <div id="outputAutomatico" class="output-box mt-3"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="<?php echo $base_url; ?>/js/bootstrap.bundle.min.js"></script>
  <script>
    // CSRF Token para todas las peticiones
    const CSRF_TOKEN = '<?= $csrf_token ?>';

    document.addEventListener('DOMContentLoaded', function() {
        // Mostrar/ocultar campos según frecuencia
        document.getElementById('frecuencia').addEventListener('change', function() {
            actualizarCamposFrecuencia();
        });
        
        // Inicializar campos de frecuencia
        actualizarCamposFrecuencia();
    });

    // Función mejorada para peticiones AJAX
    async function postFormData(fd) {
      try {
        // Asegurar que siempre se envíe el CSRF token
        if (!fd.get('csrf_token')) {
          fd.append('csrf_token', CSRF_TOKEN);
        }

        const resp = await fetch('<?= $base_url ?>/admin/backups/automatico', {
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

    // Mostrar/ocultar campos según frecuencia
    function actualizarCamposFrecuencia() {
        const frecuencia = document.getElementById('frecuencia').value;
        const containerSemana = document.getElementById('container_dia_semana');
        const containerMes = document.getElementById('container_dia_mes');
        
        containerSemana.style.display = frecuencia === 'semanal' ? 'block' : 'none';
        containerMes.style.display = frecuencia === 'mensual' ? 'block' : 'none';
    }

    // Guardar configuración
    document.getElementById('formConfigAutomatico').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const out = document.getElementById('outputAutomatico');
        out.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin me-2"></i>Guardando configuración...</div>';
        
        const fd = new FormData(this);
        fd.append('action', 'config_automatico');
        
        try {
            const res = await postFormData(fd);
            if (res.ok) {
                out.innerHTML = `<div class="text-success"><i class="fas fa-check-circle me-2"></i>${res.message}</div>`;
                // Recargar la página después de 2 segundos para mostrar la configuración actualizada
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            } else {
                out.innerHTML = `<div class="text-danger"><i class="fas fa-times-circle me-2"></i>${res.error}</div>`;
            }
        } catch (error) {
            out.innerHTML = `<div class="text-danger"><i class="fas fa-times-circle me-2"></i>Error de conexión: ${error.message}</div>`;
        }
    });

    // Ejecutar ahora
    document.getElementById('btnEjecutarAhora').addEventListener('click', async function() {
        const out = document.getElementById('outputAutomatico');
        out.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin me-2"></i>Ejecutando backup automático...</div>';
        
        const fd = new FormData();
        fd.append('action', 'ejecutar_automatico');
        fd.append('csrf_token', CSRF_TOKEN);
        
        try {
            const res = await postFormData(fd);
            if (res.ok) {
                out.innerHTML = `<div class="text-success"><i class="fas fa-check-circle me-2"></i>${res.message}</div>`;
                // Recargar la página después de 2 segundos para mostrar la configuración actualizada
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            } else {
                out.innerHTML = `<div class="text-danger"><i class="fas fa-times-circle me-2"></i>${res.error}</div>`;
            }
        } catch (error) {
            out.innerHTML = `<div class="text-danger"><i class="fas fa-times-circle me-2"></i>Error de conexión: ${error.message}</div>`;
        }
    });
  </script>
</body>
</html>