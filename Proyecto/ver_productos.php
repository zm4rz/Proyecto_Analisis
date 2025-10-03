<?php
include("conexion.php");
session_start();
if (!isset($_SESSION['usuario']) || ($_SESSION['rol'] ?? '') !== 'empleado') {
    header("Location: login.php");
    exit();
}
$res = $conexion->query("SELECT * FROM productos ORDER BY Nombre");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Ver Productos</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
      body {
          background-color: #2c2f48; /* azul oscuro */
          font-family: 'Segoe UI', sans-serif;
          color: #fff;
      }
      .card {
          background: #fff;
          color: #333;
          border-radius: 12px;
          box-shadow: 0 6px 16px rgba(0,0,0,0.4);
      }
      h2 {
          color: #ffcc00;
      }
      .badge {
          font-size: 0.9rem;
      }
  </style>
</head>
<body>
<div class="container py-5">
  <div class="card p-4">
    <h2 class="text-center mb-4">📦 Productos y Existencias</h2>

    <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead class="table-dark">
          <tr>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
          </tr>
        </thead>
        <tbody>
          <?php while($p = $res->fetch_assoc()): ?>
            <tr>
              <td><?=htmlspecialchars($p['Nombre'])?></td>
              <td>$<?= number_format($p['Precio'], 2) ?></td>
              <td>
                <?= $p['Stock'] > 0 
                      ? "<span class='badge bg-success'>Disponible ({$p['Stock']})</span>" 
                      : "<span class='badge bg-danger'>AGOTADO</span>" ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div class="text-center mt-3">
      <a href="empleado.php" class="btn btn-secondary">⬅️ Volver</a>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

