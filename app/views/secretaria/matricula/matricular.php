<?php
// Verificar autenticación y rol
if (!isset($_SESSION['user']) || $_SESSION['rol'] !== 'secretaria') {
    header("Location: " . $base_url . "/");
    exit();
}
// Variables por defecto para evitar warnings si no vienen definidas
$vals = $vals ?? [
  'nombre' => '', 'apellidos' => '', 'ci' => '', 'fecha_nacimiento' => '',
  'sexo' => '', 'calle' => '', 'numero' => '', 'entrecalles' => '',
  'barrio' => '', 'municipio' => '', 'provincia' => '', 'telefono' => '',
  'padre_nombre' => '', 'padre_ocupacion' => '', 'padre_telefono' => '', 'padre_centro_trabajo' => '',
  'madre_nombre' => '', 'madre_ocupacion' => '', 'madre_telefono' => '', 'madre_centro_trabajo' => '',
  'especialidad' => 0, 'grado' => 1
];
$provincias_municipios = $provincias_municipios ?? [];
$especialidades_habilitadas = $especialidades_habilitadas ?? [];
$mensajes = $mensajes ?? [];
$errores = $errores ?? [];
$matricula_exitosa = $matricula_exitosa ?? false;
$estudiante_matriculado = $estudiante_matriculado ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Matrícula de estudiantes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="<?= $base_url ?>/img/favicon/favicon-96x96.png" sizes="96x96" />
  <link rel="icon" type="image/svg+xml" href="<?= $base_url ?>/img/favicon/favicon.svg" />
  <link rel="shortcut icon" href="<?= $base_url ?>/img/favicon/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="<?= $base_url ?>/img/favicon/apple-touch-icon.png" />
  <link rel="manifest" href="<?= $base_url ?>/img/favicon/site.webmanifest" />

  <link href="<?= $base_url ?>/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= $base_url ?>/css/font-awesome/css/all.min.css">
  <link rel="stylesheet" href="<?= $base_url ?>/css/cropper.min.css">
  
  <style>
    :root {
      --primary-color: #2c3e50;
      --secondary-color: #3498db;
      --accent-color: #1abc9c;
      --light-color: #f8f9fa;
      --dark-color: #343a40;
      --success-color: #28a745;
      --warning-color: #f39c12;
    }
    
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
    }
    
    .main-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }
    
    .card-main {
      border: none;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      background: white;
      overflow: hidden;
      margin-bottom: 2rem;
    }
    
    .card-header-custom {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: white;
      padding: 2rem;
      text-align: center;
      border-bottom: none;
    }
    
    .card-header-custom h2 {
      margin: 0;
      font-weight: 600;
      font-size: 2rem;
    }
    
    .card-header-custom .subtitle {
      opacity: 0.9;
      font-size: 1.1rem;
      margin-top: 0.5rem;
    }
    
    .section-card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
      margin-bottom: 1.5rem;
      border: 1px solid #e9ecef;
    }
    
    .section-header {
      background: #f8f9fa;
      padding: 1.25rem;
      border-bottom: 1px solid #e9ecef;
      border-radius: 10px 10px 0 0;
    }
    
    .section-header h4 {
      color: var(--primary-color);
      margin: 0;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .section-body {
      padding: 1.5rem;
    }
    
    .form-label {
      font-weight: 600;
      color: var(--primary-color);
      margin-bottom: 0.5rem;
    }
    
    .form-control, .form-select {
      border: 1px solid #ced4da;
      border-radius: 5px;
      padding: 0.5rem 0.75rem;
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--secondary-color);
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }
    
    .btn-submit {
      background: linear-gradient(135deg, var(--success-color), #20c997);
      border: none;
      border-radius: 5px;
      padding: 0.75rem 2rem;
      font-size: 1.1rem;
      font-weight: 600;
      color: white;
    }
    
    .btn-submit:hover {
      background: linear-gradient(135deg, #218838, #1e9e8a);
      color: white;
    }
    
    .alert {
      border-radius: 8px;
      border: none;
      padding: 1rem;
    }
    
    .foto-preview-container {
      text-align: center;
      padding: 1rem;
      background: #f8f9fa;
      border-radius: 8px;
      border: 2px dashed #dee2e6;
    }
    
    .foto-preview {
      width: 160px;
      height: 220px;
      border-radius: 5px;
      object-fit: cover;
    }
    
    .required-field::after {
      content: " *";
      color: #e74c3c;
    }
    
    .animation-container {
      text-align: center;
      margin: 1rem 0;
    }
    
    .student-animation {
      font-size: 3rem;
      animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
    
    .is-invalid {
      border-color: #dc3545 !important;
      box-shadow: 0 0 0 0.1rem rgba(220,53,69,.25) !important;
    }
    
    .invalid-feedback {
      display: block;
      width: 100%;
      margin-top: 0.25rem;
      font-size: 0.875em;
      color: #dc3545;
    }
    
    @media (max-width: 768px) {
      .card-header-custom h2 {
        font-size: 1.5rem;
      }
      
      .section-body {
        padding: 1rem;
      }
      
      .student-animation {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>
  <!-- Menu -->
  <?php 
  // Incluir el menú de secretaría
  require dirname(__DIR__, 2) . '/layouts/menu_secretaria.php'; 
  ?>

  <div class="main-container">
    <!-- Header Animado -->
    <div class="card-main">
      <div class="card-header-custom">
        <div class="animation-container">
          <div class="student-animation">
            <i class="fas fa-user-graduate"></i>
          </div>
        </div>
        <h2>Matrícula de Estudiantes</h2>
        <div class="subtitle">Completa todos los datos requeridos</div>
      </div>
    </div>

    <!-- Mensajes de Alerta -->
    <?php if (!empty($errores)): ?>
      <div class="alert alert-danger">
        <h5 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i>Errores encontrados:</h5>
        <ul class="mb-0">
          <?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php foreach ($mensajes as $m): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($m) ?>
      </div>
    <?php endforeach; ?>

    <!-- Formulario Principal -->
    <div class="card-main">
      <div class="card-body p-0">
        <form method="POST" id="formMatricula" data-validate="true" novalidate autocomplete="off">
          
          <!-- SECCIÓN 1: Datos del Estudiante -->
          <div class="section-card">
            <div class="section-header">
              <h4><i class="fas fa-user"></i>Datos del Estudiante</h4>
            </div>
            <div class="section-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label required-field">Nombre</label>
                  <input type="text" name="nombre" id="nombre" class="form-control" value="<?= htmlspecialchars($vals['nombre']) ?>" required>
                  <div class="invalid-feedback">El nombre no puede estar vacío ni contener números.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label required-field">Apellidos</label>
                  <input type="text" name="apellidos" id="apellidos" class="form-control" value="<?= htmlspecialchars($vals['apellidos']) ?>" required>
                  <div class="invalid-feedback">El apellido no puede estar vacío ni contener números.</div>
                </div>

                <div class="col-md-4">
                  <label class="form-label required-field">Carnet de identidad</label>
        <input type="text" name="ci" id="ci" class="form-control" value="<?= htmlspecialchars($vals['ci']) ?>"
          maxlength="11" inputmode="numeric" pattern="\d{11}" required>
        <div class="invalid-feedback">El carnet debe tener exactamente 11 dígitos numéricos.</div>
                  <div class="form-text text-muted"><i class="fas fa-info-circle"></i> 11 dígitos numéricos</div>
                </div>

                <div class="col-md-4">
                  <label class="form-label required-field">Fecha de nacimiento</label>
                  <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control" value="<?= htmlspecialchars($vals['fecha_nacimiento']) ?>" required>
                  <div class="invalid-feedback">La fecha de nacimiento es obligatoria y debe ser válida.</div>
                </div>

                <div class="col-md-4">
                  <label class="form-label required-field">Sexo</label>
                  <select name="sexo" id="sexo" class="form-select" required>
                  <div class="invalid-feedback">Debe seleccionar el sexo.</div>
                    <option value="">Seleccione</option>
                    <option value="Femenino" <?= $vals['sexo']==='Femenino' ? 'selected' : '' ?>>Femenino</option>
                    <option value="Masculino" <?= $vals['sexo']==='Masculino' ? 'selected' : '' ?>>Masculino</option>
                  </select>
                </div>

                <div class="col-md-6">
                  <label class="form-label required-field">Especialidad</label>
                  <select name="especialidad" id="especialidad" class="form-select" required>
                  <div class="invalid-feedback">Debe seleccionar la especialidad.</div>
                    <option value="">Seleccione la especialidad</option>
                    <?php foreach ($especialidades_habilitadas as $idEsp => $nombreEsp): ?>
                      <option value="<?= (int)$idEsp ?>" <?= ((int)$vals['especialidad'] === (int)$idEsp) ? 'selected' : '' ?>><?= htmlspecialchars($nombreEsp) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-md-3">
                  <label class="form-label">Grado</label>
                  <input class="form-control bg-light" value="1" disabled>
                  <input type="hidden" name="grado" value="1">
                </div>

                <div class="col-md-3">
                  <label class="form-label required-field">Teléfono</label>
                  <input type="text" name="telefono" id="telefono" class="form-control" value="<?= htmlspecialchars($vals['telefono']) ?>" required>
                  <div class="invalid-feedback">El teléfono solo puede contener números y no estar vacío.</div>
                </div>
              </div>
            </div>
          </div>

          <!-- SECCIÓN 2: Dirección -->
          <div class="section-card">
            <div class="section-header">
              <h4><i class="fas fa-home"></i>Dirección</h4>
            </div>
            <div class="section-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label required-field">Calle o finca</label>
                  <input type="text" name="calle" id="calle" class="form-control" value="<?= htmlspecialchars($vals['calle']) ?>" required>
                  <div class="invalid-feedback">La calle o finca no puede estar vacía.</div>
                </div>
                <div class="col-md-2">
                  <label class="form-label required-field">No.</label>
                  <input type="text" name="numero" id="numero" class="form-control" value="<?= htmlspecialchars($vals['numero']) ?>" required>
                  <div class="invalid-feedback">El número no puede estar vacío.</div>
                </div>
                <div class="col-md-4">
                  <label class="form-label required-field">Entrecalles</label>
                  <input type="text" name="entrecalles" id="entrecalles" class="form-control" value="<?= htmlspecialchars($vals['entrecalles']) ?>" required>
                  <div class="invalid-feedback">Las entrecalles no pueden estar vacías.</div>
                </div>

                <div class="col-md-4">
                  <label class="form-label required-field">Barrio</label>
                  <input type="text" name="barrio" id="barrio" class="form-control" value="<?= htmlspecialchars($vals['barrio']) ?>" required>
                  <div class="invalid-feedback">El barrio no puede estar vacío.</div>
                </div>
                
                <div class="col-md-4">
                  <label class="form-label required-field">Provincia</label>
                  <select name="provincia" id="provincia" class="form-select" required>
                    <option value="">Seleccione la provincia</option>
                    <?php foreach (array_keys(is_array($provincias_municipios) ? $provincias_municipios : []) as $provincia): ?>
                      <option value="<?= htmlspecialchars($provincia) ?>" <?= $vals['provincia'] === $provincia ? 'selected' : '' ?>><?= htmlspecialchars($provincia) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                
                <div class="col-md-4">
                  <label class="form-label required-field">Municipio</label>
                  <select name="municipio" id="municipio" class="form-select" required data-previo="<?= htmlspecialchars($vals['municipio']) ?>">
                    <option value="">Primero seleccione provincia</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <!-- SECCIÓN 3: Datos de los Padres -->
          <div class="section-card">
            <div class="section-header">
              <h4><i class="fas fa-users"></i>Datos de los Padres</h4>
            </div>
            <div class="section-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label required-field">Nombre del padre</label>
                  <input type="text" name="padre_nombre" id="padre_nombre" class="form-control" value="<?= htmlspecialchars($vals['padre_nombre']) ?>" required>
                  <div class="invalid-feedback">El nombre del padre no puede estar vacío ni contener números.</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label required-field">Ocupación del padre</label>
                  <input type="text" name="padre_ocupacion" id="padre_ocupacion" class="form-control" value="<?= htmlspecialchars($vals['padre_ocupacion']) ?>" required>
                  <div class="invalid-feedback">La ocupación del padre no puede estar vacía.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label required-field">Teléfono del padre</label>
                  <input type="text" name="padre_telefono" id="padre_telefono" class="form-control" value="<?= htmlspecialchars($vals['padre_telefono']) ?>" required>
                  <div class="invalid-feedback">El teléfono del padre solo puede contener números y no estar vacío.</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label required-field">Centro de trabajo del padre</label>
                  <input type="text" name="padre_centro_trabajo" id="padre_centro_trabajo" class="form-control" value="<?= htmlspecialchars($vals['padre_centro_trabajo']) ?>" required>
                  <div class="invalid-feedback">El centro de trabajo del padre no puede estar vacío.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label required-field">Nombre de la madre</label>
                  <input type="text" name="madre_nombre" id="madre_nombre" class="form-control" value="<?= htmlspecialchars($vals['madre_nombre']) ?>" required>
                  <div class="invalid-feedback">El nombre de la madre no puede estar vacío ni contener números.</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label required-field">Ocupación de la madre</label>
                  <input type="text" name="madre_ocupacion" id="madre_ocupacion" class="form-control" value="<?= htmlspecialchars($vals['madre_ocupacion']) ?>" required>
                  <div class="invalid-feedback">La ocupación de la madre no puede estar vacía.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label required-field">Teléfono de la madre</label>
                  <input type="text" name="madre_telefono" id="madre_telefono" class="form-control" value="<?= htmlspecialchars($vals['madre_telefono']) ?>" required>
                  <div class="invalid-feedback">El teléfono de la madre solo puede contener números y no estar vacío.</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label required-field">Centro de trabajo de la madre</label>
                  <input type="text" name="madre_centro_trabajo" id="madre_centro_trabajo" class="form-control" value="<?= htmlspecialchars($vals['madre_centro_trabajo']) ?>" required>
                  <div class="invalid-feedback">El centro de trabajo de la madre no puede estar vacía.</div>
                </div>
              </div>
            </div>
          </div>

          <!-- SECCIÓN 4: Foto (Opcional) -->
          <div class="section-card">
            <div class="section-header">
              <h4><i class="fas fa-camera"></i>Foto del estudiante (Opcional)</h4>
            </div>
            <div class="section-body">
              <div class="row g-3 align-items-center">
                <div class="col-md-6">
                  <label class="form-label">Seleccionar imagen</label>
                  <input type="file" id="foto" accept="image/*" class="form-control">
                  <div class="form-text text-muted"><i class="fas fa-info-circle"></i> Formatos: JPG, PNG, GIF. Tamaño recomendado: 300x400px</div>
                </div>
                <div class="col-md-6">
                  <div class="foto-preview-container">
                    <div id="preview-wrap">
                      <img id="imagen-recorte" class="foto-preview" style="display:none;" alt="Previsualización">
                      <div id="placeholder" class="text-muted">
                        <i class="fas fa-user fa-3x mb-3"></i>
                        <div>Vista previa de la foto</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <input type="hidden" name="cropped" id="cropped">
          
          <!-- Botón de Envío -->
          <div class="text-center mt-4 mb-4">
            <button type="submit" name="matricular" class="btn btn-submit">
              <i class="fas fa-user-plus me-2"></i>Matricular Estudiante
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
<!-- Modal de Confirmación de Matrícula Exitosa -->
<div class="modal fade" id="modalExito" tabindex="-1" aria-labelledby="modalExitoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="modalExitoLabel">
                    <i class="fas fa-check-circle me-2"></i>Matrícula Exitosa
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="fas fa-user-graduate fa-4x text-success"></i>
                </div>
                <h4 class="text-success">¡Estudiante Matriculado Correctamente!</h4>
                <?php if (isset($estudiante_matriculado) && $estudiante_matriculado): ?>
                <div class="mt-3 p-3 bg-light rounded">
                    <p class="mb-1"><strong>Nombre:</strong> <?= htmlspecialchars($estudiante_matriculado['nombre']) ?></p>
                    <p class="mb-1"><strong>Carnet:</strong> <?= htmlspecialchars($estudiante_matriculado['ci']) ?></p>
                    <p class="mb-0"><strong>Especialidad:</strong> <?= htmlspecialchars($estudiante_matriculado['especialidad']) ?></p>
                </div>
                <?php endif; ?>
                <p class="mt-3">El estudiante ha sido registrado exitosamente en el sistema.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                    <i class="fas fa-check me-2"></i>Aceptar
                </button>
                <a href="<?= $base_url ?>/secretaria/estudiantes/matricular" class="btn btn-outline-primary">
                    <i class="fas fa-user-plus me-2"></i>Matricular Otro
                </a>
            </div>
        </div>
    </div>
</div>


  <script src="<?= $base_url ?>/js/bootstrap.bundle.min.js"></script>
  <script src="<?= $base_url ?>/js/cropper.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Cropper y previsualización de imagen
      let cropper;
      const fotoInput = document.getElementById('foto');
      const imagenRecorte = document.getElementById('imagen-recorte');
      const placeholder = document.getElementById('placeholder');
      const croppedInput = document.getElementById('cropped');

      fotoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        if (!file.type.match('image.*')) {
          alert('Por favor, seleccione un archivo de imagen válido.');
          return;
        }
        const reader = new FileReader();
        reader.onload = function(event) {
          imagenRecorte.src = event.target.result;
          imagenRecorte.style.display = 'block';
          if (placeholder) placeholder.style.display = 'none';
          if (cropper) cropper.destroy();
          cropper = new Cropper(imagenRecorte, {
            aspectRatio: 3 / 4,
            viewMode: 1,
            guides: true,
            background: false,
            autoCropArea: 0.8,
            responsive: true,
            checkCrossOrigin: false
          });
        };
        reader.readAsDataURL(file);
      });

      // Al enviar, guardar imagen recortada si existe
      document.getElementById('formMatricula').addEventListener('submit', function(e) {
        if (cropper) {
          const canvas = cropper.getCroppedCanvas({ width: 300, height: 400 });
          if (canvas) {
            croppedInput.value = canvas.toDataURL('image/jpeg', 0.85);
          }
        }
      });
      // Provincias/municipios para el select dinámico
      const provinciasMunicipios = JSON.parse('<?= json_encode($provincias_municipios, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>');
      const provSelect = document.getElementById('provincia');
      const munSelect = document.getElementById('municipio');
      function cargarMunicipios(prev) {
        munSelect.innerHTML = '<option value="">Seleccione municipio</option>';
        const prov = provSelect.value;
        if (!prov) return;
        const list = provinciasMunicipios[prov] || [];
        list.forEach(m => {
          const opt = document.createElement('option'); opt.value = m; opt.textContent = m;
          if (m === prev) opt.selected = true;
          munSelect.appendChild(opt);
        });
      }
      provSelect.addEventListener('change', () => cargarMunicipios(''));
      setTimeout(() => cargarMunicipios(munSelect.getAttribute('data-previo') || ''), 100);

      // Validación personalizada en vivo y al enviar
      const form = document.getElementById('formMatricula');
      const reglas = [
        {id:'nombre', msg:'El nombre no puede estar vacío ni contener números.', fn:v=>!!v && !/\d/.test(v)},
        {id:'apellidos', msg:'El apellido no puede estar vacío ni contener números.', fn:v=>!!v && !/\d/.test(v)},
        {id:'ci', msg:'El carnet debe tener exactamente 11 dígitos numéricos.', fn:v=>/^\d{11}$/.test(v)},
        {id:'fecha_nacimiento', msg:'La fecha de nacimiento es obligatoria y debe ser válida.', fn:v=>!!v},
        {id:'sexo', msg:'Debe seleccionar el sexo.', fn:v=>!!v},
        {id:'especialidad', msg:'Debe seleccionar la especialidad.', fn:v=>!!v},
        {id:'telefono', msg:'El teléfono solo puede contener números y no estar vacío.', fn:v=>!!v && /^\d+$/.test(v)},
        {id:'calle', msg:'La calle o finca no puede estar vacía.', fn:v=>!!v},
        {id:'numero', msg:'El número no puede estar vacío.', fn:v=>!!v},
        {id:'entrecalles', msg:'Las entrecalles no pueden estar vacías.', fn:v=>!!v},
        {id:'barrio', msg:'El barrio no puede estar vacío.', fn:v=>!!v},
        {id:'padre_nombre', msg:'El nombre del padre no puede estar vacío ni contener números.', fn:v=>!!v && !/\d/.test(v)},
        {id:'padre_ocupacion', msg:'La ocupación del padre no puede estar vacía.', fn:v=>!!v},
        {id:'padre_telefono', msg:'El teléfono del padre solo puede contener números y no estar vacío.', fn:v=>!!v && /^\d+$/.test(v)},
        {id:'padre_centro_trabajo', msg:'El centro de trabajo del padre no puede estar vacío.', fn:v=>!!v},
        {id:'madre_nombre', msg:'El nombre de la madre no puede estar vacío ni contener números.', fn:v=>!!v && !/\d/.test(v)},
        {id:'madre_ocupacion', msg:'La ocupación de la madre no puede estar vacía.', fn:v=>!!v},
        {id:'madre_telefono', msg:'El teléfono de la madre solo puede contener números y no estar vacío.', fn:v=>!!v && /^\d+$/.test(v)},
        {id:'madre_centro_trabajo', msg:'El centro de trabajo de la madre no puede estar vacío.', fn:v=>!!v}
      ];
      reglas.forEach(regla => {
        const el = document.getElementById(regla.id);
        if (!el) return;
        const feedback = el.parentElement.querySelector('.invalid-feedback');
        el.addEventListener('input', function() {
          const valor = el.value.trim();
          if (regla.fn(valor)) {
            el.classList.remove('is-invalid');
            el.classList.add('is-valid');
            if (feedback) feedback.style.display = 'none';
          } else {
            el.classList.remove('is-valid');
            el.classList.add('is-invalid');
            if (feedback) feedback.style.display = 'block';
          }
        });
        el.dispatchEvent(new Event('input'));
      });
      form.addEventListener('submit', function(e) {
        let errores = [];
        reglas.forEach(regla => {
          const el = document.getElementById(regla.id);
          if (!el) return;
          const valor = el.value.trim();
          if (!regla.fn(valor)) {
            el.classList.add('is-invalid');
            errores.push(regla.msg);
          } else {
            el.classList.remove('is-invalid');
          }
        });
        if (errores.length > 0) {
          e.preventDefault();
          alert('Por favor corrija los siguientes errores:\n\n' + errores.join('\n'));
        }
      });
    });
  </script>

  <?php if (!empty($matricula_exitosa)): ?>
    <script>
      document.addEventListener('DOMContentLoaded', function(){
        const modalExito = new bootstrap.Modal(document.getElementById('modalExito'));
        modalExito.show();
      });
    </script>
  <?php endif; ?>
</body>
</html>