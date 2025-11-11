<?php
// Vista: editar matrícula (secretaria)
$errores = $errores ?? [];
$mensajes = $mensajes ?? [];
$vals = $vals ?? [];
$rutaFoto = $rutaFoto ?? null;
$provincias_municipios = $provincias_municipios ?? [];
$especialidades_habilitadas = $especialidades_habilitadas ?? [];
$csrf_token = $csrf_token ?? '';
$estudiante_id = $estudiante_id ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Editar estudiante</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="<?= BASE_URL ?>/img/favicon/favicon-96x96.png" sizes="96x96" />
  <link href="<?= BASE_URL ?>/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/font-awesome/css/all.min.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/cropper.min.css">
  <style>
    /* Minimal styles copied from template for coherence */
    :root { --primary-color:#2c3e50; --secondary-color:#3498db; --success-color:#28a745; }
    body { background: linear-gradient(135deg,#667eea 0%,#764ba2 100%); font-family: Arial, sans-serif; }
    .main-container { max-width:1200px; margin:20px auto; }
    .card-main { background:white; border-radius:12px; padding:0; overflow:hidden; }
    .card-header-custom { background: linear-gradient(135deg,var(--primary-color),var(--secondary-color)); color:white; padding:24px; }
    .section-card { padding:16px; border-top:1px solid #eee; }
    .foto-preview { width:160px; height:220px; object-fit:cover; }
  </style>
</head>
<body>
  <?php require dirname(__DIR__,2) . '/layouts/menu_secretaria.php'; ?>
  <div class="main-container">
    <a href="<?= BASE_URL ?>/secretaria/estudiantes/perfil/<?= $estudiante_id ?>" class="btn btn-secondary mb-3">&larr; Volver al perfil</a>

    <?php if (!empty($errores)): ?>
      <div class="alert alert-danger">
        <ul>
          <?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if (!empty($mensajes)): ?>
      <?php foreach ($mensajes as $m): ?>
        <div class="alert alert-success"><?= htmlspecialchars($m) ?></div>
      <?php endforeach; ?>
    <?php endif; ?>

    <div class="card-main">
      <div class="card-header-custom">
        <h2>Editar Estudiante</h2>
        <div class="subtitle">Actualiza los datos del estudiante</div>
      </div>

      <form method="POST" id="formEditar" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
        <input type="hidden" name="estudiante_id" value="<?= $estudiante_id ?>">
        <div class="section-card">
          <h4>Datos del estudiante</h4>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre</label>
              <input type="text" name="nombre" id="nombre" class="form-control" value="<?= htmlspecialchars($vals['nombre'] ?? '') ?>" required pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$" data-valor-original="<?= htmlspecialchars($vals['nombre'] ?? '') ?>">
              <div class="invalid-feedback">Solo texto, sin números. Obligatorio.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Apellidos</label>
              <input type="text" name="apellidos" id="apellidos" class="form-control" value="<?= htmlspecialchars($vals['apellidos'] ?? '') ?>" required pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$" data-valor-original="<?= htmlspecialchars($vals['apellidos'] ?? '') ?>">
              <div class="invalid-feedback">Solo texto, sin números. Obligatorio.</div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Carnet de identidad</label>
              <input type="text" name="ci" id="ci" class="form-control" maxlength="11" minlength="11" value="<?= htmlspecialchars($vals['ci'] ?? '') ?>" required pattern="^\d{11}$" data-valor-original="<?= htmlspecialchars($vals['ci'] ?? '') ?>">
              <div class="invalid-feedback">Solo números, exactamente 11 dígitos.</div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha de nacimiento</label>
              <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control" value="<?= htmlspecialchars($vals['fecha_nacimiento'] ?? '') ?>" required data-valor-original="<?= htmlspecialchars($vals['fecha_nacimiento'] ?? '') ?>">
              <div class="invalid-feedback">Fecha válida obligatoria.</div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Sexo</label>
              <select name="sexo" id="sexo" class="form-select" required data-valor-original="<?= htmlspecialchars($vals['sexo'] ?? '') ?>">
                <option value="">Seleccione</option>
                <option value="Femenino" <?= ($vals['sexo'] ?? '') === 'Femenino' ? 'selected' : '' ?>>Femenino</option>
                <option value="Masculino" <?= ($vals['sexo'] ?? '') === 'Masculino' ? 'selected' : '' ?>>Masculino</option>
              </select>
              <div class="invalid-feedback">Debe seleccionar sexo.</div>
            </div>
            <div class="col-md-12">
              <label class="form-label">Teléfono</label>
              <input type="text" name="telefono" id="telefono" class="form-control" value="<?= htmlspecialchars($vals['telefono'] ?? '') ?>" required pattern="^\d+$" data-valor-original="<?= htmlspecialchars($vals['telefono'] ?? '') ?>">
              <div class="invalid-feedback">Solo números. Obligatorio.</div>
            </div>
          </div>
        </div>

        <div class="section-card">
          <h4>Dirección</h4>
          <div class="row g-3">
            <div class="col-md-6"><label>Calle</label><input type="text" name="calle" id="calle" class="form-control" value="<?= htmlspecialchars($vals['calle'] ?? '') ?>" required data-valor-original="<?= htmlspecialchars($vals['calle'] ?? '') ?>"></div>
            <div class="col-md-2"><label>No.</label><input type="text" name="numero" id="numero" class="form-control" value="<?= htmlspecialchars($vals['numero'] ?? '') ?>" required data-valor-original="<?= htmlspecialchars($vals['numero'] ?? '') ?>"></div>
            <div class="col-md-4"><label>Entrecalles</label><input type="text" name="entrecalles" id="entrecalles" class="form-control" value="<?= htmlspecialchars($vals['entrecalles'] ?? '') ?>" required data-valor-original="<?= htmlspecialchars($vals['entrecalles'] ?? '') ?>"></div>
            <div class="col-md-4"><label>Barrio</label><input type="text" name="barrio" id="barrio" class="form-control" value="<?= htmlspecialchars($vals['barrio'] ?? '') ?>" required data-valor-original="<?= htmlspecialchars($vals['barrio'] ?? '') ?>"></div>
            <div class="col-md-4"><label>Provincia</label>
              <select name="provincia" id="provincia" class="form-select" required data-valor-original="<?= htmlspecialchars($vals['provincia'] ?? '') ?>">
                <option value="">Seleccione provincia</option>
                <?php foreach (array_keys($provincias_municipios) as $prov): ?>
                  <option value="<?= htmlspecialchars($prov) ?>" <?= ($vals['provincia'] ?? '') === $prov ? 'selected' : '' ?>><?= htmlspecialchars($prov) ?></option>
                <?php endforeach; ?>
              </select>
              <div class="invalid-feedback">Debe seleccionar provincia.</div>
            </div>
            <div class="col-md-4"><label>Municipio</label>
              <select name="municipio" id="municipio" class="form-select" required data-previo="<?= htmlspecialchars($vals['municipio'] ?? '') ?>" data-valor-original="<?= htmlspecialchars($vals['municipio'] ?? '') ?>">
                <option value="">Primero seleccione provincia</option>
              </select>
              <div class="invalid-feedback">Debe seleccionar municipio.</div>
            </div>
          </div>
        </div>

        <div class="section-card">
          <h4>Datos de los padres</h4>
          <div class="row g-3">
            <div class="col-md-6"><label>Nombre del padre</label><input type="text" name="padre_nombre" id="padre_nombre" class="form-control" value="<?= htmlspecialchars($vals['padre_nombre'] ?? '') ?>" required pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$" data-valor-original="<?= htmlspecialchars($vals['padre_nombre'] ?? '') ?>"><div class="invalid-feedback">Solo texto, sin números. Obligatorio.</div></div>
            <div class="col-md-6"><label>Ocupación del padre</label><input type="text" name="padre_ocupacion" id="padre_ocupacion" class="form-control" value="<?= htmlspecialchars($vals['padre_ocupacion'] ?? '') ?>" required data-valor-original="<?= htmlspecialchars($vals['padre_ocupacion'] ?? '') ?>"></div>
            <div class="col-md-6"><label>Teléfono del padre</label><input type="text" name="padre_telefono" id="padre_telefono" class="form-control" value="<?= htmlspecialchars($vals['padre_telefono'] ?? '') ?>" required pattern="^\d+$" data-valor-original="<?= htmlspecialchars($vals['padre_telefono'] ?? '') ?>"><div class="invalid-feedback">Solo números. Obligatorio.</div></div>
            <div class="col-md-6"><label>Centro de trabajo del padre</label><input type="text" name="padre_centro_trabajo" id="padre_centro_trabajo" class="form-control" value="<?= htmlspecialchars($vals['padre_centro_trabajo'] ?? '') ?>" required data-valor-original="<?= htmlspecialchars($vals['padre_centro_trabajo'] ?? '') ?>"></div>

            <div class="col-md-6"><label>Nombre de la madre</label><input type="text" name="madre_nombre" id="madre_nombre" class="form-control" value="<?= htmlspecialchars($vals['madre_nombre'] ?? '') ?>" required pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$" data-valor-original="<?= htmlspecialchars($vals['madre_nombre'] ?? '') ?>"><div class="invalid-feedback">Solo texto, sin números. Obligatorio.</div></div>
            <div class="col-md-6"><label>Ocupación de la madre</label><input type="text" name="madre_ocupacion" id="madre_ocupacion" class="form-control" value="<?= htmlspecialchars($vals['madre_ocupacion'] ?? '') ?>" required data-valor-original="<?= htmlspecialchars($vals['madre_ocupacion'] ?? '') ?>"></div>
            <div class="col-md-6"><label>Teléfono de la madre</label><input type="text" name="madre_telefono" id="madre_telefono" class="form-control" value="<?= htmlspecialchars($vals['madre_telefono'] ?? '') ?>" required pattern="^\d+$" data-valor-original="<?= htmlspecialchars($vals['madre_telefono'] ?? '') ?>"><div class="invalid-feedback">Solo números. Obligatorio.</div></div>
            <div class="col-md-6"><label>Centro de trabajo de la madre</label><input type="text" name="madre_centro_trabajo" id="madre_centro_trabajo" class="form-control" value="<?= htmlspecialchars($vals['madre_centro_trabajo'] ?? '') ?>" required data-valor-original="<?= htmlspecialchars($vals['madre_centro_trabajo'] ?? '') ?>"></div>
          </div>
        </div>

        <div class="section-card">
          <h4>Foto (Opcional)</h4>
          <div class="row g-3">
            <!-- Foto actual -->
            <div class="col-md-6">
              <div class="card h-100">
                <div class="card-header bg-light">
                  <h6 class="mb-0"><i class="fas fa-image me-2"></i>Foto Actual</h6>
                </div>
                <div class="card-body text-center">
                  <?php if ($estudiante_id): ?>
                    <img src="<?= BASE_URL ?>/secretaria/estudiantes/foto/<?= $estudiante_id ?>" 
                         class="foto-preview mb-2" 
                         alt="Foto actual"
                         style="border: 2px solid #dee2e6; border-radius: 8px;">
                    <div class="text-muted small">Foto actual del estudiante</div>
                  <?php else: ?>
                    <div class="text-muted py-4">
                      <i class="fas fa-user fa-3x mb-3"></i>
                      <div>No hay foto cargada</div>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <!-- Nueva foto -->
            <div class="col-md-6">
              <div class="card h-100">
                <div class="card-header bg-light">
                  <h6 class="mb-0"><i class="fas fa-camera me-2"></i>Nueva Foto</h6>
                </div>
                <div class="card-body">
                  <div class="mb-3">
                    <label class="form-label">Seleccionar imagen</label>
                    <input type="file" id="foto" accept="image/*" class="form-control">
                    <small class="text-muted d-block mt-1">
                      <i class="fas fa-info-circle me-1"></i>Formato recomendado: 300x400
                    </small>
                  </div>
                  <div class="foto-preview-container text-center">
                    <img id="imagen-recorte" class="foto-preview" 
                         style="display:none; border: 2px solid #dee2e6; border-radius: 8px;" 
                         alt="Previsualización">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <input type="hidden" name="cropped" id="cropped">
        <div class="text-center p-3">
          <button type="button" id="btnActualizar" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#confirmModal">Actualizar Datos</button>
        </div>

        <!-- Modal confirm -->
        <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Confirmar Actualización</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="alert alert-info">
                  <h6><i class="fas fa-info-circle me-2"></i>Al confirmar, se actualizarán los datos del estudiante en la base de datos.</h6>
                  <ul>
                    <li>Se modificarán los datos de dirección si fueron cambiados</li>
                    <li>Se actualizarán los datos de los padres si fueron modificados</li>
                    <li>Se guardará la nueva foto si fue seleccionada</li>
                    <li>Se registrará la operación en el log del sistema</li>
                  </ul>
                </div>
                
                <div class="alert alert-warning mt-3">
                  <h6><i class="fas fa-exclamation-triangle me-2"></i>Importante:</h6>
                  <ul class="mb-0">
                    <li>Esta acción es reversible pero requiere intervención manual</li>
                    <li>Los cambios se reflejarán inmediatamente en el sistema</li>
                    <li>Verifique que todos los datos sean correctos antes de confirmar</li>
                  </ul>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" name="actualizar" class="btn btn-success">Sí, actualizar</button>
              </div>
            </div>
          </div>
        </div>

      </form>
    </div>
  </div>
  <script src="<?= BASE_URL ?>/js/bootstrap.bundle.min.js"></script>
  <script src="<?= BASE_URL ?>/js/cropper.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
  const provinciasMunicipios = <?php echo json_encode($provincias_municipios); ?>;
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

      // Validación en vivo
      const form = document.getElementById('formEditar');
      const campos = form.querySelectorAll('input, select');
      campos.forEach(input => {
        input.addEventListener('input', function() {
          if (input.checkValidity()) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
          } else {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
          }
        });
        input.dispatchEvent(new Event('input'));
      });

      // Mapeo de nombres amigables para el usuario
      const nombresAmigables = {
        nombre: 'Nombre',
        apellidos: 'Apellidos',
        ci: 'Carnet de identidad',
        fecha_nacimiento: 'Fecha de nacimiento',
        sexo: 'Sexo',
        telefono: 'Teléfono',
        calle: 'Calle',
        numero: 'Número',
        entrecalles: 'Entrecalles',
        barrio: 'Barrio',
        provincia: 'Provincia',
        municipio: 'Municipio',
        padre_nombre: 'Nombre del padre',
        padre_ocupacion: 'Ocupación del padre',
        padre_telefono: 'Teléfono del padre',
        padre_centro_trabajo: 'Centro de trabajo del padre',
        madre_nombre: 'Nombre de la madre',
        madre_ocupacion: 'Ocupación de la madre',
        madre_telefono: 'Teléfono de la madre',
        madre_centro_trabajo: 'Centro de trabajo de la madre',
        foto: 'Foto del estudiante'
      };

      // Imagen: previsualizar y preparar base64 en #cropped
      (function setupFotoPreview(){
        const fotoInput = document.getElementById('foto');
        const previewImg = document.getElementById('imagen-recorte');
        const croppedInput = document.getElementById('cropped');
        const container = document.querySelector('.foto-preview-container');
        let cropper = null;

        if (!fotoInput || !previewImg || !croppedInput || !container) return;

        fotoInput.addEventListener('change', function(){
          const file = this.files && this.files[0];
          if (!file) return;
          if (!file.type.startsWith('image/')) {
            alert('Por favor seleccione un archivo de imagen válido.');
            return;
          }

          const reader = new FileReader();
          reader.onload = function(e) {
            // Destruir el cropper anterior si existe
            if (cropper) {
              cropper.destroy();
            }

            // Ocultar la imagen actual si existe
            const currentImg = container.querySelector('img.foto-preview:not(#imagen-recorte)');
            if (currentImg) {
              currentImg.style.display = 'none';
            }
            
            // Ocultar el placeholder si existe
            const placeholder = container.querySelector('.text-muted');
            if (placeholder) {
              placeholder.style.display = 'none';
            }

            // Mostrar la imagen de previsualización
            previewImg.src = e.target.result;
            previewImg.style.display = 'block';

            // Inicializar Cropper.js
            cropper = new Cropper(previewImg, {
              aspectRatio: 3/4,
              viewMode: 1,
              dragMode: 'move',
              autoCropArea: 1,
              restore: false,
              guides: true,
              center: true,
              highlight: false,
              cropBoxMovable: true,
              cropBoxResizable: true,
              toggleDragModeOnDblclick: false,
              ready: function() {
                // Cuando el cropper está listo, actualizar el input hidden
                const canvas = cropper.getCroppedCanvas({
                  width: 300,
                  height: 400
                });
                croppedInput.value = canvas.toDataURL('image/jpeg', 0.85);
              },
              crop: function() {
                // Cada vez que se modifica el recorte, actualizar el input hidden
                const canvas = cropper.getCroppedCanvas({
                  width: 300,
                  height: 400
                });
                croppedInput.value = canvas.toDataURL('image/jpeg', 0.85);
              }
            });
          };
          reader.readAsDataURL(file);
        });
      })();

      // Modal: detectar campos modificados
      function detectarCamposModificados() {
        const camposModificados = [];
        campos.forEach(input => {
          const nombre = input.name;
          if (!nombre || camposOcultos.includes(nombre)) return;
          const valorOriginal = input.getAttribute('data-valor-original') || '';
          const valorActual = input.value;
          if (input.tagName === 'SELECT') {
            if (valorActual !== valorOriginal) camposModificados.push(nombre);
          } else if (valorActual.trim() !== valorOriginal.trim()) {
            camposModificados.push(nombre);
          }
        });
        // Foto
        const fotoInput = document.getElementById('foto');
        const croppedInput = document.getElementById('cropped');
        if (fotoInput && fotoInput.files.length > 0) camposModificados.push('foto');
        else if (croppedInput && croppedInput.value) camposModificados.push('foto');
        return camposModificados;
      }
      document.getElementById('btnActualizar').addEventListener('click', function(e) {
        // Validar todo el formulario
        let valido = true;
        campos.forEach(input => {
          if (!input.checkValidity()) {
            input.classList.add('is-invalid');
            valido = false;
          }
        });
        if (!valido) {
          e.preventDefault();
          return;
        }
        // Solo validación, no mostrar lista de campos modificados
      });
    });
  </script>
</body>
</html>
