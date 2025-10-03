<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #1e2340; /* Fondo azul oscuro */
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .login-card {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            width: 350px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .logo-svg {
            width: 120px;
            margin-bottom: 15px;
        }
        .btn-custom {
            background-color: #4a6173;
            color: #fff;
            border: none;
        }
        .btn-custom:hover {
            background-color: #34495e;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <!-- Logo SVG (tres pingüinos y sol) -->
        <svg class="logo-svg" viewBox="0 0 200 100" xmlns="http://www.w3.org/2000/svg">
            <!-- Sol -->
            <circle cx="100" cy="20" r="15" fill="#FFD93D"/>
            <!-- Rayos -->
            <line x1="100" y1="0" x2="100" y2="10" stroke="#FFD93D" stroke-width="3"/>
            <line x1="100" y1="40" x2="100" y2="30" stroke="#FFD93D" stroke-width="3"/>
            <line x1="80" y1="20" x2="90" y2="20" stroke="#FFD93D" stroke-width="3"/>
            <line x1="120" y1="20" x2="110" y2="20" stroke="#FFD93D" stroke-width="3"/>
            
            <!-- Pingüino 1 -->
            <ellipse cx="60" cy="65" rx="20" ry="25" fill="gray"/>
            <circle cx="60" cy="55" r="15" fill="black"/>
            <circle cx="55" cy="53" r="5" fill="white"/>
            <circle cx="65" cy="53" r="5" fill="white"/>
            <circle cx="55" cy="53" r="2" fill="black"/>
            <circle cx="65" cy="53" r="2" fill="black"/>
            
            <!-- Pingüino 2 -->
            <ellipse cx="100" cy="65" rx="20" ry="25" fill="gray"/>
            <circle cx="100" cy="55" r="15" fill="black"/>
            <circle cx="95" cy="53" r="5" fill="white"/>
            <circle cx="105" cy="53" r="5" fill="white"/>
            <circle cx="95" cy="53" r="2" fill="black"/>
            <circle cx="105" cy="53" r="2" fill="black"/>
            
            <!-- Pingüino 3 -->
            <ellipse cx="140" cy="65" rx="20" ry="25" fill="gray"/>
            <circle cx="140" cy="55" r="15" fill="black"/>
            <circle cx="135" cy="53" r="5" fill="white"/>
            <circle cx="145" cy="53" r="5" fill="white"/>
            <circle cx="135" cy="53" r="2" fill="black"/>
            <circle cx="145" cy="53" r="2" fill="black"/>
        </svg>

        <h3 class="fw-bold mb-4">LIBSEC</h3>

        <form action="validar.php" method="POST">
            <div class="mb-3 text-start">
                <label class="form-label">Usuario</label>
                <input type="text" name="usuario" class="form-control" required>
            </div>

            <div class="mb-3 text-start">
                <label class="form-label">Contraseña</label>
                <input type="password" name="clave" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-custom w-100">Ingresar</button>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

