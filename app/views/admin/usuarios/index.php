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
      padding: 2rem;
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
    
    .search-box {
      border-radius: 8px;
      border: 1px solid #dee2e6;
      padding: 0.75rem 1rem;
      transition: all 0.3s ease;
      width: 100%;
      font-size: clamp(0.9rem, 2vw, 1rem);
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
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    
    .stats-card h5 {
      font-size: clamp(0.9rem, 2vw, 1rem);
      margin-bottom: 0.5rem;
    }
    
    .stats-card h3 {
      font-size: clamp(1.5rem, 4vw, 2rem);
      margin: 0;
    }
    
    .table-container {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      background: white;
      margin-bottom: 2rem;
    }
    
    .table-responsive {
      border-radius: 12px;
    }
    
    .table thead {
      background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
      color: white;
    }
    
    .table th {
      border: none;
      padding: 1rem 0.75rem;
      font-weight: 600;
      font-size: 0.95rem;
      white-space: nowrap;
    }
    
    .table td {
      padding: 1rem 0.75rem;
      vertical-align: middle;
      border-color: #f1f3f4;
      font-size: 0.9rem;
    }
    
    .badge-act {
      background: var(--success-color);
      color: white;
      padding: 0.35rem 0.65rem;
      border-radius: 20px;
      font-weight: 600;
      font-size: 0.8rem;
    }
    
    .badge-inact {
      background: #6c757d;
      color: white;
      padding: 0.35rem 0.65rem;
      border-radius: 20px;
      font-weight: 600;
      font-size: 0.8rem;
    }
    
    .badge-rol {
      background: linear-gradient(135deg, var(--accent-color), #16a085);
      color: white;
      padding: 0.5rem 0.8rem;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.8rem;
      display: inline-block;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .btn-action {
      padding: 0.4rem 0.8rem;
      font-size: 0.85rem;
      border-radius: 6px;
      margin: 0.1rem;
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      transition: all 0.3s ease;
    }
    
    .btn-action:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .alert-custom {
      border-radius: 8px;
      border: none;
      padding: 0.75rem 1rem;
    }
    
    /* Cards para móviles */
    .usuario-card {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      border-left: 5px solid var(--accent-color);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .usuario-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
    }
    
    .usuario-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 1.2rem;
      flex-wrap: wrap;
      gap: 0.8rem;
    }
    
    .usuario-name {
      font-weight: bold;
      color: var(--primary-color);
      font-size: 1.1rem;
    }
    
    .usuario-username {
      font-size: 0.9rem;
      color: #6c757d;
      margin-top: 0.2rem;
    }
    
    .usuario-details {
      display: grid;
      grid-template-columns: 1fr;
      gap: 0.8rem;
      margin-bottom: 1rem;
    }
    
    .usuario-detail {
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
      font-weight: 500;
    }
    
    .usuario-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
      margin-top: 1rem;
      justify-content: flex-start;
    }
    
    /* Media Queries */
    @media (max-width: 768px) {
      .table-container {
        display: none;
      }
      
      .usuarios-cards-container {
        display: block;
      }
      
      .btn-action {
        flex: 1 1 auto;
        min-width: 120px;
        justify-content: center;
      }
      
      .usuario-actions {
        flex-direction: column;
      }
      
      .usuario-actions .btn-action {
        width: 100%;
      }
    }
    
    @media (min-width: 769px) {
      .usuarios-cards-container {
        display: none;
      }
    }
    
    @media (max-width: 576px) {
      .dashboard-container {
        padding: 1.5rem;
      }
      
      .usuario-card {
        padding: 1.2rem;
      }
      
      .usuario-header {
        flex-direction: column;
        align-items: flex-start;
      }
      
      .usuario-detail {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.3rem;
      }
      
      .detail-value {
        text-align: left;
        width: 100%;
      }
    }
    
    /* Mejoras para impresión */
    @media print {
      .btn-action,
      .admin-menu-wrap {
        display: none !important;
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
  <?php
  $menuPath = dirname(__DIR__, 2) . '/layouts/menu_admin.php';
  if (file_exists($menuPath)) {
      include $menuPath;
  }
  ?>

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
      <div class="row mb-4 align-items-stretch">
        <div class="col-md-8 mb-3 mb-md-0">
          <div class="input-group h-100">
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
          <div class="stats-card h-100">
            <h5 class="mb-1"><i class="fas fa-users me-1"></i>Total de Usuarios</h5>
            <h3 class="mb-0" id="totalUsuarios"><?= count($usuarios) ?></h3>
          </div>
        </div>
      </div>

      <!-- Tabla de usuarios para desktop -->
      <div class="table-container d-none d-md-block">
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
                      <span class="badge-rol"><?= htmlspecialchars($u['rol']) ?></span>
                    </td>
                    <td class="text-center">
                      <?php if ((int)($u['activo'] ?? 1) === 1): ?>
                        <span class="badge-act"><i class="fas fa-check me-1"></i>ACTIVO</span>
                      <?php else: ?>
                        <span class="badge-inact"><i class="fas fa-times me-1"></i>INACTIVO</span>
                      <?php endif; ?>
                    </td>
                    <td class="text-center">
                      <div class="d-flex flex-wrap gap-1 justify-content-center">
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
                      </div>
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

      <!-- Cards de usuarios para móviles -->
      <div class="usuarios-cards-container d-md-none">
        <?php if (!empty($usuarios)): ?>
          <?php foreach ($usuarios as $u): ?>
            <div class="usuario-card">
              <div class="usuario-header">
                <div>
                  <div class="usuario-name"><?= htmlspecialchars($u['nombre'] . ' ' . $u['apellidos']) ?></div>
                  <div class="usuario-username">@<?= htmlspecialchars($u['user']) ?></div>
                </div>
                <span class="badge-rol"><?= htmlspecialchars($u['rol']) ?></span>
              </div>
              <div class="usuario-details">
                <div class="usuario-detail">
                  <span class="detail-label">Usuario:</span>
                  <span class="detail-value"><?= htmlspecialchars($u['user']) ?></span>
                </div>
                <div class="usuario-detail">
                  <span class="detail-label">Estado:</span>
                  <span class="detail-value">
                    <?php if ((int)($u['activo'] ?? 1) === 1): ?>
                      <span class="badge-act"><i class="fas fa-check me-1"></i>ACTIVO</span>
                    <?php else: ?>
                      <span class="badge-inact"><i class="fas fa-times me-1"></i>INACTIVO</span>
                    <?php endif; ?>
                  </span>
                </div>
              </div>
              <div class="usuario-actions">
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
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="text-center text-muted py-5">
            <i class="fas fa-users fa-3x mb-3"></i>
            <h5><?= $q ? 'No se encontraron usuarios que coincidan con la búsqueda.' : 'No hay usuarios registrados en el sistema.' ?></h5>
          </div>
        <?php endif; ?>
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

  <script src="<?= $base_url ?>/js/bootstrap.bundle.min.js"></script>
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
      const cardsContainer = document.querySelector('.usuarios-cards-container');
      const totalSpan = document.getElementById('totalUsuarios');
      
      if (!buscador) return;

      function filtrar() {
        const term = normalizarTexto(buscador.value.trim());
        
        // Filtrar filas de la tabla
        if (tabla) {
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
          if (totalSpan) totalSpan.textContent = usuariosVisibles;
        }

        // Filtrar cards
        if (cardsContainer) {
          const cards = cardsContainer.querySelectorAll('.usuario-card');
          let cardsVisibles = 0;
          cards.forEach(card => {
            const username = card.querySelector('.usuario-username')?.textContent || '';
            const name = card.querySelector('.usuario-name')?.textContent || '';
            const rol = card.querySelector('.badge-rol')?.textContent || '';
            
            const user = normalizarTexto(username.replace('@', ''));
            const nombre = normalizarTexto(name);
            const rolNorm = normalizarTexto(rol);
            
            if (term === '') {
              card.style.display = '';
              cardsVisibles++;
            } else {
              const mostrar = (user.includes(term) || nombre.includes(term) || rolNorm.includes(term));
              card.style.display = mostrar ? '' : 'none';
              if (mostrar) cardsVisibles++;
            }
          });
          // Si no hay tabla, actualizamos el total con las cards
          if (!tabla && totalSpan) totalSpan.textContent = cardsVisibles;
        }
      }

      buscador.addEventListener('input', filtrar);

      // Búsqueda por URL parameter
      const urlParams = new URLSearchParams(window.location.search);
      const searchTerm = urlParams.get('q');
      if (searchTerm) {
        buscador.value = searchTerm;
        filtrar();
      }
    })();
  </script>
</body>
</html>