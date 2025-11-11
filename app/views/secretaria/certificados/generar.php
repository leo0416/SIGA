<?php
/**
 * Vista para generar/mostrar el certificado generado por `CertificadosController::generar()`
 * Variables esperadas:
 * - $est (array) : datos del estudiante (nombre, apellidos, carnet_identidad, especialidad)
 * - $tablaNotas (array) : asignatura => [1=>nota1,2=>nota2,3=>nota3]
 * - $id (int) : id del estudiante
 * - $error (string) : mensaje de error opcional
 */
$base_url = $base_url ?? BASE_URL;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Certificado de estudios</title>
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
    
    .filter-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
      padding: 1.5rem;
      margin-bottom: 2rem;
      border: 1px solid rgba(0, 0, 0, 0.05);
      width: 100%;
    }
    
    .form-label {
      font-weight: 600;
      color: var(--primary-color);
      margin-bottom: 0.5rem;
    }
    
    .form-control, .form-select {
      border: 2px solid #e9ecef;
      border-radius: 10px;
      padding: 0.75rem 1rem;
      transition: all 0.3s ease;
      width: 100%;
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--secondary-color);
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }
    
    .btn-primary-custom {
      background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
      border: none;
      border-radius: 10px;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
      width: 100%;
      max-width: 200px;
    }
    
    .btn-primary-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
    }
    
    .btn-secondary-custom {
      background: linear-gradient(135deg, #6c757d, #495057);
      border: none;
      border-radius: 10px;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
      width: 100%;
      max-width: 200px;
    }
    
    .btn-secondary-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
      color: white;
    }
    
    .btn-certificado {
      background: linear-gradient(135deg, var(--success-color), #20c997);
      color: white;
      padding: 8px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      width: 100%;
      max-width: 200px;
      margin: 5px 0;
    }
    
    .btn-certificado:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
      color: white;
    }
    
    .btn-exportar {
      background: linear-gradient(135deg, var(--warning-color), #e67e22);
      color: white;
      padding: 8px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      width: 100%;
      max-width: 200px;
      margin: 5px 0;
      border: none;
    }
    
    .btn-exportar:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(243, 156, 18, 0.3);
      color: white;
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
    }
    
    .table-custom td {
      padding: 1rem;
      vertical-align: middle;
      border-color: #f1f3f4;
      font-size: clamp(0.8rem, 2vw, 0.95rem);
    }
    
    .table-custom tbody tr {
      transition: all 0.3s ease;
    }
    
    .table-custom tbody tr:hover {
      background-color: #f8f9fa;
      transform: translateY(-1px);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    .badge-custom {
      background: var(--warning-color);
      color: white;
      font-weight: 600;
      padding: 0.4rem 0.7rem;
      border-radius: 20px;
      font-size: 0.8rem;
      margin-left: 0.5rem;
    }
    
    .badge-inactive { background: #6c757d; }
    .badge-graduated { background: var(--success-color); }
    .results-header { 
      display: flex; 
      justify-content: space-between; 
      align-items: center; 
      margin-bottom: 1.5rem; 
      padding: 1rem; 
      background: linear-gradient(135deg, #f8f9fa, #e9ecef); 
      border-radius: 12px; 
      flex-wrap: wrap;
      gap: 1rem;
    }
    .results-title { 
      color: var(--primary-color); 
      font-weight: 600; 
      margin: 0; 
      display: flex; 
      align-items: center; 
      gap: 0.5rem; 
      font-size: clamp(1.1rem, 3vw, 1.3rem);
    }
    .alert-custom { 
      border-radius: 12px; 
      border: none; 
      padding: 1.25rem; 
      text-align: center; 
      width: 100%;
    }
    .alert-success-custom { background: linear-gradient(135deg, var(--success-color), #20c997); color: white; }
    .alert-warning-custom { background: linear-gradient(135deg, var(--warning-color), #e67e22); color: white; }
    .alert-danger-custom { background: linear-gradient(135deg, var(--danger-color), #c0392b); color: white; }
    .student-count { 
      background: var(--accent-color); 
      color: white; 
      padding: 0.3rem 0.8rem; 
      border-radius: 20px; 
      font-size: clamp(0.8rem, 2vw, 0.9rem); 
      font-weight: 600; 
      margin-left: 0.5rem;
    }
    .empty-state { text-align: center; padding: 2rem; color: #6c757d; width: 100%; }
    .animation-container { text-align: center; margin: 1rem 0; width: 100%; }
    .certificate-animation { font-size: clamp(2rem, 8vw, 3rem); animation: float 3s ease-in-out infinite; }
    .filter-buttons { 
      display: flex; 
      gap: 10px; 
      flex-wrap: wrap;
      justify-content: center;
    }
    @keyframes float { 0%,100%{transform:translateY(0px)} 50%{transform:translateY(-10px)} }
    
    /* Estilos específicos para el certificado dentro del layout */
    .certificado-a4 { 
      width: 100%;
      max-width: 21cm;
      min-height: auto;
      padding: 1.5rem;
      margin: 20px auto;
      background: white;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
      font-family: 'Georgia', serif;
      font-size: clamp(14px, 2vw, 16px);
      line-height: 1.6;
      border-radius: 8px;
    }
    
    .certificado-header { 
      text-align: center; 
      margin-bottom: 1.5rem; 
      padding-bottom: 1rem; 
      border-bottom: 3px double var(--primary-color); 
    }
    
    .certificado-header h2 { 
      color: var(--primary-color); 
      font-size: clamp(1.5rem, 4vw, 28px); 
      font-weight: bold; 
      margin-bottom: 0.5rem; 
      line-height: 1.3;
    }
    
    .estudiante-info { 
      background: linear-gradient(135deg, #f8f9fa, #e9ecef); 
      padding: 1.2rem; 
      border-radius: 10px; 
      margin-bottom: 1rem; 
      border-left: 4px solid var(--secondary-color);
      font-size: clamp(0.9rem, 2vw, 1rem);
    }
    
    .table-certificado { 
      width: 100%; 
      border-collapse: collapse; 
      margin: 1.5rem 0;
      font-size: clamp(0.8rem, 2vw, 0.9rem);
    }
    
    .table-certificado thead { 
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); 
      color: white; 
    }
    
    .table-certificado th { 
      padding: 0.8rem 0.5rem; 
      font-weight: 600; 
      text-align: center; 
      font-size: clamp(0.8rem, 2vw, 0.9rem);
    }
    
    .table-certificado td { 
      padding: 0.7rem 0.5rem; 
      border-bottom: 1px solid #e9ecef; 
      text-align: center; 
      vertical-align: middle;
      word-break: break-word;
    }
    
    .firmas { 
      margin-top: 2rem; 
      display: flex; 
      justify-content: space-between; 
      flex-wrap: wrap;
      padding-top: 1.5rem; 
      border-top: 2px solid #bdc3c7;
      gap: 1rem;
    }
    
    .firma { 
      text-align: center; 
      width: 100%;
      max-width: 45%;
      min-width: 150px;
    }
    
    .linea-firma { 
      border-top: 1px solid #7f8c8d; 
      width: 80%; 
      margin: 0.5rem auto; 
      padding-top: 1.5rem;
    }
    
    .nota-aprobada {
      color: var(--success-color);
      font-weight: bold;
    }
    
    .nota-reprobada {
      color: var(--danger-color);
      font-weight: bold;
    }
    
    /* Botones de acción para el certificado */
    .certificado-actions {
      display: flex;
      justify-content: center;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 20px;
    }
    
    .certificado-actions .btn {
      min-width: 140px;
    }
    
    /* Media Queries específicas */
    @media (max-width: 1200px) {
      .certificado-a4 {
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
      
      .certificado-a4 {
        padding: 1rem;
        margin: 10px auto;
      }
      
      .table-certificado th,
      .table-certificado td {
        padding: 0.6rem 0.4rem;
      }
    }
    
    @media (max-width: 768px) {
      .card-header-custom {
        padding: 1rem;
      }
      
      .card-header-custom h2 {
        font-size: 1.5rem;
      }
      
      .certificado-header h2 {
        font-size: 1.3rem;
      }
      
      .estudiante-info {
        padding: 1rem;
      }
      
      .firmas {
        flex-direction: column;
        align-items: center;
      }
      
      .firma {
        max-width: 100%;
        width: 100%;
        margin-bottom: 1rem;
      }
      
      .table-certificado {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
      }
      
      .certificado-actions {
        flex-direction: column;
        align-items: center;
      }
      
      .certificado-actions .btn {
        width: 100%;
        max-width: 250px;
      }
    }
    
    @media (max-width: 576px) {
      .main-container {
        padding: 5px;
      }
      
      .card-body-custom {
        padding: 0.8rem;
      }
      
      .certificado-a4 {
        padding: 0.8rem;
        margin: 5px auto;
        border-radius: 5px;
      }
      
      .table-certificado th,
      .table-certificado td {
        padding: 0.5rem 0.3rem;
        font-size: 0.8rem;
      }
      
      .estudiante-info {
        padding: 0.8rem;
        font-size: 0.9rem;
      }
      
      .results-header {
        flex-direction: column;
        text-align: center;
      }
      
      .filter-buttons {
        flex-direction: column;
        width: 100%;
      }
      
      .btn-primary-custom,
      .btn-secondary-custom {
        max-width: 100%;
      }
    }
    
    @media (max-width: 400px) {
      .certificado-header h2 {
        font-size: 1.1rem;
      }
      
      .estudiante-info {
        font-size: 0.85rem;
        padding: 0.7rem;
      }
      
      .table-certificado {
        font-size: 0.75rem;
      }
      
      .certificado-actions .btn {
        min-width: 120px;
        padding: 0.6rem 1rem;
        font-size: 0.9rem;
      }
    }
    
    /* Estilos para impresión */
    @media print {
      body {
        background: white !important;
      }
      
      .no-print {
        display: none !important;
      }
      
      .certificado-a4 {
        box-shadow: none !important;
        margin: 0 !important;
        padding: 0 !important;
        max-width: 100% !important;
        width: 100% !important;
      }
      
      .main-container {
        padding: 0 !important;
        margin: 0 !important;
        max-width: 100% !important;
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
    <?php if (!empty($error)) { ?>
      <div class="alert alert-danger alert-custom alert-danger-custom mt-4"><?php echo htmlspecialchars($error); ?></div>
    <?php } else { ?>
      <div class="certificado-actions no-print">
        <?php
          $currentUrl = $base_url . '/secretaria/certificados/generar?id=' . urlencode((string)$id);
          $pdfUrl = $currentUrl . '&download=pdf';
        ?>
        <a href="<?= $pdfUrl ?>" class="btn btn-success" title="Descargar PDF">
          <i class="fas fa-file-pdf me-1"></i> Descargar PDF
        </a>
        <button onclick="window.print()" class="btn btn-primary" title="Imprimir">
          <i class="fas fa-print me-1"></i> Imprimir
        </button>
        <a href="<?= $base_url ?>/secretaria/certificados" class="btn btn-secondary">
          <i class="fas fa-arrow-left me-1"></i> Volver
        </a>
      </div>

      <div class="certificado-a4">
        <div class="certificado-header">
          <h2>📜 CERTIFICADO DE ESTUDIOS</h2>
          <div class="subtitle">Documento Oficial - Centro de Estudios</div>
        </div>

        <div class="estudiante-info">
          <p>
            Se certifica que el estudiante
            <strong><?= htmlspecialchars($est['nombre'] . ' ' . $est['apellidos']) ?></strong>,
            con Carnet de Identidad <strong><?= htmlspecialchars($est['carnet_identidad']) ?></strong>,
            perteneciente a la especialidad <strong><?= htmlspecialchars($est['especialidad']) ?></strong>,
            ha completado satisfactoriamente el plan de estudios correspondiente al nivel técnico medio en el Centro de Estudios.
          </p>
        </div>

        <p>A continuación se detallan las asignaturas cursadas y las calificaciones obtenidas durante los tres años de estudio:</p>

        <div class="table-responsive">
          <table class="table-certificado">
            <thead>
              <tr>
                <th class="text-start">Asignatura</th>
                <th>1º Año</th>
                <th>2º Año</th>
                <th>3º Año</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($tablaNotas)) { ?>
                <?php foreach ($tablaNotas as $asig => $notas) { ?>
                  <tr>
                    <td class="text-start"><strong><?= htmlspecialchars($asig) ?></strong></td>
                    <td><?= $notas[1] !== '' ? htmlspecialchars((string)$notas[1]) : '—' ?></td>
                    <td><?= $notas[2] !== '' ? htmlspecialchars((string)$notas[2]) : '—' ?></td>
                    <td>
                      <?php if ($notas[3] !== '') { ?>
                        <span class="<?= $notas[3] >= 60 ? 'nota-aprobada' : 'nota-reprobada' ?>"><?php echo htmlspecialchars((string)$notas[3]); ?></span>
                      <?php } else { ?>
                        —
                      <?php } ?>
                    </td>
                  </tr>
                <?php } ?>
              <?php } else { ?>
                <tr><td colspan="4" class="text-center text-muted py-3">No hay calificaciones registradas.</td></tr>
              <?php } ?>
            </tbody>
          </table>
        </div>

        <div class="firmas">
          <div class="firma">
            <div class="linea-firma"></div>
            <strong>Dirección del Centro</strong><br><em>Director Académico</em>
          </div>
          <div class="firma">
            <div class="linea-firma"></div>
            <strong>Secretaría Académica</strong><br><em>Coordinador de Estudios</em>
          </div>
        </div>

      </div>
    <?php } ?>
  </div>

  <script src="<?= $base_url ?>/js/bootstrap.bundle.min.js"></script>
</body>
</html>