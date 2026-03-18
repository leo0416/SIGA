<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Instalación - SIGA</title>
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
        }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .install-container {
            max-width: 600px;
            margin: 0 auto;
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            padding: 2rem;
        }
        .install-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .install-header h2 {
            color: var(--primary-color);
            font-weight: 600;
        }
        .install-header img {
            max-width: 150px;
            margin-bottom: 1rem;
        }
        .btn-install {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            width: 100%;
        }
        .btn-install:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(52,152,219,0.4);
        }
        .option-card {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .option-card:hover {
            border-color: var(--accent-color);
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .option-card.active {
            border-color: var(--accent-color);
            background: rgba(26,188,156,0.05);
        }
        .hidden {
            display: none;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 0.75rem;
        }
        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.2rem rgba(26,188,156,0.25);
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="install-header">
            <img src="<?= $base_url ?>/img/logo.jpg" alt="Logo SIGA" class="img-fluid rounded" style="max-width: 200px;">
            <h2>Instalación del Sistema</h2>
            <p class="text-muted">No se detectó una base de datos. Complete la instalación.</p>
        </div>

        <?php if (isset($error) && $error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if (isset($mensaje) && $mensaje): ?>
            <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <div class="option-card" id="option-create" onclick="selectOption('create')">
            <h5><i class="fas fa-database me-2"></i>Crear base de datos nueva</h5>
            <p class="text-muted small">Crea una base de datos vacía con la estructura necesaria y un usuario administrador.</p>
        </div>

        <div class="option-card" id="option-import" onclick="selectOption('import')">
            <h5><i class="fas fa-file-import me-2"></i>Importar archivo SQL</h5>
            <p class="text-muted small">Importa una base de datos existente desde un archivo .sql. Se validará la estructura.</p>
        </div>

        <!-- Formulario para crear -->
        <form method="POST" action="<?= $base_url ?>/install/create" id="form-create" class="hidden">
            <h5 class="mt-3">Datos del administrador</h5>
            <div class="form-group">
                <label>Usuario</label>
                <input type="text" name="username" class="form-control" value="admin" required>
            </div>
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" class="form-control" required minlength="6">
            </div>
            <div class="form-group">
                <label>Confirmar contraseña</label>
                <input type="password" name="confirm_password" class="form-control" required minlength="6">
            </div>
            <button type="submit" class="btn btn-install">Crear base de datos</button>
        </form>

        <!-- Formulario para importar -->
        <form method="POST" action="<?= $base_url ?>/install/import" enctype="multipart/form-data" id="form-import" class="hidden">
            <div class="form-group mt-3">
                <label for="sql_file">Seleccione archivo SQL</label>
                <input type="file" name="sql_file" id="sql_file" class="form-control" accept=".sql" required>
                <small class="text-muted">Asegúrese de que el archivo contenga la estructura completa del sistema.</small>
            </div>
            <button type="submit" class="btn btn-install">Importar base de datos</button>
        </form>
    </div>

    <script>
        function selectOption(option) {
            document.getElementById('option-create').classList.remove('active');
            document.getElementById('option-import').classList.remove('active');
            document.getElementById('form-create').classList.add('hidden');
            document.getElementById('form-import').classList.add('hidden');

            if (option === 'create') {
                document.getElementById('option-create').classList.add('active');
                document.getElementById('form-create').classList.remove('hidden');
            } else {
                document.getElementById('option-import').classList.add('active');
                document.getElementById('form-import').classList.remove('hidden');
            }
        }

        // Por defecto, mostrar la opción de crear
        selectOption('create');
    </script>
</body>
</html>