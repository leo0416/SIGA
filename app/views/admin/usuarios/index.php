<?php
// Verificar autenticación y rol
if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'administrador') {
    header("Location: " . BASE_URL . "/");
    exit();
}

// Inicializar variables si no existen
$mensajeExito = $mensajeExito ?? '';
$mensajeError = $mensajeError ?? '';
$q = $q ?? '';
$usuarios = $usuarios ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Usuarios</title>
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
    
    .search-box {
      border-radius: 8px;
      border: 1px solid #dee2e6;
      padding: 0.75rem 1rem;
      transition: all 0.3s ease;
    }
    
    .search-box:focus {
      border-color: var(--accent-color);
      box-shadow: 0 0 0 0.2rem rgba(26, 188, 156, 0.25);
    }
    
    .stats-card {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      border-radius: 8px;
      padding: 1rem;
      text-align: center;
    }
    
    .table-container {
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    .table thead {
      background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
      color: white;
    }
    
    .table th {
      border: none;
      padding: 1rem 0.75rem;
      font-weight: 500;
    }
    
    .table td {
      padding: 0.75rem;
      vertical-align: middle;
      border-color: #f1f3f4;
    }
    
    .badge-act {
      background: var(--success-color);
      color: white;
      padding: 0.35rem 0.65rem;
      border-radius: 20px;
      font-weight: 500;
      font-size: 0.8rem;
    }
    
    .badge-inact {
      background: #6c757d;
      color: white;
      padding: 0.35rem 0.65rem;
      border-radius: 20px;
      font-weight: 500;
      font-size: 0.8rem;
    }
    
    .btn-action {
      padding: 0.4rem 0.8rem;
      font-size: 0.85rem;
      border-radius: 6px;
      margin: 0.1rem;
    }
    
    .alert-custom {
      border-radius: 8px;
      border: none;
      padding: 0.75rem 1rem;
    }
    
    @media (max-width: 768px) {
      .btn-action {
        display: block;
        width: 100%;
        margin-bottom: 0.3rem;
      }
      
      .action-buttons {
        display: flex;
        flex-direction: column;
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
                <h1 class="h4 mb-0"><i class="fas fa-users-cog me-2"></i>Gestión de Usuarios</h1>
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
      <h2 class="section-title">Gestión de Usuarios del Sistema</h2>
      
      <?php if ($mensajeExito): ?>
        <div class="alert alert-success alert-custom text-center">
          <i class="fas fa-check-circle me-2"></i><?= $mensajeExito ?>
        </div>
      <?php endif; ?>
      <?php if ($mensajeError): ?>
        <div class="alert alert-danger alert-custom text-center">
          <i class="fas fa-exclamation-circle me-2"></i><?= $mensajeError ?>
        </div>
      <?php endif; ?>

      <!-- Barra de búsqueda y estadísticas -->
      <div class="row mb-4">
        <div class="col-md-8">
          <div class="input-group">
            <input
              id="buscador"
              name="q"
              type="search"
              class="form-control search-box"
              placeholder="Buscar por usuario, nombre, apellidos o rol..."
              value="<?= htmlspecialchars($q) ?>"
              aria-label="Buscar usuarios">
            <span class="input-group-text bg-primary text-white">
              <i class="fas fa-search"></i>
            </span>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stats-card">
            <h5 class="mb-1"><i class="fas fa-users me-1"></i>Total de Usuarios</h5>
            <h3 class="mb-0"><?= count($usuarios) ?></h3>
          </div>
        </div>
      </div>

      <!-- Tabla de usuarios -->
      <div class="table-container">
        <div class="table-responsive">
          <table id="tablaUsuarios" class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Usuario</th>
                <th>Nombre completo</th>
                <th>Rol</th>
                <th class="text-center">Estado</th>
                <th class="text-center">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($usuarios)): ?>
                <?php foreach ($usuarios as $u): ?>
                  <tr>
                    <td class="td-user fw-bold"><?= htmlspecialchars($u['user']) ?></td>
                    <td class="td-fullname"><?= htmlspecialchars($u['nombre'] . ' ' . $u['apellidos']) ?></td>
                    <td class="td-rol">
                      <span class="badge bg-secondary"><?= htmlspecialchars($u['rol']) ?></span>
                    </td>
                    <td class="text-center">
                      <?php if ((int)($u['activo'] ?? 1) === 1): ?>
                        <span class="badge-act"><i class="fas fa-check me-1"></i>ACTIVO</span>
                      <?php else: ?>
                        <span class="badge-inact"><i class="fas fa-times me-1"></i>INACTIVO</span>
                      <?php endif; ?>
                    </td>
                    <td class="text-center action-buttons">
                     <!-- Botón Editar -->
                      <a href="<?= $base_url ?>/admin/usuarios/editar?id=<?= (int)$u['id'] ?>" 
                        class="btn btn-primary btn-action">
                        <i class="fas fa-edit me-1"></i>Editar
                      </a>

                      <!-- Botón Activar/Desactivar -->
                      <a href="<?= $base_url ?>/admin/usuarios?toggle=<?= (int)$u['id'] ?>"
                         class="btn btn-<?= ((int)($u['activo'] ?? 1) === 1) ? 'warning' : 'success' ?> btn-action btn-confirm-toggle"
                         data-user="<?= htmlspecialchars($u['user'], ENT_QUOTES) ?>"
                         data-activo="<?= (int)($u['activo'] ?? 1) ?>">
                        <?php if ((int)($u['activo'] ?? 1) === 1): ?>
                          <i class="fas fa-user-slash me-1"></i>Deshabilitar
                        <?php else: ?>
                          <i class="fas fa-user-check me-1"></i>Habilitar
                        <?php endif; ?>
                      </a>

                      <!-- Botón Eliminar -->
                      <a href="<?= $base_url ?>/admin/usuarios?eliminar=<?= (int)$u['id'] ?>"
                         class="btn btn-danger btn-action btn-confirm-delete"
                         data-username="<?= htmlspecialchars($u['user'], ENT_QUOTES) ?>">
                         <i class="fas fa-trash me-1"></i>Eliminar
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="text-center text-muted py-4">
                    <i class="fas fa-users fa-2x mb-3 d-block"></i>
                    <?= $q ? 'No se encontraron usuarios que coincidan con la búsqueda.' : 'No hay usuarios registrados en el sistema.' ?>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal confirmación de eliminación -->
  <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Confirmar eliminación</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <p id="confirmDeleteText"></p>
          <p class="small text-muted mb-0">Esta acción removerá el usuario seleccionado. Si existen datos relacionados, la eliminación puede fallar. Esta operación es irreversible desde la interfaz.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
          <a href="#" id="confirmDeleteHref" class="btn btn-danger">
            <i class="fas fa-trash me-1"></i>Eliminar usuario
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal confirmación de toggle activo/inactivo -->
  <div class="modal fade" id="confirmToggleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-user-cog text-primary me-2"></i>Confirmar cambio de estado</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <p id="confirmToggleText"></p>
          <p class="small text-muted mb-0">Esto cambiará el estado de acceso del usuario. Puedes revertirlo luego.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
          <a href="#" id="confirmToggleHref" class="btn btn-primary">Confirmar</a>
        </div>
      </div>
    </div>
  </div>

  <script src="<?php echo $base_url; ?>/js/bootstrap.bundle.min.js"></script>
  <script>
    // Función para normalizar texto (eliminar tildes)
    function normalizarTexto(texto) {
      return texto.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
    }

    // Modal eliminar
    (function () {
      const modalEl = document.getElementById('confirmDeleteModal');
      const confirmText = document.getElementById('confirmDeleteText');
      const confirmHref = document.getElementById('confirmDeleteHref');
      const modal = modalEl ? new bootstrap.Modal(modalEl) : null;

      document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-confirm-delete');
        if (!btn) return;
        e.preventDefault();
        const href = btn.getAttribute('href');
        const user = btn.getAttribute('data-username') || '[usuario]';
        confirmText.textContent = 'Vas a eliminar el usuario "' + user + '". Esta acción es irreversible. ¿Deseas continuar?';
        confirmHref.setAttribute('href', href);
        if (modal) modal.show();
      });
    })();

    // Modal toggle activo/inactivo
    (function () {
      const modalEl = document.getElementById('confirmToggleModal');
      const confirmText = document.getElementById('confirmToggleText');
      const confirmHref = document.getElementById('confirmToggleHref');
      const modal = modalEl ? new bootstrap.Modal(modalEl) : null;

      document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-confirm-toggle');
        if (!btn) return;
        e.preventDefault();
        const href = btn.getAttribute('href');
        const user = btn.getAttribute('data-user') || '[usuario]';
        const activo = parseInt(btn.getAttribute('data-activo') || '1', 10);
        if (activo === 1) {
          confirmText.textContent = 'Vas a DESHABILITAR el usuario "' + user + '". ¿Deseas continuar?';
          confirmHref.className = 'btn btn-warning';
        } else {
          confirmText.textContent = 'Vas a HABILITAR el usuario "' + user + '". ¿Deseas continuar?';
          confirmHref.className = 'btn btn-success';
        }
        confirmHref.setAttribute('href', href);
        if (modal) modal.show();
      });
    })();

    // Filtro cliente en vivo (mejorado para manejar tildes)
    (function () {
      const buscador = document.getElementById('buscador');
      const tabla = document.getElementById('tablaUsuarios');
      if (!buscador || !tabla) return;

      buscador.addEventListener('input', function () {
        const term = normalizarTexto(this.value.trim());
        const rows = tabla.tBodies[0].rows;
        
        let usuariosVisibles = 0;
        
        for (let i = 0; i < rows.length; i++) {
          const r = rows[i];
          const userCell = r.querySelector('.td-user');
          const nombreCell = r.querySelector('.td-fullname');
          const rolCell = r.querySelector('.td-rol');
          
          const user = userCell ? normalizarTexto(userCell.textContent) : '';
          const nombre = nombreCell ? normalizarTexto(nombreCell.textContent) : '';
          const rol = rolCell ? normalizarTexto(rolCell.textContent) : '';
          
          if (term === '') {
            r.style.display = '';
            usuariosVisibles++;
          } else {
            const mostrar = (user.includes(term) || nombre.includes(term) || rol.includes(term));
            r.style.display = mostrar ? '' : 'none';
            if (mostrar) usuariosVisibles++;
          }
        }
        
        // Actualizar contador en tiempo real
        const statsCard = document.querySelector('.stats-card h3');
        if (statsCard) {
          statsCard.textContent = usuariosVisibles;
        }
      });
    })();

    // Búsqueda por URL parameter
    (function() {
      const urlParams = new URLSearchParams(window.location.search);
      const searchTerm = urlParams.get('q');
      if (searchTerm && document.getElementById('buscador')) {
        document.getElementById('buscador').value = searchTerm;
      }
    })();
  </script>
</body>
</html>