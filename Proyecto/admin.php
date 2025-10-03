<?php
session_start();
if (!isset($_SESSION['usuario']) || ($_SESSION['rol'] ?? '') !== "admin") {
    header("Location: login.php");
    exit();
}
include("conexion.php");

// contar productos con stock bajo (<=5)
$stmt = $conexion->prepare("SELECT COUNT(*) AS cnt FROM productos WHERE Stock <= 5");
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$lowCount = (int)$res['cnt'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Panel Admin</title>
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
        color: #ffcc00 !important;
    }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Panel Admin</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="agregar.php">Agregar Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="editar.php">Editar/Eliminar</a></li>
        <li class="nav-item"><a class="nav-link" href="reporte_admin.php">Reportes</a></li>
        <li class="nav-item"><a class="nav-link text-danger fw-bold" href="logout.php">Cerrar Sesión</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
    <h1 class="text-center mb-4">👨‍💼 Bienvenido, <?= htmlspecialchars($_SESSION['usuario']) ?></h1>

    <?php if ($lowCount > 0): ?>
        <div class="alert alert-danger d-flex justify-content-between align-items-center">
            ⚠ Hay <?= $lowCount ?> productos con stock bajo.
            <a href="editar.php?stock=bajo" class="btn btn-light btn-sm fw-bold">Ver productos</a>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card text-center p-4">
                <h5 class="fw-bold">➕ Agregar Productos</h5>
                <p>Registrar nuevos productos en el inventario.</p>
                <a href="agregar.php" class="btn btn-custom">Ir</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4">
                <h5 class="fw-bold">✏️ Editar / Eliminar</h5>
                <p>Gestionar los productos registrados.</p>
                <a href="editar.php" class="btn btn-custom">Ir</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4">
                <h5 class="fw-bold">📊 Reportes</h5>
                <p>Consultar reportes por día, mes o año.</p>
                <a href="reporte_admin.php" class="btn btn-custom">Ir</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

