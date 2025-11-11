<?php
// Vista: Perfil del estudiante
if (isset($error) && $error) {
    echo "<div class='alert alert-danger text-center m-4'>❌ " . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</div>";
    return;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Perfil del estudiante</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="<?php echo BASE_URL; ?>/img/favicon/favicon-96x96.png" sizes="96x96" />
  <link rel="icon" type="image/svg+xml" href="<?php echo BASE_URL; ?>/img/favicon/favicon.svg" />
  <link rel="shortcut icon" href="<?php echo BASE_URL; ?>/img/favicon/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="<?php echo BASE_URL; ?>/img/favicon/apple-touch-icon.png" />
  <link rel="manifest" href="<?php echo BASE_URL; ?>/img/favicon/site.webmanifest" />
  <link href="<?php echo BASE_URL; ?>/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/font-awesome/css/all.min.css">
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
      font-size: clamp(1.5rem, 4vw, 2.2rem);
      line-height: 1.3;
    }
    
    .card-body-custom {
      padding: 1.5rem;
    }
    
    .profile-header {
      text-align: center;
      margin-bottom: 2rem;
    }
    
    .foto-wrapper {
      display: flex;
      justify-content: center;
      margin-bottom: 1.5rem;
    }
    
    .foto-box {
      width: 180px;
      height: 240px;
      border: 3px solid var(--secondary-color);
      border-radius: 15px;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #f8f9fa, #e9ecef);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      transition: all 0.3s ease;
    }
    
    .foto-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
    }
    
    .foto-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    
    .foto-placeholder {
      font-size: clamp(2.5rem, 6vw, 3.5rem);
      color: var(--secondary-color);
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      height: 100%;
    }
    
    .profile-title {
      color: var(--primary-color);
      font-weight: 700;
      margin-bottom: 0.5rem;
      font-size: clamp(1.5rem, 4vw, 2rem);
    }
    
    .profile-subtitle {
      color: #6c757d;
      font-size: clamp(0.9rem, 2vw, 1.1rem);
    }
    
    .section-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      border: 1px solid rgba(0, 0, 0, 0.05);
      width: 100%;
    }
    
    .section-title {
      color: var(--primary-color);
      font-weight: 600;
      margin-bottom: 1.2rem;
      padding-bottom: 0.5rem;
      border-bottom: 2px solid var(--accent-color);
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: clamp(1rem, 2.5vw, 1.2rem);
    }
    
    .perfil-item {
      margin-bottom: 0.8rem;
      padding: 0.5rem 0;
      border-bottom: 1px solid #f1f3f4;
      display: flex;
      flex-wrap: wrap;
      gap: 0.5rem;
    }
    
    .perfil-label {
      font-weight: 600;
      color: var(--primary-color);
      min-width: 160px;
      flex: 1;
      font-size: clamp(0.9rem, 2vw, 1rem);
    }
    
    .perfil-value {
      color: #495057;
      font-weight: 500;
      flex: 2;
      min-width: 200px;
      font-size: clamp(0.9rem, 2vw, 1rem);
    }
    
    .badge-custom {
      background: var(--warning-color);
      color: white;
      font-weight: 600;
      padding: 0.4rem 0.7rem;
      border-radius: 20px;
      font-size: clamp(0.7rem, 2vw, 0.8rem);
      display: inline-block;
    }
    
    .badge-inactive {
      background: #6c757d;
    }
    
    .badge-graduated {
      background: var(--success-color);
    }
    
    .badge-active {
      background: var(--success-color);
    }
    
    .acciones {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 1rem;
      margin-top: 2rem;
      padding-top: 1.5rem;
      border-top: 2px solid #f1f3f4;
    }
    
    .btn-primary-custom {
      background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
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
    
    .btn-primary-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
      color: white;
    }
    
    .btn-success-custom {
      background: linear-gradient(135deg, var(--success-color), #20c997);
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
    
    .btn-success-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
      color: white;
    }
    
    .btn-warning-custom {
      background: linear-gradient(135deg, var(--warning-color), #e67e22);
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
    
    .btn-warning-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
      color: white;
    }
    
    .btn-danger-custom {
      background: linear-gradient(135deg, var(--danger-color), #c0392b);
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
    
    .btn-danger-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
      color: white;
    }
    
    .btn-info-custom {
      background: linear-gradient(135deg, #17a2b8, #138496);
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
    
    .btn-info-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(23, 162, 184, 0.4);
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
      justify-content: center;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
      text-decoration: none;
      width: 100%;
      max-width: 300px;
      font-size: clamp(0.9rem, 2vw, 1rem);
    }
    
    .btn-back:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
      color: white;
    }
    
    .notas-grids {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 1.5rem;
      margin-top: 1rem;
    }
    
    .nota-card {
      background: white;
      border: 1px solid #e9ecef;
      border-radius: 15px;
      padding: 1.5rem;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
    }
    
    .nota-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }
    
    .nota-card h6 {
      margin: 0 0 1rem 0;
      font-weight: 600;
      color: var(--primary-color);
      padding-bottom: 0.5rem;
      border-bottom: 2px solid var(--accent-color);
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: clamp(0.9rem, 2vw, 1rem);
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
    
    .user-session {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 10px;
      padding: 1rem 1.5rem;
      margin-bottom: 1.5rem;
      text-align: center;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .animation-container {
      text-align: center;
      margin: 1rem 0;
    }
    
    .students-animation {
      font-size: clamp(2rem, 6vw, 3rem);
      animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
    
    /* Estilos para el modal de baja */
    .btn-danger {
        background: linear-gradient(135deg, #dc3545, #c82333);
        border: none;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
        max-width: 300px;
    }

    .btn-danger:hover {
        background: linear-gradient(135deg, #c82333, #a71e2a);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
    }

    /* Estilos para las listas del modal */
    .list-group-item {
        border: none;
        padding: 0.75rem 1rem;
        font-size: clamp(0.8rem, 2vw, 0.9rem);
    }

    .list-group-item.text-success {
        background-color: rgba(40, 167, 69, 0.1);
    }

    .list-group-item.text-danger {
        background-color: rgba(220, 53, 69, 0.1);
    }

    /* Mejoras visuales para las tarjetas */
    .card {
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .card-header {
        font-weight: 600;
        border-radius: 10px 10px 0 0 !important;
    }

    /* Grid responsivo para secciones */
    .section-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 1.5rem;
    }

    /* Media Queries específicas */
    @media (max-width: 1200px) {
      .card-body-custom {
        padding: 1.2rem;
      }
      
      .section-card {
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
      
      .section-card {
        padding: 1rem;
        margin-bottom: 1rem;
      }
      
      .foto-box {
        width: 160px;
        height: 220px;
      }
      
      .perfil-item {
        flex-direction: column;
        gap: 0.2rem;
      }
      
      .perfil-label, .perfil-value {
        min-width: 100%;
        flex: none;
      }
    }
    
    @media (max-width: 768px) {
      .card-header-custom {
        padding: 1rem;
      }
      
      .card-header-custom h2 {
        font-size: 1.5rem;
      }
      
      .profile-title {
        font-size: 1.4rem;
      }
      
      .notas-grids {
        grid-template-columns: 1fr;
      }
      
      .acciones {
        gap: 0.75rem;
      }
      
      .acciones .btn {
        max-width: 100%;
      }
      
      .section-grid {
        grid-template-columns: 1fr;
      }
      
      .modal-body .row {
        flex-direction: column;
      }
    }
    
    @media (max-width: 576px) {
      .main-container {
        padding: 8px;
      }
      
      .card-body-custom {
        padding: 0.8rem;
      }
      
      .section-card {
        padding: 0.8rem;
        border-radius: 10px;
      }
      
      .foto-box {
        width: 140px;
        height: 200px;
      }
      
      .btn-back {
        max-width: 100%;
        padding: 0.6rem 1rem;
      }
      
      .acciones .btn {
        padding: 0.6rem 1rem;
        font-size: 0.9rem;
      }
      
      .table-custom th,
      .table-custom td {
        padding: 0.6rem 0.5rem;
      }
    }
    
    @media (max-width: 400px) {
      .foto-box {
        width: 120px;
        height: 180px;
      }
      
      .profile-title {
        font-size: 1.2rem;
      }
      
      .perfil-label, .perfil-value {
        font-size: 0.85rem;
      }
      
      .badge-custom {
        font-size: 0.75rem;
        padding: 0.3rem 0.6rem;
      }
    }
    
    /* Mejoras para accesibilidad */
    @media (prefers-reduced-motion: reduce) {
      .btn-primary-custom:hover,
      .btn-success-custom:hover,
      .btn-warning-custom:hover,
      .btn-danger-custom:hover,
      .btn-info-custom:hover,
      .btn-back:hover,
      .foto-box:hover,
      .nota-card:hover {
        transform: none;
      }
      
      .students-animation {
        animation: none;
      }
    }
    
    /* Mejoras para impresión */
    @media print {
      .btn-back,
      .acciones,
      .btn-danger {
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
    <!-- Menú -->
   <?php 
  // Incluir el menú de secretaría
  require dirname(__DIR__, 2) . '/layouts/menu_secretaria.php'; 
  ?>
  <div class="main-container">
    <?php if (isset($msj_ok) && $msj_ok): ?>
      <div class="alert alert-success-custom alert-custom">
        <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($msj_ok, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>
    <?php if (isset($msj_err) && $msj_err): ?>
      <div class="alert alert-danger-custom alert-custom">
        <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($msj_err, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>
    
    <div class="d-flex justify-content-center">
      <a href="<?= BASE_URL ?>/secretaria/estudiantes/listado" class="btn btn-back">
        <i class="fas fa-arrow-left me-2"></i>Volver al listado de estudiantes
      </a>
    </div>

    <div class="card-main">
      <div class="card-header-custom">
        <div class="animation-container">
          <div class="students-animation">
            <i class="fas fa-user-graduate"></i>
          </div>
        </div>
        <h2>Perfil del Estudiante</h2>
        <div class="subtitle">Información detallada del estudiante</div>
      </div>
      <div class="card-body-custom">
        <div class="profile-header">
          <div class="foto-wrapper">
            <div class="foto-box">
              <img src="<?= BASE_URL ?>/secretaria/estudiantes/foto/<?= $id ?>" alt="Foto de <?= htmlspecialchars($nombre . ' ' . $apellidos, ENT_QUOTES, 'UTF-8') ?>">
            </div>
          </div>
          <h1 class="profile-title"><?= htmlspecialchars($nombre . ' ' . $apellidos, ENT_QUOTES, 'UTF-8') ?></h1>
          <p class="profile-subtitle">
            CI: <?= htmlspecialchars($est['carnet_identidad'] ?? '', ENT_QUOTES, 'UTF-8') ?> |
            Estado: <strong id="estadoLabel"><?= htmlspecialchars($est['estado'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
          </p>
        </div>

        <div class="section-grid">
          <!-- Datos Personales -->
          <div class="section-card">
            <h5 class="section-title"><i class="fas fa-user"></i>Datos Personales</h5>
            <div class="perfil-item"><span class="perfil-label">Nombre completo:</span><span class="perfil-value"><?= htmlspecialchars($nombre . ' ' . $apellidos, ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Carnet de Identidad:</span><span class="perfil-value"><?= htmlspecialchars($est['carnet_identidad'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Fecha de nacimiento:</span><span class="perfil-value"><?= htmlspecialchars($est['fecha_nacimiento'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Edad:</span><span class="perfil-value"><?= htmlspecialchars((string)($est['edad'] ?? ''), ENT_QUOTES, 'UTF-8') ?> años</span></div>
            <div class="perfil-item"><span class="perfil-label">Sexo:</span><span class="perfil-value"><?= htmlspecialchars($est['sexo'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Estado actual:</span><span class="perfil-value">
              <?php if (isset($estado_actual) && $estado_actual === 'ACTIVO'): ?>
                <span class="badge-custom badge-active">Activo</span>
              <?php elseif (isset($estado_actual) && $estado_actual === 'GRADUADO'): ?>
                <span class="badge-custom badge-graduated">Graduado</span>
              <?php else: ?>
                <span class="badge-custom badge-inactive">Inactivo</span>
              <?php endif; ?>
            </span></div>
          </div>

          <!-- Datos Académicos -->
          <div class="section-card">
            <h5 class="section-title"><i class="fas fa-graduation-cap"></i>Datos Académicos</h5>
            <div class="perfil-item"><span class="perfil-label">Especialidad:</span><span class="perfil-value"><?= htmlspecialchars($est['especialidad'] ?? '', ENT_QUOTES, 'UTF-8') ?><?php if (isset($especialidad_activa) && !$especialidad_activa): ?><span class="badge-custom badge-inactive">Deshabilitada</span><?php endif; ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Grado actual:</span><span class="perfil-value"><?php if (isset($grado_actual) && $grado_actual === 0): ?><span class="badge-custom badge-graduated">Graduado</span><?php else: ?><span class="badge-custom"><?= htmlspecialchars((string)$grado_actual, ENT_QUOTES, 'UTF-8') ?>º año</span><?php endif; ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Teléfono:</span><span class="perfil-value"><?= htmlspecialchars($est['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
          </div>

          <!-- Dirección -->
          <div class="section-card">
            <h5 class="section-title"><i class="fas fa-home"></i>Dirección</h5>
            <div class="perfil-item"><span class="perfil-label">Calle o finca:</span><span class="perfil-value"><?= htmlspecialchars($est['calle'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Número:</span><span class="perfil-value"><?= htmlspecialchars($est['numero'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Entrecalles:</span><span class="perfil-value"><?= htmlspecialchars($est['entrecalles'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Barrio o Reparto:</span><span class="perfil-value"><?= htmlspecialchars($est['barrio'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
          </div>

          <!-- Ubicación -->
          <div class="section-card">
            <h5 class="section-title"><i class="fas fa-map-marker-alt"></i>Ubicación</h5>
            <div class="perfil-item"><span class="perfil-label">Municipio:</span><span class="perfil-value"><?= htmlspecialchars($est['municipio'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Provincia:</span><span class="perfil-value"><?= htmlspecialchars($est['provincia'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Teléfono de contacto:</span><span class="perfil-value"><?= htmlspecialchars($est['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
          </div>

          <!-- Datos del Padre -->
          <div class="section-card">
            <h5 class="section-title"><i class="fas fa-male"></i>Datos del Padre</h5>
            <div class="perfil-item"><span class="perfil-label">Nombre completo:</span><span class="perfil-value"><?= htmlspecialchars($padre['nombre'] ?? 'No registrado', ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Ocupación:</span><span class="perfil-value"><?= htmlspecialchars($padre['ocupacion'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Teléfono:</span><span class="perfil-value"><?= htmlspecialchars($padre['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Centro de trabajo:</span><span class="perfil-value"><?= htmlspecialchars($padre['centro_trabajo'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
          </div>

          <!-- Datos de la Madre -->
          <div class="section-card">
            <h5 class="section-title"><i class="fas fa-female"></i>Datos de la Madre</h5>
            <div class="perfil-item"><span class="perfil-label">Nombre completo:</span><span class="perfil-value"><?= htmlspecialchars($madre['nombre'] ?? 'No registrada', ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Ocupación:</span><span class="perfil-value"><?= htmlspecialchars($madre['ocupacion'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Teléfono:</span><span class="perfil-value"><?= htmlspecialchars($madre['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="perfil-item"><span class="perfil-label">Centro de trabajo:</span><span class="perfil-value"><?= htmlspecialchars($madre['centro_trabajo'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div>
          </div>
        </div>

        <div class="acciones">
          <a href="<?= BASE_URL ?>/secretaria/estudiantes/editar/<?= $id ?>" class="btn btn-primary-custom">
            <i class="fas fa-edit"></i>Editar Datos
          </a>
          <a href="<?= $base_url ?>/secretaria/notas/adicionar?id=<?= $id ?>" class="btn btn-primary-custom">
            <i class="fas fa-edit"></i>Gestionar Notas
          </a>
          <?php if (isset($puedeCertificar) && $puedeCertificar): ?>
            <a href="<?= $base_url ?>/secretaria/certificados/generar?id=<?= $id ?>" class="btn btn-success-custom">
              <i class="fas fa-file-pdf me-1"></i>Generar Certificado
            </a>
          <?php endif; ?>
          <form method="post" action="<?= BASE_URL ?>/secretaria/estudiantes/perfil/<?= $id ?>" style="display:inline;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="action" value="cambiar_estado">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="nuevo_estado" value="<?= $esActivo ? 'INACTIVO' : 'ACTIVO' ?>">
            <button type="submit" class="btn <?= $esActivo ? 'btn-warning-custom' : 'btn-success-custom' ?>">
              <i class="fas fa-sync-alt"></i><?= $boton_text ?>
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- Sección de Acción Crítica -->
    <div class="section-card">
        <div class="section-header bg-danger text-white p-3 rounded-top">
            <h4 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Acción Crítica</h4>
        </div>
        <div class="section-body text-center p-3">
            <button type="button" class="btn btn-danger btn-lg" data-bs-toggle="modal" data-bs-target="#modalBaja">
                <i class="fas fa-user-slash me-2"></i>Dar de Baja Estudiante
            </button>
            <p class="text-muted mt-2 mb-0">
                <small>Esta acción es irreversible y moverá todos los datos a historial de bajas</small>
            </p>
        </div>
    </div>

    <!-- Modal de Confirmación de Baja -->
    <div class="modal fade" id="modalBaja" tabindex="-1" aria-labelledby="modalBajaLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="modalBajaLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirmar Baja de Estudiante
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <h5 class="alert-heading"><i class="fas fa-exclamation-circle me-2"></i>ADVERTENCIA: ACCIÓN IRREVERSIBLE</h5>
                        <p class="mb-0">Está a punto de dar de baja a <strong><?= htmlspecialchars($nombre . ' ' . $apellidos) ?></strong>. Esta acción NO se puede deshacer.</p>
                    </div>

                    <h6 class="mb-3">¿Qué sucederá al confirmar la baja?</h6>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-warning mb-3">
                                <div class="card-header bg-warning text-dark">
                                    <i class="fas fa-database me-2"></i>Datos que se CONSERVARÁN
                                </div>
                                <div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item text-success">
                                            <i class="fas fa-check-circle me-2"></i>Información completa del estudiante
                                        </li>
                                        <li class="list-group-item text-success">
                                            <i class="fas fa-check-circle me-2"></i>Datos de dirección completos
                                        </li>
                                        <li class="list-group-item text-success">
                                            <i class="fas fa-check-circle me-2"></i>Información de representantes
                                        </li>
                                        <li class="list-group-item text-success">
                                            <i class="fas fa-check-circle me-2"></i>Historial completo de notas
                                        </li>
                                        <li class="list-group-item text-success">
                                            <i class="fas fa-check-circle me-2"></i>Fecha y motivo de la baja
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-danger mb-3">
                                <div class="card-header bg-danger text-white">
                                    <i class="fas fa-trash-alt me-2"></i>Datos que se ELIMINARÁN
                                </div>
                                <div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item text-danger">
                                            <i class="fas fa-times-circle me-2"></i>Estudiante de lista activa
                                        </li>
                                        <li class="list-group-item text-danger">
                                            <i class="fas fa-times-circle me-2"></i>Acceso al perfil actual
                                        </li>
                                        <li class="list-group-item text-danger">
                                            <i class="fas fa-times-circle me-2"></i>Posibilidad de reactivación
                                        </li>
                                        <li class="list-group-item text-danger">
                                            <i class="fas fa-times-circle me-2"></i>Registro en listados activos
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <h6 class="alert-heading"><i class="fas fa-info-circle me-2"></i>Proceso Automático</h6>
                        <p class="mb-0">Todos los datos se transferirán automáticamente a las tablas de historial de bajas para mantener un registro completo.</p>
                    </div>

                    <form method="POST" id="formBaja">
                        <input type="hidden" name="action" value="dar_baja">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        
                        <div class="mb-3">
                            <label for="motivo_baja" class="form-label"><strong>Motivo de la baja:</strong></label>
                            <input type="text" name="motivo_baja" id="motivo_baja" class="form-control" 
                                  value="ELIMINACIÓN POR SECRETARÍA" required
                                  placeholder="Especifique el motivo de la baja">
                            <div class="form-text">Este motivo quedará registrado en el historial.</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <button type="button" class="btn btn-danger" onclick="confirmarBajaFinal()">
                        <i class="fas fa-user-slash me-2"></i>Confirmar Baja
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    function confirmarBajaFinal() {
        const motivo = document.getElementById('motivo_baja').value;
        const nombreCompleto = "<?= htmlspecialchars($nombre . ' ' . $apellidos) ?>";
        const carnet = "<?= htmlspecialchars($est['carnet_identidad'] ?? '') ?>";
        
        const mensaje = `CONFIRMACIÓN FINAL\n\n` +
                      `¿ESTÁ ABSOLUTAMENTE SEGURO/A de dar de baja a:\n` +
                      `👤 ${nombreCompleto}\n` +
                      `📋 CI: ${carnet}\n\n` +
                      `📝 Motivo: ${motivo}\n\n` +
                      `⚠️ ⚠️ ⚠️ ESTA ACCIÓN ES IRREVERSIBLE ⚠️ ⚠️ ⚠️\n\n` +
                      `Una vez confirmado, el estudiante será eliminado del sistema activo.`;
        
        if (confirm(mensaje)) {
            document.getElementById('formBaja').submit();
        }
    }
    </script>

    <!-- Historial Académico -->
    <?php if (isset($maxGrado) && $maxGrado > 0): ?>
    <div class="card-main">
      <div class="card-header-custom">
        <h2><i class="fas fa-book-open me-2"></i>Historial Académico</h2>
        <div class="subtitle">Notas por grado y asignatura</div>
      </div>
      <div class="card-body-custom">
        <div class="notas-grids">
          <?php for ($grado = 1; $grado <= $maxGrado; $grado++): ?>
            <div class="nota-card">
              <h6><i class="fas fa-graduation-cap"></i><?= $grado ?>º Año</h6>
              <div class="table-responsive">
                <table class="table table-custom">
                  <thead>
                    <tr><th>Asignatura</th><th class="text-center">Nota</th></tr>
                  </thead>
                  <tbody>
                    <?php
                    $notas = $notas_por_grado[$grado] ?? [];
                    if ($notas) {
                      foreach ($notas as $n) {
                        $notaClass = (!empty($n['nota']) && (int)$n['nota'] >= 60) ? 'text-success fw-bold' : 'text-danger';
                        echo "<tr><td>" . htmlspecialchars($n['nombre'], ENT_QUOTES, 'UTF-8') . "</td><td class='text-center {$notaClass}'>" . htmlspecialchars($n['nota'], ENT_QUOTES, 'UTF-8') . "</td></tr>";
                      }
                    } else {
                      echo "<tr><td colspan='2' class='text-center text-muted'><em><i class='fas fa-info-circle me-1'></i>Sin notas registradas</em></td></tr>";
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          <?php endfor; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>
  <script src="<?php echo BASE_URL; ?>/js/bootstrap.bundle.min.js"></script>
</body>
</html>