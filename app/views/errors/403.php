<?php
// Inicializar variables
$requested_url = $requested_url ?? $_SERVER['REQUEST_URI'] ?? 'Desconocido';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso Denegado - SIGA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?php echo BASE_URL; ?>/img/favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="<?php echo BASE_URL; ?>/img/favicon/favicon.svg" />
    <link rel="shortcut icon" href="<?php echo BASE_URL; ?>/img/favicon/favicon.ico" />
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/font-awesome/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin: 0;
            overflow: hidden;
        }
        
        .centered-content {
            text-align: center;
            animation: fadeIn 1s ease-in;
        }
        
        .character-container {
            position: relative;
            width: 250px;
            height: 250px;
            margin: 0 auto 2rem;
        }
        
        .character {
            position: relative;
            width: 150px;
            height: 200px;
            margin: 0 auto;
        }
        
        .character-head {
            width: 100px;
            height: 100px;
            background: #ffcc5c;
            border-radius: 50%;
            margin: 0 auto;
            position: relative;
            z-index: 2;
            box-shadow: 0 4px 0 rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .character-face {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
        }
        
        .character-eyes {
            position: absolute;
            width: 70px;
            top: 35px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            justify-content: space-between;
        }
        
        .character-eye {
            width: 15px;
            height: 15px;
            background: #333;
            border-radius: 50%;
            position: relative;
        }
        
        .character-eye::after {
            content: '';
            position: absolute;
            width: 6px;
            height: 6px;
            background: white;
            border-radius: 50%;
            top: 3px;
            left: 3px;
        }
        
        .character-mouth {
            position: absolute;
            width: 40px;
            height: 15px;
            background: #333;
            border-radius: 0 0 20px 20px;
            bottom: 25px;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .character-body {
            width: 80px;
            height: 90px;
            background: #3498db;
            border-radius: 40px 40px 15px 15px;
            margin: -15px auto 0;
            position: relative;
            z-index: 1;
            box-shadow: 0 4px 0 rgba(0,0,0,0.1);
        }
        
        .character-arm {
            position: absolute;
            width: 25px;
            height: 70px;
            background: #ffcc5c;
            border-radius: 12px;
            top: 95px;
            z-index: 0;
        }
        
        .character-arm.left {
            left: 20px;
            transform: rotate(-30deg);
            transform-origin: top center;
        }
        
        .character-arm.right {
            right: 20px;
            transform: rotate(30deg);
            transform-origin: top center;
        }
        
        .character-leg {
            position: absolute;
            width: 25px;
            height: 60px;
            background: #2980b9;
            border-radius: 12px;
            bottom: 0;
            z-index: 0;
        }
        
        .character-leg.left {
            left: 30px;
        }
        
        .character-leg.right {
            right: 30px;
        }
        
        .no-access-sign {
            position: absolute;
            width: 90px;
            height: 90px;
            background: #e74c3c;
            border-radius: 50%;
            top: 50px;
            right: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 45px;
            font-weight: bold;
            box-shadow: 0 4px 0 rgba(0,0,0,0.2);
            animation: shake 2s infinite;
            z-index: 3;
        }
        
        .speech-bubble {
            position: absolute;
            background: white;
            border-radius: 20px;
            padding: 15px 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            top: -40px;
            right: 110px;
            width: 180px;
            text-align: center;
            font-weight: bold;
            color: #e74c3c;
            opacity: 0;
            transform: translateY(10px);
            animation: fadeInUp 0.5s 0.5s forwards;
            font-size: 14px;
        }
        
        .speech-bubble::after {
            content: '';
            position: absolute;
            top: 50%;
            right: -10px;
            border-width: 10px 0 10px 10px;
            border-style: solid;
            border-color: transparent transparent transparent white;
            transform: translateY(-50%);
        }
        
        .error-message {
            color: white;
            text-align: center;
            margin-top: 1rem;
        }
        
        .error-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .error-subtitle {
            font-size: 1.5rem;
            opacity: 0.9;
            font-weight: 300;
        }
        
        @keyframes shake {
            0%, 100% { transform: rotate(0deg); }
            10%, 30%, 50%, 70%, 90% { transform: rotate(-5deg); }
            20%, 40%, 60%, 80% { transform: rotate(5deg); }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @media (max-width: 768px) {
            .character-container {
                width: 200px;
                height: 200px;
            }
            
            .character {
                transform: scale(0.8);
            }
            
            .speech-bubble {
                right: 90px;
                width: 150px;
                font-size: 12px;
                top: -30px;
            }
            
            .error-title {
                font-size: 2.5rem;
            }
            
            .error-subtitle {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="centered-content">
        <div class="character-container">
            <div class="character">
                <div class="character-head">
                    <div class="character-face">
                        <div class="character-eyes">
                            <div class="character-eye"></div>
                            <div class="character-eye"></div>
                        </div>
                        <div class="character-mouth"></div>
                    </div>
                </div>
                <div class="character-body"></div>
                <div class="character-arm left"></div>
                <div class="character-arm right"></div>
                <div class="character-leg left"></div>
                <div class="character-leg right"></div>
            </div>
            <div class="no-access-sign">
                <i class="fas fa-ban"></i>
            </div>
            <div class="speech-bubble">
                ¡No tengo acceso a este recurso!
            </div>
        </div>
        
        <div class="error-message">
            <h1 class="error-title">Prohibido (Forbidden)</h1>
            <p class="error-subtitle">Error 403</p>
        </div>
    </div>

    <script>
        // Animación adicional para el personaje
        document.addEventListener('DOMContentLoaded', function() {
            const character = document.querySelector('.character');
            const arms = document.querySelectorAll('.character-arm');
            const eyes = document.querySelectorAll('.character-eye');
            
            // Animación de brazos al cargar la página
            setTimeout(() => {
                arms.forEach(arm => {
                    arm.style.transition = 'transform 0.5s ease';
                    if (arm.classList.contains('left')) {
                        arm.style.transform = 'rotate(-45deg)';
                    } else {
                        arm.style.transform = 'rotate(45deg)';
                    }
                });
            }, 1000);
            
            // Restaurar posición de brazos
            setTimeout(() => {
                arms.forEach(arm => {
                    if (arm.classList.contains('left')) {
                        arm.style.transform = 'rotate(-30deg)';
                    } else {
                        arm.style.transform = 'rotate(30deg)';
                    }
                });
            }, 2000);
            
            // Efecto de parpadeo en los ojos
            setInterval(() => {
                eyes.forEach(eye => {
                    eye.style.transform = 'scaleY(0.1)';
                    setTimeout(() => {
                        eye.style.transform = 'scaleY(1)';
                    }, 200);
                });
            }, 4000);
        });
    </script>
</body>
</html>