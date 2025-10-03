<?php
session_start();
if (!isset($_SESSION['usuario']) || ($_SESSION['rol'] ?? '') !== 'empleado') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Panel Empleado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #2c2f48; /* Azul oscuro */
            color: #fff;
        }
        .card {
            background: #fff;
            color: #333;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.4);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .btn-custom {
            background-color: #2c2f48;
            color: #fff;
            border: none;
        }
        .btn-custom:hover {
            background-color: #444a70;
        }
        .navbar {
            background-color: #1f2235 !important;
        }
        .navbar-brand, .nav-link {
            color: #fff !important;
        }
        .nav-link:hover {
            color: #ffcc00 !important; /* Amarillo para un efecto llamativo */
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Panel Empleado</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="registrar_venta.php">Registrar Venta</a></li>
        <li class="nav-item"><a class="nav-link" href="buscar_productos.php">Buscar Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="ver_productos.php">Existencias</a></li>
        <li class="nav-item"><a class="nav-link text-danger fw-bold" href="logout.php">Cerrar Sesión</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
    <h1 class="text-center mb-4">👨‍💼 Bienvenido, <?= htmlspecialchars($_SESSION['usuario']) ?></h1>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card text-center p-4">
                <h5 class="fw-bold">🛒 Registrar Venta</h5>
                <p>Agrega productos vendidos al sistema.</p>
                <a href="registrar_venta.php" class="btn btn-custom">Ir</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4">
                <h5 class="fw-bold">🔍 Buscar Productos</h5>
                <p>Encuentra productos disponibles rápidamente.</p>
                <a href="buscar_productos.php" class="btn btn-custom">Ir</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4">
                <h5 class="fw-bold">📦 Ver Existencias</h5>
                <p>Consulta las existencias actuales en inventario.</p>
                <a href="ver_productos.php" class="btn btn-custom">Ir</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>


