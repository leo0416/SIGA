<?php
// Inicializar variables
$requested_url = $requested_url ?? $_SERVER['REQUEST_URI'] ?? 'Desconocido';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Página No Encontrada - SIGA</title>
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
            width: 280px;
            height: 280px;
            margin: 0 auto 2rem;
        }
        
        .detective {
            position: relative;
            width: 200px;
            height: 250px;
            margin: 0 auto;
        }
        
        .detective-hat {
            width: 120px;
            height: 40px;
            background: #2c3e50;
            border-radius: 50% 50% 0 0;
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            z-index: 3;
        }
        
        .detective-hat::after {
            content: '';
            position: absolute;
            width: 100px;
            height: 15px;
            background: #2c3e50;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 10px;
        }
        
        .detective-head {
            width: 80px;
            height: 80px;
            background: #ffdbac;
            border-radius: 50%;
            position: absolute;
            top: 35px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
            overflow: hidden;
        }
        
        .detective-face {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
        }
        
        .detective-magnifier {
            position: absolute;
            width: 50px;
            height: 50px;
            border: 3px solid #e74c3c;
            border-radius: 50%;
            top: 20px;
            right: -10px;
            background: rgba(231, 76, 60, 0.1);
            animation: magnifierSearch 4s infinite;
            z-index: 4;
        }
        
        .detective-magnifier::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 3px;
            background: #e74c3c;
            bottom: -15px;
            right: 10px;
            transform: rotate(45deg);
        }
        
        .detective-eye {
            position: absolute;
            width: 12px;
            height: 12px;
            background: #333;
            border-radius: 50%;
            top: 30px;
        }
        
        .detective-eye.left {
            left: 20px;
        }
        
        .detective-eye.right {
            right: 20px;
        }
        
        .detective-mouth {
            position: absolute;
            width: 30px;
            height: 5px;
            background: #333;
            border-radius: 5px;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .detective-body {
            width: 100px;
            height: 80px;
            background: #34495e;
            border-radius: 15px;
            position: absolute;
            top: 110px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1;
        }
        
        .detective-tie {
            position: absolute;
            width: 20px;
            height: 30px;
            background: #e74c3c;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 5px 5px 0 0;
        }
        
        .detective-arm {
            position: absolute;
            width: 15px;
            height: 60px;
            background: #ffdbac;
            top: 115px;
            z-index: 0;
        }
        
        .detective-arm.left {
            left: 35px;
            transform: rotate(-20deg);
        }
        
        .detective-arm.right {
            right: 35px;
            transform: rotate(20deg);
        }
        
        .detective-leg {
            position: absolute;
            width: 20px;
            height: 50px;
            background: #2c3e50;
            bottom: 0;
            z-index: 0;
        }
        
        .detective-leg.left {
            left: 45px;
        }
        
        .detective-leg.right {
            right: 45px;
        }
        
        .footprint {
            position: absolute;
            width: 30px;
            height: 15px;
            background: rgba(52, 73, 94, 0.3);
            border-radius: 50%;
            bottom: 10px;
            animation: fadeFootprint 6s infinite;
        }
        
        .footprint-1 {
            left: 20px;
            animation-delay: 0s;
        }
        
        .footprint-2 {
            left: 60px;
            animation-delay: 1s;
        }
        
        .footprint-3 {
            right: 60px;
            animation-delay: 2s;
        }
        
        .footprint-4 {
            right: 20px;
            animation-delay: 3s;
        }
        
        .speech-bubble {
            position: absolute;
            background: white;
            border-radius: 20px;
            padding: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            top: -20px;
            left: -180px;
            width: 160px;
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
        
        @keyframes magnifierSearch {
            0%, 100% { transform: translateX(0) rotate(0deg); }
            25% { transform: translateX(-10px) rotate(-10deg); }
            50% { transform: translateX(10px) rotate(10deg); }
            75% { transform: translateX(-5px) rotate(-5deg); }
        }
        
        @keyframes fadeFootprint {
            0%, 100% { opacity: 0; transform: scale(0.8); }
            50% { opacity: 1; transform: scale(1); }
        }
        
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes hatTilt {
            0%, 100% { transform: translateX(-50%) rotate(0deg); }
            50% { transform: translateX(-50%) rotate(5deg); }
        }
        
        @media (max-width: 768px) {
            .character-container {
                width: 220px;
                height: 220px;
            }
            
            .detective {
                transform: scale(0.8);
            }
            
            .speech-bubble {
                left: -140px;
                width: 130px;
                font-size: 12px;
                top: -15px;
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
            <div class="detective">
                <div class="detective-hat"></div>
                <div class="detective-head">
                    <div class="detective-face">
                        <div class="detective-eye left"></div>
                        <div class="detective-eye right"></div>
                        <div class="detective-mouth"></div>
                    </div>
                </div>
                <div class="detective-magnifier"></div>
                <div class="detective-body">
                    <div class="detective-tie"></div>
                </div>
                <div class="detective-arm left"></div>
                <div class="detective-arm right"></div>
                <div class="detective-leg left"></div>
                <div class="detective-leg right"></div>
                <div class="footprint footprint-1"></div>
                <div class="footprint footprint-2"></div>
                <div class="footprint footprint-3"></div>
                <div class="footprint footprint-4"></div>
            </div>
            <div class="speech-bubble">
                ¡Caso complicado! La página parece haberse esfumado...
            </div>
        </div>
        
        <div class="error-message">
            <h1 class="error-title">No encontrado (Not Found)
</h1>
            <p class="error-subtitle">Error 404</p>
        </div>
    </div>

    <script>
        // Animaciones para el detective
        document.addEventListener('DOMContentLoaded', function() {
            const hat = document.querySelector('.detective-hat');
            const magnifier = document.querySelector('.detective-magnifier');
            const eyes = document.querySelectorAll('.detective-eye');
            
            // Sombrero que se inclina
            setInterval(() => {
                hat.style.animation = 'hatTilt 1s ease';
                setTimeout(() => {
                    hat.style.animation = '';
                }, 1000);
            }, 4000);
            
            // Parpadeo de ojos
            setInterval(() => {
                eyes.forEach(eye => {
                    eye.style.transform = 'scaleY(0.1)';
                    setTimeout(() => {
                        eye.style.transform = 'scaleY(1)';
                    }, 200);
                });
            }, 3000);
            
            // Movimiento de búsqueda más exagerado
            setInterval(() => {
                magnifier.style.transform = 'translateX(-20px) rotate(-15deg)';
                setTimeout(() => {
                    magnifier.style.transform = 'translateX(15px) rotate(12deg)';
                    setTimeout(() => {
                        magnifier.style.transform = 'translateX(0) rotate(0deg)';
                    }, 500);
                }, 500);
            }, 6000);
        });
    </script>
</body>
</html>