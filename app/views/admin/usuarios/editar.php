<?php
// Verificar autenticación y rol
if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: " . BASE_URL . "/");
    exit();
}

// Inicializar variables
$usuario = $usuario ?? [];
$mensajeError = $mensajeError ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuario</title>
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
    
    .form-container {
      background: white;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
      padding: 2rem;
      margin-top: 2rem;
    }
    
    .form-title {
      color: var(--primary-color);
      font-weight: 600;
      margin-bottom: 1.5rem;
      text-align: center;
      position: relative;
      padding-bottom: 0.5rem;
    }
    
    .form-title:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 3px;
      background-color: var(--accent-color);
    }
    
    .form-label {
      font-weight: 500;
      color: var(--primary-color);
      margin-bottom: 0.5rem;
    }
    
    .form-control, .form-select {
      border-radius: 8px;
      border: 1px solid #dee2e6;
      padding: 0.5rem 0.75rem;
      transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--accent-color);
      box-shadow: 0 0 0 0.2rem rgba(26, 188, 156, 0.25);
    }
    
    .submit-btn {
      background: linear-gradient(to right, var(--success-color), #1e7e34);
      border: none;
      border-radius: 8px;
      padding: 0.75rem 1.5rem;
      font-weight: 500;
      transition: all 0.3s ease;
      width: 100%;
    }
    
    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
    }
    
    .alert-custom {
      border-radius: 8px;
      border: none;
      padding: 0.75rem 1rem;
    }
    
    .back-btn {
      background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
      border: none;
      border-radius: 8px;
      padding: 0.5rem 1rem;
      color: white;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      transition: all 0.3s ease;
    }

    .back-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
      color: white;
    }

    .password-section {
      background: #f8f9fa;
      border-radius: 8px;
      padding: 1.5rem;
      margin-top: 1rem;
      border-left: 4px solid var(--warning-color);
    }

    .form-check-input:checked {
      background-color: var(--accent-color);
      border-color: var(--accent-color);
    }
  </style>
</head>
<body>
   <!-- Header -->
  <header class="admin-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h4 mb-0"><i class="fas fa-user-edit me-2"></i>Editar Usuario</h1>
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

    <!-- Formulario -->
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="form-container">
          <h2 class="form-title">Editar Usuario: <?= htmlspecialchars($usuario['user'] ?? '') ?></h2>
          
          <?php if ($mensajeError): ?>
            <div class="alert alert-danger alert-custom text-center">
              <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($mensajeError) ?>
            </div>
          <?php endif; ?>

          <form method="post" action="<?php echo $base_url; ?>/admin/usuarios/actualizar">
            <input type="hidden" name="id" value="<?= htmlspecialchars($usuario['id'] ?? '') ?>">
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre" value="<?= htmlspecialchars($usuario['nombre'] ?? '') ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Apellidos</label>
                <input type="text" class="form-control" name="apellidos" value="<?= htmlspecialchars($usuario['apellidos'] ?? '') ?>" required>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Usuario</label>
                <input type="text" class="form-control" name="user" value="<?= htmlspecialchars($usuario['user'] ?? '') ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Teléfono</label>
                <input type="text" class="form-control" name="telefono" value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>">
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Rol</label>
              <select name="rol" class="form-select" required>
                <option value="">Seleccione un rol</option>
                <option value="administrador" <?= ($usuario['rol'] ?? '') === 'administrador' ? 'selected' : '' ?>>Administrador</option>
                <option value="secretaria" <?= ($usuario['rol'] ?? '') === 'secretaria' ? 'selected' : '' ?>>Secretaria</option>
              </select>
            </div>

            <!-- Sección de contraseña -->
            <div class="password-section">
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="cambiar_password" value="1" id="cambiarPassword">
                <label class="form-check-label" for="cambiarPassword">
                  <strong>Cambiar contraseña</strong>
                </label>
              </div>
              
              <div id="passwordFields" style="display: none;">
                <div class="mb-3">
                  <label class="form-label">Nueva Contraseña</label>
                  <input type="password" class="form-control" name="nueva_password" id="nuevaPassword">
                  <div class="form-text">Dejar en blanco si no deseas cambiar la contraseña.</div>
                </div>
              </div>
            </div>
            
            <div class="d-grid mt-4">
              <button type="submit" class="btn submit-btn text-white">
                <i class="fas fa-save me-2"></i>Actualizar Datos
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="<?php echo $base_url; ?>/js/bootstrap.bundle.min.js"></script>
  <script>
    // Mostrar/ocultar campos de contraseña
    document.getElementById('cambiarPassword').addEventListener('change', function() {
      const passwordFields = document.getElementById('passwordFields');
      if (this.checked) {
        passwordFields.style.display = 'block';
      } else {
        passwordFields.style.display = 'none';
        document.getElementById('nuevaPassword').value = '';
      }
    });

    // Validación del formulario
    document.querySelector('form').addEventListener('submit', function(e) {
      const cambiarPassword = document.getElementById('cambiarPassword').checked;
      const nuevaPassword = document.getElementById('nuevaPassword').value;
      
      if (cambiarPassword && nuevaPassword.trim() === '') {
        e.preventDefault();
        alert('Por favor, ingresa una nueva contraseña o desmarca la opción de cambiar contraseña.');
        return false;
      }
    });
  </script>
</body>
</html>