<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Adicionar notas</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/png" href="<?= $base_url ?>/img/favicon/favicon-96x96.png" sizes="96x96" />
  <link rel="icon" type="image/svg+xml" href="<?= $base_url ?>/img/favicon/favicon.svg" />
  <link rel="shortcut icon" href="<?= $base_url ?>/img/favicon/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="<?= $base_url ?>/img/favicon/apple-touch-icon.png" />
  <link rel="manifest" href="<?= $base_url ?>/img/favicon/site.webmanifest" />
  <!-- Bootstrap CSS -->
  <link href="<?= $base_url ?>/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="<?= $base_url ?>/css/font-awesome/css/all.min.css">
  <style>
    /* (Mantén todos los estilos que ya tenías) */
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
      max-width: 1200px;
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
      margin-bottom: 2rem;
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
      font-size: clamp(1.5rem, 4vw, 2rem);
      line-height: 1.3;
    }
    
    .card-body-custom {
      padding: 1.5rem;
    }
    
    .student-info {
      text-align: center;
      margin-bottom: 2rem;
      padding-bottom: 1.5rem;
      border-bottom: 2px solid #f1f3f4;
    }
    
    .student-name {
      color: var(--primary-color);
      font-weight: 700;
      font-size: clamp(1.3rem, 3vw, 1.8rem);
      margin-bottom: 0.5rem;
    }
    
    .student-details {
      color: #6c757d;
      font-size: clamp(0.9rem, 2vw, 1.1rem);
    }
    
    .resumen-dinamico {
      background: linear-gradient(135deg, #f8f9fa, #e9ecef);
      border-radius: 15px;
      padding: 1.5rem;
      margin-bottom: 2rem;
      border: 1px solid rgba(0, 0, 0, 0.05);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      width: 100%;
    }
    
    .resumen-item {
      text-align: center;
      padding: 0.5rem;
    }
    
    .resumen-number {
      font-size: clamp(1.3rem, 3vw, 1.8rem);
      font-weight: 700;
      display: block;
      margin-bottom: 0.3rem;
    }
    
    .resumen-label {
      font-size: clamp(0.8rem, 2vw, 0.9rem);
      color: #6c757d;
      font-weight: 600;
    }
    
    .badge-estado {
      font-weight: 600;
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-size: clamp(0.8rem, 2vw, 0.9rem);
      display: inline-block;
    }
    
    .table-custom {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      margin-bottom: 2rem;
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
    }
    
    .nota-input {
      max-width: 120px;
      margin: 0 auto;
      text-align: center;
      font-weight: 600;
      border: 2px solid #e9ecef;
      border-radius: 10px;
      padding: 0.5rem;
      transition: all 0.3s ease;
      width: 100%;
      font-size: clamp(0.9rem, 2vw, 1rem);
    }
    
    .nota-input:focus {
      border-color: var(--secondary-color);
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }
    
    .nota-input.is-valid {
      border-color: var(--success-color);
      background-color: rgba(40, 167, 69, 0.05);
    }
    
    .nota-input.is-invalid {
      border-color: var(--danger-color);
      background-color: rgba(220, 53, 69, 0.05);
    }
    
    .asignatura-completada {
      background-color: rgba(40, 167, 69, 0.08) !important;
    }
    
    .asignatura-pendiente {
      background-color: rgba(255, 193, 7, 0.08) !important;
    }
    
    .asignatura-reprobada {
      background-color: rgba(220, 53, 69, 0.08) !important;
    }
    
    .btn-primary-custom {
      background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
      border: none;
      border-radius: 10px;
      padding: 0.75rem 2rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-size: clamp(0.9rem, 2vw, 1.1rem);
      width: 100%;
      max-width: 200px;
      text-decoration: none;
    }
    
    .btn-primary-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
      color: white;
    }
    
    .btn-promocion {
      background: linear-gradient(135deg, var(--success-color), #20c997);
      border: none;
      border-radius: 15px;
      padding: 1rem 2rem;
      font-weight: 700;
      color: white;
      transition: all 0.3s ease;
      font-size: clamp(1rem, 2.5vw, 1.2rem);
      box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
      width: 100%;
      max-width: 300px;
    }
    
    .btn-promocion:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 30px rgba(40, 167, 69, 0.4);
      color: white;
    }
    
    .btn-secondary-custom {
      background: linear-gradient(135deg, #6c757d, #5a6268);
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
      width: 100%;
      max-width: 200px;
      text-decoration: none;
      font-size: clamp(0.9rem, 2vw, 1rem);
    }
    
    .btn-secondary-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
      color: white;
    }
    
    .alert-custom {
      border-radius: 12px;
      border: none;
      padding: 1.25rem;
      text-align: center;
      margin-bottom: 1.5rem;
      width: 100%;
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
    
    .alert-info-custom {
      background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
      color: white;
    }

    /* ESTILOS ESPECÍFICOS PARA MODAL - SIMPLIFICADOS */
    .modal-content {
      border-radius: 15px;
      border: none;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }
    
    .modal-header {
      background: linear-gradient(135deg, var(--success-color), #20c997);
      color: white;
      border-bottom: none;
      border-radius: 15px 15px 0 0;
      padding: 1.5rem;
    }
    
    .modal-title {
      font-weight: 600;
      font-size: clamp(1.1rem, 2.5vw, 1.3rem);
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
    
    .resumen-actualizado {
      animation: pulse 0.5s ease-in-out;
    }
    
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.02); }
      100% { transform: scale(1); }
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
    
    /* Cards para asignaturas en móviles */
    .asignatura-card {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      margin-bottom: 1rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      border-left: 4px solid var(--accent-color);
    }
    
    .asignatura-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 1rem;
      flex-wrap: wrap;
      gap: 0.5rem;
    }
    
    .asignatura-name {
      font-weight: bold;
      color: var(--primary-color);
      font-size: 1rem;
    }
    
    .asignatura-details {
      display: grid;
      grid-template-columns: 1fr;
      gap: 0.8rem;
    }
    
    .asignatura-detail {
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
    }
    
    /* Media Queries específicas */
    @media (max-width: 1200px) {
      .card-body-custom {
        padding: 1.2rem;
      }
      
      .resumen-dinamico {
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
      
      .resumen-dinamico {
        padding: 1rem;
        margin-bottom: 1.5rem;
      }
      
      .table-custom th,
      .table-custom td {
        padding: 0.8rem 0.6rem;
      }
      
      .nota-input {
        max-width: 100px;
      }
    }
    
    @media (max-width: 768px) {
      .card-header-custom {
        padding: 1rem;
      }
      
      .card-header-custom h2 {
        font-size: 1.4rem;
      }
      
      .student-name {
        font-size: 1.3rem;
      }
      
      .resumen-number {
        font-size: 1.4rem;
      }
      
      .actions-container {
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
      }
      
      .btn-primary-custom,
      .btn-secondary-custom,
      .btn-promocion {
        max-width: 100%;
      }
      
      .table-container {
        display: none; /* Ocultamos tabla en móviles */
      }
      
      .asignaturas-cards-container {
        display: block; /* Mostramos cards en móviles */
      }
      
      .resumen-dinamico .row {
        flex-direction: column;
        gap: 1rem;
      }
      
      .resumen-item {
        padding: 0.8rem 0.5rem;
      }
    }
    
    @media (min-width: 769px) {
      .asignaturas-cards-container {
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
      
      .resumen-dinamico {
        padding: 0.8rem;
        border-radius: 12px;
      }
      
      .asignatura-card {
        padding: 1rem;
        margin-bottom: 0.8rem;
      }
      
      .asignatura-detail {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.3rem;
      }
      
      .detail-value {
        text-align: left;
        width: 100%;
      }
      
      .nota-input {
        max-width: 80px;
        padding: 0.4rem;
      }
      
      .modal-body {
        padding: 1.5rem;
      }
      
      .modal-header,
      .modal-footer {
        padding: 1rem;
      }
    }
    
    @media (max-width: 400px) {
      .student-name {
        font-size: 1.1rem;
      }
      
      .badge-estado {
        font-size: 0.75rem;
        padding: 0.4rem 0.8rem;
      }
      
      .resumen-number {
        font-size: 1.2rem;
      }
      
      .asignatura-header {
        flex-direction: column;
        align-items: flex-start;
      }
    }
    
    /* Mejoras para accesibilidad */
    @media (prefers-reduced-motion: reduce) {
      .btn-primary-custom:hover,
      .btn-secondary-custom:hover,
      .btn-promocion:hover,
      .table-custom tbody tr:hover {
        transform: none;
      }
      
      .resumen-actualizado {
        animation: none;
      }
    }
    
    /* Mejoras para impresión */
    @media print {
      .btn-promocion,
      .actions-container {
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
  <?php require dirname(__DIR__, 2) . '/layouts/menu_secretaria.php'; ?>

  <div class="main-container">
    <!-- Mensajes de error -->
    <?php if (!empty($errores)): ?>
      <div class="alert alert-danger-custom alert-custom">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <?php foreach ($errores as $e): ?>
          <div><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (empty($errores)): ?>
      <!-- Tarjeta Principal -->
      <div class="card-main">
        <div class="card-header-custom">
          <h2>Gestión de Notas Académicas</h2>
          <div class="subtitle">Registro y administración de calificaciones</div>
        </div>
        
        <div class="card-body-custom">
          <!-- Información del Estudiante -->
          <div class="student-info">
            <h1 class="student-name"><?= htmlspecialchars($est['nombre'] ?? '') ?> <?= htmlspecialchars($est['apellidos'] ?? '') ?></h1>
            <div class="student-details">
              <i class="fas fa-graduation-cap me-1"></i><?= htmlspecialchars($especialidad) ?> 
              | <i class="fas fa-calendar-alt me-1"></i><?= ($grado_actual === 0 && $grado_consulta === 0) ? 'Graduado' : ((int)$grado_consulta) . 'º año' ?>
            </div>
          </div>

          <!-- Resumen de Estado -->
          <div class="resumen-dinamico" id="resumenEstado">
            <div class="row text-center" id="resumenContenido">
              <div class="col-md-3 resumen-item">
                <span class="resumen-number text-primary" id="totalAsignaturas"><?= $total_asignaturas ?></span>
                <span class="resumen-label">Total Asignaturas</span>
              </div>
              <div class="col-md-3 resumen-item">
                <span class="resumen-number text-info" id="asignaturasCompletadas"><?= $asignaturas_completadas ?></span>
                <span class="resumen-label">Completadas</span>
              </div>
              <div class="col-md-3 resumen-item">
                <span class="resumen-number text-success" id="asignaturasAprobadas"><?= $asignaturas_aprobadas ?></span>
                <span class="resumen-label">Aprobadas (≥60)</span>
              </div>
              <div class="col-md-3 resumen-item">
                <span class="resumen-number text-danger" id="asignaturasReprobadas"><?= $asignaturas_reprobadas ?></span>
                <span class="resumen-label">Reprobadas</span>
              </div>
            </div>
            <div class="text-center mt-3" id="estadoPromocion">
              <?php if ($cumple_requisitos_promocion): ?>
                <span class="badge-estado bg-success fs-6">
                  <i class="fas fa-check-circle me-2"></i>ESTUDIANTE LISTO PARA PROMOCIÓN
                </span>
              <?php elseif ($todas_completadas && !$todas_aprobadas): ?>
                <span class="badge-estado bg-danger fs-6">
                  <i class="fas fa-times-circle me-2"></i>NO PROMOCIONABLE - ASIGNATURAS REPROBADAS
                </span>
              <?php elseif (!$todas_completadas): ?>
                <span class="badge-estado bg-warning fs-6">
                  <i class="fas fa-clock me-2"></i>FALTAN ASIGNATURAS POR CALIFICAR
                </span>
              <?php endif; ?>
            </div>
          </div>

          <?php if ($grado_actual === 0): ?>
            <div class="alert alert-success-custom alert-custom">
              <i class="fas fa-graduation-cap me-2"></i>🎓 Este estudiante está marcado como graduado. La edición de notas está deshabilitada.
            </div>
          <?php endif; ?>

          <?php if (!empty($mensajes)): ?>
            <?php foreach ($mensajes as $m): ?>
              <div class="alert alert-info-custom alert-custom">
                <i class="fas fa-info-circle me-2"></i><?= htmlspecialchars($m) ?>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>

          <!-- Botón de Promoción -->
          <?php if ($cumple_requisitos_promocion && !$bloquear_edicion): ?>
            <div class="text-center mb-4" id="botonPromocionContainer">
              <button type="button" class="btn btn-promocion" data-bs-toggle="modal" data-bs-target="#modalPromocion">
                <i class="fas fa-graduation-cap me-2"></i>Promover Estudiante
              </button>
            </div>

            <!-- Modal de Confirmación para Promoción -->
            <div class="modal fade" id="modalPromocion" tabindex="-1" aria-labelledby="modalPromocionLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="modalPromocionLabel">
                      <i class="fas fa-graduation-cap me-2"></i>Confirmar Promoción
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <div class="alert alert-success mb-3">
                      <h6 class="alert-heading"><i class="fas fa-check-circle me-2"></i>¡Estudiante Listo para Promoción!</h6>
                      <hr>
                      <p class="mb-1"><strong>Estudiante:</strong> <?= htmlspecialchars($est['nombre'] . ' ' . $est['apellidos']) ?></p>
                      <p class="mb-1"><strong>Grado Actual:</strong> <?= $grado_actual ?>º año</p>
                      <p class="mb-0"><strong>Acción:</strong> 
                        <?php if ($grado_actual == 3): ?>
                          <strong class="text-success">GRADUACIÓN</strong> - Marcado como Graduado
                        <?php else: ?>
                          <strong class="text-success">PROMOCIÓN</strong> a <?= $grado_actual + 1 ?>º año
                        <?php endif; ?>
                      </p>
                    </div>
                    <div class="alert alert-warning">
                      <i class="fas fa-exclamation-triangle me-2"></i>
                      <strong>Esta acción es irreversible</strong><br>
                      Una vez promovido, no se podrán modificar las notas del grado actual.
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                      <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <form method="POST" class="d-inline">
                      <input type="hidden" name="estudiante_id" value="<?= (int)$id ?>">
                      <input type="hidden" name="grado" value="<?= (int)$grado_consulta ?>">
                      <input type="hidden" name="promover_estudiante" value="1">
                      <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-2"></i>Confirmar Promoción
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>

          <!-- Formulario de Notas -->
          <form method="POST" novalidate id="formNotas" data-validate="true">
            <input type="hidden" name="estudiante_id" value="<?= (int)$id ?>">
            <input type="hidden" name="grado" value="<?= (int)$grado_consulta ?>">

            <?php if (!empty($asignaturas)): ?>
              <!-- Tabla para desktop -->
              <div class="table-responsive table-container d-none d-md-block">
                <table class="table table-custom">
                  <thead>
                    <tr>
                      <th class="text-start">Asignatura</th>
                      <th class="text-center">Estado</th>
                      <th class="text-center">Nota (0-100)</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($asignaturas as $asig_id => $nombre): 
                      $nota_actual = isset($notas[$asig_id]) ? (int)$notas[$asig_id] : null;
                      $clase_fila = '';
                      $estado = '';
                      $estado_badge = '';
                      
                      if ($nota_actual !== null) {
                        if ($nota_actual >= 60) {
                          $clase_fila = 'asignatura-completada';
                          $estado = 'Aprobada';
                          $estado_badge = 'bg-success';
                        } else {
                          $clase_fila = 'asignatura-reprobada';
                          $estado = 'Reprobada';
                          $estado_badge = 'bg-danger';
                        }
                      } else {
                        $clase_fila = 'asignatura-pendiente';
                        $estado = 'Pendiente';
                        $estado_badge = 'bg-warning';
                      }
                    ?>
                      <tr class="<?= $clase_fila ?>" data-asignatura-id="<?= $asig_id ?>">
                        <td class="text-start fw-semibold"><?= htmlspecialchars($nombre) ?></td>
                        <td class="text-center">
                          <span class="badge <?= $estado_badge ?> badge-estado estado-asignatura" id="estado-<?= $asig_id ?>">
                            <?= $estado ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <?php if ($bloquear_edicion): ?>
                            <span class="fw-bold fs-5"><?= $nota_actual !== null ? $nota_actual : '—' ?></span>
                          <?php else: ?>
                            <input
                              type="number"
                              name="notas[<?= (int)$asig_id ?>]"
                              min="0"
                              max="100"
                              step="1"
                              value="<?= $nota_actual !== null ? $nota_actual : '' ?>"
                              class="form-control nota-input input-nota"
                              data-validate="numeric"
                              data-label="<?= htmlspecialchars($nombre) ?>"
                              data-asignatura-id="<?= $asig_id ?>"
                              inputmode="numeric"
                              pattern="[0-9]*"
                              placeholder="0-100"
                              />
                          <?php endif; ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>

              <!-- Cards para móviles -->
              <div class="asignaturas-cards-container d-md-none">
                <?php foreach ($asignaturas as $asig_id => $nombre): 
                  $nota_actual = isset($notas[$asig_id]) ? (int)$notas[$asig_id] : null;
                  $clase_card = '';
                  $estado = '';
                  $estado_badge = '';
                  
                  if ($nota_actual !== null) {
                    if ($nota_actual >= 60) {
                      $clase_card = 'asignatura-completada';
                      $estado = 'Aprobada';
                      $estado_badge = 'bg-success';
                    } else {
                      $clase_card = 'asignatura-reprobada';
                      $estado = 'Reprobada';
                      $estado_badge = 'bg-danger';
                    }
                  } else {
                    $clase_card = 'asignatura-pendiente';
                    $estado = 'Pendiente';
                    $estado_badge = 'bg-warning';
                  }
                ?>
                  <div class="asignatura-card <?= $clase_card ?>" data-asignatura-id="<?= $asig_id ?>">
                    <div class="asignatura-header">
                      <div class="asignatura-name"><?= htmlspecialchars($nombre) ?></div>
                      <span class="badge <?= $estado_badge ?> badge-estado estado-asignatura" id="estado-mobile-<?= $asig_id ?>">
                        <?= $estado ?>
                      </span>
                    </div>
                    <div class="asignatura-details">
                      <div class="asignatura-detail">
                        <span class="detail-label">Estado:</span>
                        <span class="detail-value">
                          <?= $estado ?>
                        </span>
                      </div>
                      <div class="asignatura-detail">
                        <span class="detail-label">Nota:</span>
                        <span class="detail-value">
                          <?php if ($bloquear_edicion): ?>
                            <span class="fw-bold"><?= $nota_actual !== null ? $nota_actual : '—' ?></span>
                          <?php else: ?>
                            <input
                              type="number"
                              name="notas[<?= (int)$asig_id ?>]"
                              min="0"
                              max="100"
                              step="1"
                              value="<?= $nota_actual !== null ? $nota_actual : '' ?>"
                              class="form-control nota-input input-nota"
                              data-validate="numeric"
                              data-label="<?= htmlspecialchars($nombre) ?>"
                              data-asignatura-id="<?= $asig_id ?>"
                              inputmode="numeric"
                              pattern="[0-9]*"
                              placeholder="0-100"
                              style="max-width: 100px;"
                              />
                          <?php endif; ?>
                        </span>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>

              <!-- Script para deshabilitar inputs del conjunto no visible al enviar -->
              <script>
              (function() {
                const form = document.getElementById('formNotas');
                if (form) {
                  form.addEventListener('submit', function() {
                    if (window.innerWidth >= 768) {
                      // Escritorio: deshabilitar inputs de cards
                      document.querySelectorAll('.asignaturas-cards-container input').forEach(i => i.disabled = true);
                    } else {
                      // Móvil: deshabilitar inputs de tabla
                      document.querySelectorAll('.table-container input').forEach(i => i.disabled = true);
                    }
                  });
                }
              })();
              </script>

              <?php if (!$bloquear_edicion): ?>
                <div class="actions-container">
                  <button type="submit" name="registrar_notas" class="btn btn-primary-custom">
                    <i class="fas fa-save me-2"></i>Guardar Notas
                  </button>
                  <a href="<?= $base_url ?>/secretaria/estudiantes/perfil/<?= (int)$id ?>" class="btn btn-secondary-custom">
                    <i class="fas fa-arrow-left me-2"></i>Volver al Perfil
                  </a>
                </div>
              <?php else: ?>
                <div class="actions-container">
                  <a href="<?= $base_url ?>/secretaria/estudiantes/perfil/<?= (int)$id ?>" class="btn btn-secondary-custom">
                    <i class="fas fa-arrow-left me-2"></i>Volver al Perfil
                  </a>
                </div>
              <?php endif; ?>
            <?php else: ?>
              <div class="alert alert-warning-custom alert-custom">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php if ($grado_actual === 0): ?>
                  No hay asignaturas disponibles porque el estudiante está graduado.
                <?php else: ?>
                  No hay asignaturas para <?= htmlspecialchars($especialidad) ?> en <?= (int)$grado_consulta ?>º año.
                <?php endif; ?>
              </div>
              <div class="actions-container">
                <a href="<?= $base_url ?>/secretaria/estudiantes/perfil/<?= (int)$id ?>" class="btn btn-secondary-custom">
                  <i class="fas fa-arrow-left me-2"></i>Volver al Perfil
                </a>
              </div>
            <?php endif; ?>
          </form>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <?php if ($redirigir): ?>
    <script>
      setTimeout(function() {
        window.location.href = "<?= $base_url ?>/secretaria/estudiantes/perfil/<?= (int)$id ?>";
      }, 2200);
    </script>
  <?php endif; ?>

  <!-- Bootstrap JS (bundle incluye Popper) -->
  <script src="<?= $base_url ?>/js/bootstrap.bundle.min.js"></script>

  <script>
    (function() {
      const form = document.getElementById('formNotas');
      if (!form) return;

      // Función para aplicar clase visual según el valor de la nota
      function aplicarClasePorNota(input) {
        const value = input.value.trim();
        if (value === '') {
          input.classList.remove('is-valid', 'is-invalid');
          return;
        }
        const numValue = parseInt(value, 10);
        if (isNaN(numValue) || numValue < 0 || numValue > 100) {
          // Fuera de rango o no numérico → inválido
          input.classList.add('is-invalid');
          input.classList.remove('is-valid');
        } else {
          // Dentro del rango: según aprobado/reprobado
          if (numValue >= 60) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
          } else {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
          }
        }
      }

      // Función para actualizar el resumen en tiempo real (solo inputs visibles)
      function actualizarResumen() {
        // Seleccionar solo los inputs del contenedor visible según el tamaño de pantalla
        let inputs;
        if (window.innerWidth >= 768) {
          // Escritorio: inputs de la tabla
          inputs = document.querySelectorAll('.table-container .input-nota');
        } else {
          // Móvil: inputs de las cards
          inputs = document.querySelectorAll('.asignaturas-cards-container .input-nota');
        }

        let totalAsignaturas = inputs.length;
        let completadas = 0;
        let aprobadas = 0;
        let reprobadas = 0;
        let todasCompletadas = true;
        let todasAprobadas = true;

        inputs.forEach(input => {
          const value = input.value.trim();
          const asignaturaId = input.getAttribute('data-asignatura-id');
          // Nota: los badges y clases se actualizan para ambos conjuntos (tabla y card)
          const estadoBadge = document.getElementById(`estado-${asignaturaId}`);
          const estadoBadgeMobile = document.getElementById(`estado-mobile-${asignaturaId}`);
          const fila = document.querySelector(`tr[data-asignatura-id="${asignaturaId}"]`);
          const card = document.querySelector(`.asignatura-card[data-asignatura-id="${asignaturaId}"]`);

          if (value !== '' && !isNaN(parseInt(value, 10))) {
            completadas++;
            const nota = parseInt(value, 10);
            
            if (nota >= 60) {
              aprobadas++;
              // Actualizar estado visual en ambos conjuntos
              if (estadoBadge) {
                estadoBadge.className = 'badge bg-success badge-estado estado-asignatura';
                estadoBadge.textContent = 'Aprobada';
              }
              if (estadoBadgeMobile) {
                estadoBadgeMobile.className = 'badge bg-success badge-estado estado-asignatura';
                estadoBadgeMobile.textContent = 'Aprobada';
              }
              if (fila) fila.className = 'asignatura-completada';
              if (card) card.className = 'asignatura-card asignatura-completada';
            } else {
              reprobadas++;
              if (estadoBadge) {
                estadoBadge.className = 'badge bg-danger badge-estado estado-asignatura';
                estadoBadge.textContent = 'Reprobada';
              }
              if (estadoBadgeMobile) {
                estadoBadgeMobile.className = 'badge bg-danger badge-estado estado-asignatura';
                estadoBadgeMobile.textContent = 'Reprobada';
              }
              if (fila) fila.className = 'asignatura-reprobada';
              if (card) card.className = 'asignatura-card asignatura-reprobada';
              todasAprobadas = false;
            }
          } else {
            // No hay nota o nota inválida
            todasCompletadas = false;
            todasAprobadas = false;
            if (estadoBadge) {
              estadoBadge.className = 'badge bg-warning badge-estado estado-asignatura';
              estadoBadge.textContent = 'Pendiente';
            }
            if (estadoBadgeMobile) {
              estadoBadgeMobile.className = 'badge bg-warning badge-estado estado-asignatura';
              estadoBadgeMobile.textContent = 'Pendiente';
            }
            if (fila) fila.className = 'asignatura-pendiente';
            if (card) card.className = 'asignatura-card asignatura-pendiente';
          }
        });

        // Actualizar números en el resumen
        document.getElementById('asignaturasCompletadas').textContent = completadas;
        document.getElementById('asignaturasAprobadas').textContent = aprobadas;
        document.getElementById('asignaturasReprobadas').textContent = reprobadas;

        // Actualizar estado de promoción
        const estadoPromocion = document.getElementById('estadoPromocion');
        const botonPromocionContainer = document.getElementById('botonPromocionContainer');
        
        if (todasCompletadas && todasAprobadas && <?= $grado_actual ?> > 0 && <?= $grado_actual ?> < 4) {
          estadoPromocion.innerHTML = '<span class="badge-estado bg-success fs-6"><i class="fas fa-check-circle me-2"></i>ESTUDIANTE LISTO PARA PROMOCIÓN</span>';
          if (botonPromocionContainer) {
            botonPromocionContainer.style.display = 'block';
          }
        } else if (todasCompletadas && !todasAprobadas) {
          estadoPromocion.innerHTML = '<span class="badge-estado bg-danger fs-6"><i class="fas fa-times-circle me-2"></i>NO PROMOCIONABLE - ASIGNATURAS REPROBADAS</span>';
          if (botonPromocionContainer) {
            botonPromocionContainer.style.display = 'none';
          }
        } else if (!todasCompletadas) {
          estadoPromocion.innerHTML = '<span class="badge-estado bg-warning fs-6"><i class="fas fa-clock me-2"></i>FALTAN ASIGNATURAS POR CALIFICAR</span>';
          if (botonPromocionContainer) {
            botonPromocionContainer.style.display = 'none';
          }
        }

        // Efecto visual de actualización
        const resumen = document.getElementById('resumenEstado');
        resumen.classList.add('resumen-actualizado');
        setTimeout(() => {
          resumen.classList.remove('resumen-actualizado');
        }, 500);
      }

      // Escuchar cambios en todos los inputs de notas (ambos conjuntos)
      document.querySelectorAll('.input-nota').forEach(input => {
        input.addEventListener('input', function() {
          aplicarClasePorNota(this);
          actualizarResumen();
        });

        input.addEventListener('change', function() {
          actualizarResumen();
        });

        input.addEventListener('blur', function() {
          // Ajustar valor al salir del campo
          if (this.value === '') {
            actualizarResumen();
            return;
          }
          let v = Number(this.value);
          if (!Number.isFinite(v)) {
            this.value = '';
          } else {
            v = Math.round(v);
            if (v < 0) v = 0;
            if (v > 100) v = 100;
            this.value = v;
          }
          // Reaplicar clases con el valor corregido
          aplicarClasePorNota(this);
          actualizarResumen();
        });
      });

      // Validación de entrada numérica
      form.querySelectorAll('input[type="number"][data-validate="numeric"]').forEach(function(inp) {
        inp.addEventListener('keypress', function(e) {
          const key = e.key;
          if (key.length === 1 && !/[\d]/.test(key)) e.preventDefault();
        });

        inp.addEventListener('paste', function(e) {
          const pasted = (e.clipboardData || window.clipboardData).getData('text');
          if (!/^\s*$/.test(pasted)) {
            const cleaned = pasted.replace(/\D+/g, '');
            e.preventDefault();
            document.execCommand('insertText', false, cleaned);
          }
        });
      });

      // Inicializar el resumen y las clases de los inputs existentes
      actualizarResumen();
      document.querySelectorAll('.input-nota').forEach(input => {
        aplicarClasePorNota(input);
      });

      // Recalcular al cambiar el tamaño de la ventana (por si el usuario gira el móvil)
      window.addEventListener('resize', function() {
        actualizarResumen();
      });
    })();
  </script>
</body>
</html>