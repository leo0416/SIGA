<?php
// Verificar autenticación y rol
if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: " . BASE_URL . "/");
    exit();
}

// Inicializar variables
$datosOriginales = $datosOriginales ?? [];
$datosNuevos = $datosNuevos ?? [];
$cambiarPassword = $cambiarPassword ?? false;
$id = $id ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Confirmar Cambios</title>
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
      --success-color: #28a745;
      --warning-color: #f39c12;
    }
    
    body {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .confirmation-container {
      background: white;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
      padding: 2rem;
      margin-top: 2rem;
      max-width: 800px;
      margin-left: auto;
      margin-right: auto;
    }
    
    .confirmation-title {
      color: var(--primary-color);
      font-weight: 600;
      margin-bottom: 1.5rem;
      text-align: center;
      position: relative;
      padding-bottom: 0.5rem;
    }
    
    .confirmation-title:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 3px;
      background-color: var(--accent-color);
    }
    
    .changes-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 2rem;
    }
    
    .changes-table th,
    .changes-table td {
      padding: 0.75rem;
      text-align: left;
      border-bottom: 1px solid #dee2e6;
    }
    
    .changes-table th {
      background-color: #f8f9fa;
      font-weight: 600;
      color: var(--primary-color);
    }
    
    .original-value {
      color: #6c757d;
      text-decoration: line-through;
    }
    
    .new-value {
      color: var(--success-color);
      font-weight: 600;
    }
    
    .no-change {
      color: #6c757d;
      font-style: italic;
    }
    
    .btn-confirm {
      background: linear-gradient(to right, var(--success-color), #1e7e34);
      border: none;
      border-radius: 8px;
      padding: 0.75rem 2rem;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    
    .btn-cancel {
      background: linear-gradient(to right, #6c757d, #495057);
      border: none;
      border-radius: 8px;
      padding: 0.75rem 2rem;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    
    .btn-confirm:hover,
    .btn-cancel:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    
    .change-badge {
      background: var(--warning-color);
      color: white;
      padding: 0.25rem 0.5rem;
      border-radius: 4px;
      font-size: 0.75rem;
      margin-left: 0.5rem;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="admin-header" style="background: linear-gradient(to right, var(--primary-color), var(--secondary-color)); color: white; padding: 1rem 0;">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h1 class="h4 mb-0"><i class="fas fa-clipboard-check me-2"></i>Confirmar Cambios</h1>
        </div>
        <div class="d-flex align-items-center">
          <div class="user-info" style="background-color: rgba(255, 255, 255, 0.15); padding: 0.4rem 1rem; border-radius: 30px; display: inline-block; backdrop-filter: blur(5px); font-size: 0.9rem;">
            <i class="fas fa-user-circle me-1"></i>
            <span><?= htmlspecialchars($_SESSION['user']) ?> (<?= htmlspecialchars($_SESSION['rol']) ?>)</span>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <div class="container my-4">
    <div class="confirmation-container">
      <h2 class="confirmation-title">Confirmar Cambios del Usuario</h2>
      <div class="alert alert-warning text-center">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Por favor cierre sesión una vez que alla aceptado los cambios</strong>
      </div>
      <p class="text-center mb-4">Revisa los cambios que se aplicarán al usuario <strong><?= htmlspecialchars($datosOriginales['user'] ?? '') ?></strong>:</p>
      
      <table class="changes-table">
        <thead>
          <tr>
            <th>Campo</th>
            <th>Valor Original</th>
            <th>Nuevo Valor</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($datosNuevos as $campo => $nuevoValor): ?>
            <?php if ($campo !== 'pass'): ?>
              <?php
              $original = $datosOriginales[$campo] ?? '';
              $haCambiado = $original !== $nuevoValor;
              ?>
              <tr>
                <td><strong><?= ucfirst($campo) ?></strong></td>
                <td>
                  <?php if ($haCambiado): ?>
                    <span class="original-value"><?= htmlspecialchars($original) ?></span>
                  <?php else: ?>
                    <span class="no-change">Sin cambios</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($haCambiado): ?>
                    <span class="new-value"><?= htmlspecialchars($nuevoValor) ?></span>
                  <?php else: ?>
                    <span class="no-change">Sin cambios</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($haCambiado): ?>
                    <span class="change-badge">MODIFICADO</span>
                  <?php else: ?>
                    <span class="no-change">-</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endif; ?>
          <?php endforeach; ?>
          
          <!-- Fila especial para contraseña -->
          <tr>
            <td><strong>Contraseña</strong></td>
            <td><span class="original-value">••••••••</span></td>
            <td>
              <?php if ($cambiarPassword && isset($datosNuevos['pass'])): ?>
                <span class="new-value">Nueva contraseña establecida</span>
              <?php else: ?>
                <span class="no-change">Sin cambios</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($cambiarPassword && isset($datosNuevos['pass'])): ?>
                <span class="change-badge">MODIFICADA</span>
              <?php else: ?>
                <span class="no-change">-</span>
              <?php endif; ?>
            </td>
          </tr>
        </tbody>
      </table>

      <div class="alert alert-warning text-center">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>¿Estás seguro de que deseas aplicar estos cambios?</strong><br>
        Esta acción actualizará permanentemente la información del usuario.
      </div>

      <form method="post" action="<?php echo $base_url; ?>/admin/usuarios/confirmar-edicion">
        <input type="hidden" name="confirmar" value="1">
        <div class="d-flex justify-content-center gap-3">
          <button type="submit" name="confirmar_btn" class="btn btn-confirm text-white">
            <i class="fas fa-check me-2"></i>Sí, Aplicar Cambios
          </button>
          <button type="submit" name="cancelar" class="btn btn-cancel text-white">
            <i class="fas fa-times me-2"></i>Cancelar
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="<?php echo $base_url; ?>/js/bootstrap.bundle.min.js"></script>
</body>
</html>