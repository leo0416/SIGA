<?php
// Inicializar variables si no existen
$showDisabledNotice = $showDisabledNotice ?? false;
$error = $error ?? '';
$mensaje = $mensaje ?? '';
$mensajeLogout = $mensajeLogout ?? '';
$tipoMensaje = $tipoMensaje ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - SIGA</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            overflow: hidden;
            margin: 0;
        }
        
        /* Partículas que siguen el mouse */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .particle {
            position: absolute;
            width: 6px;
            height: 6px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            pointer-events: none;
            transition: transform 0.3s ease-out;
            animation: float 4s infinite ease-in-out;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-10px) scale(1.1); }
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            padding: 2.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: slideUp 0.8s ease-out;
            position: relative;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .login-logo {
            max-width: 370px;
            width: 100%;
            margin-bottom: 2rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            transition: all 0.5s ease;
            cursor: pointer;
        }
        
        .login-logo:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.3);
        }
        
        .form-control {
            border-radius: 12px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.2rem rgba(26, 188, 156, 0.2);
            transform: translateY(-2px);
        }
        
        .input-group {
            transition: all 0.3s ease;
        }
        
        .input-group:focus-within {
            transform: translateY(-2px);
        }
        
        .input-group-text {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: 2px solid #e9ecef;
            border-right: none;
            color: white;
            transition: all 0.3s ease;
        }
        
        .password-toggle {
            cursor: pointer;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: 2px solid #e9ecef;
            border-left: none;
            color: white;
            transition: all 0.3s ease;
        }
        
        .password-toggle:hover {
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
        }
        
        .btn-login {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.4s ease;
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn-login:hover::before {
            left: 100%;
        }
        
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(52, 152, 219, 0.4);
        }
        
        .alert-custom {
            border-radius: 12px;
            border: none;
            padding: 0.75rem 1rem;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .info-text {
            transition: all 0.3s ease;
        }
        
        .info-text:hover {
            color: var(--accent-color) !important;
        }
        
        .btn-loading {
            position: relative;
            color: transparent;
        }
        
        .btn-loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Modal de Logout */
        .logout-modal .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }

        .logout-modal .modal-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-bottom: none;
            padding: 2rem;
            text-align: center;
        }

        .logout-modal .modal-title {
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .logout-modal .modal-body {
            padding: 2.5rem 2rem;
            text-align: center;
        }

        .logout-modal .modal-footer {
            border-top: none;
            padding: 1.5rem 2rem 2rem;
            justify-content: center;
        }

        .logout-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            color: var(--accent-color);
            animation: bounce 2s infinite;
        }

        .logout-message {
            font-size: 1.2rem;
            color: var(--dark-color);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .btn-modal {
            border-radius: 12px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            min-width: 120px;
        }

        .btn-modal-primary {
            background: linear-gradient(135deg, var(--accent-color), #16a085);
            color: white;
        }

        .btn-modal-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26, 188, 156, 0.4);
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>
<body>
    <!-- Partículas interactivas -->
    <div class="particles" id="particles"></div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="login-container">
                    <!-- Header -->
                    <div class="login-header">
                        <img src="<?php echo $base_url; ?>/img/logo.jpg" alt="Logo SIGA" class="login-logo" id="logo">
                    </div>

                    <!-- Mensajes -->
                    <?php if ($mensaje): ?>
                        <div class="alert alert-warning alert-custom text-center">
                            <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($mensaje) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Formulario de Login -->
                    <form method="post" action="<?php echo $base_url; ?>/login" id="loginForm">
                        <div class="mb-4">
                            <label class="form-label">Usuario</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input type="text" class="form-control" name="user" placeholder="Ingrese su usuario" required id="username">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" class="form-control" name="pass" id="password" placeholder="Ingrese su contraseña" required>
                                <span class="input-group-text password-toggle" onclick="togglePassword()">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </span>
                            </div>
                        </div>
                        
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-login text-white" id="loginBtn">
                                <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                            </button>
                        </div>
                    </form>
                    
                    <!-- Información adicional -->
                    <div class="text-center mt-4">
                        <small class="text-muted info-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Sistema diseñado para la gestión académica integral
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Logout -->
    <div class="modal fade logout-modal" id="logoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content fade-in">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-check-circle me-2"></i>¡Hasta Pronto!
                    </h5>
                </div>
                <div class="modal-body">
                    <div class="logout-icon">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <p class="logout-message" id="logoutMessage">
                        Sesión cerrada correctamente
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-modal btn-modal-primary" data-bs-dismiss="modal">
                        <i class="fas fa-check me-2"></i>Entendido
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="<?php echo $base_url; ?>/js/bootstrap.bundle.min.js"></script>
    <script>
        // Crear partículas interactivas
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 20;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                
                // Posición aleatoria
                const posX = Math.random() * 100;
                const posY = Math.random() * 100;
                const delay = Math.random() * 5;
                const duration = Math.random() * 3 + 2;
                
                particle.style.left = `${posX}%`;
                particle.style.top = `${posY}%`;
                particle.style.animationDelay = `${delay}s`;
                particle.style.animationDuration = `${duration}s`;
                
                particlesContainer.appendChild(particle);
            }
        }
        
        // Efecto de partículas que se alejan del mouse
        function setupParticleInteraction() {
            const particles = document.querySelectorAll('.particle');
            const mouse = { x: 0, y: 0 };
            
            // Actualizar posición del mouse
            document.addEventListener('mousemove', (e) => {
                mouse.x = e.clientX;
                mouse.y = e.clientY;
                
                particles.forEach(particle => {
                    const rect = particle.getBoundingClientRect();
                    const particleX = rect.left + rect.width / 2;
                    const particleY = rect.top + rect.height / 2;
                    
                    // Calcular distancia entre mouse y partícula
                    const distance = Math.sqrt(
                        Math.pow(mouse.x - particleX, 2) + 
                        Math.pow(mouse.y - particleY, 2)
                    );
                    
                    // Si el mouse está cerca (100px), alejar la partícula
                    if (distance < 100) {
                        const angle = Math.atan2(particleY - mouse.y, particleX - mouse.x);
                        const force = (100 - distance) / 100 * 30; // Máximo 30px de fuerza
                        
                        const moveX = Math.cos(angle) * force;
                        const moveY = Math.sin(angle) * force;
                        
                        particle.style.transform = `translate(${moveX}px, ${moveY}px)`;
                    } else {
                        // Volver suavemente a la posición original
                        particle.style.transform = 'translate(0, 0)';
                    }
                });
            });
        }
        
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
        
        // Efecto de carga al enviar el formulario
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const loginBtn = document.getElementById('loginBtn');
            loginBtn.classList.add('btn-loading');
            loginBtn.disabled = true;
            
            setTimeout(() => {
                loginBtn.classList.remove('btn-loading');
                loginBtn.disabled = false;
            }, 2000);
        });
        
        // Efecto especial al hacer clic en el logo
        document.getElementById('logo').addEventListener('click', function() {
            this.style.transform = 'scale(1.1)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 300);
        });
        
        // Efecto de focus mejorado para inputs
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // Mostrar modal de logout si hay mensaje
        function showLogoutModal(message) {
            if (message) {
                document.getElementById('logoutMessage').textContent = message;
                const modal = new bootstrap.Modal(document.getElementById('logoutModal'));
                modal.show();
            }
        }
        
        // Inicializar
document.addEventListener('DOMContentLoaded', function() {
    createParticles();
    setupParticleInteraction();
    
    <?php if (!empty($mensajeLogout)): ?>
        // Mostrar modal instantáneamente
        showLogoutModal('<?= $mensajeLogout ?>');
    <?php endif; ?>
});
    </script>
</body>
</html>