<?php
include("conexion.php");
session_start();
if (!isset($_SESSION['usuario']) || ($_SESSION['rol'] ?? '') !== 'empleado') {
    header("Location: login.php");
    exit();
}

$q = $_GET['q'] ?? '';
$max = $_GET['max'] ?? '';

$where = [];
if ($q !== '') {
    $qEsc = $conexion->real_escape_string($q);
    $where[] = "(Nombre LIKE '%$qEsc%')";
}
if ($max !== '') {
    $maxVal = (float)$max;
    $where[] = "Precio <= $maxVal";
}
$whereStr = count($where) ? 'WHERE '.implode(' AND ', $where) : '';
$res = $conexion->query("SELECT * FROM productos $whereStr ORDER BY Nombre");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Buscar Productos</title>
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
      h2, h3 {
          color: #ffcc00;
      }
      .btn-custom {
          background-color: #2c2f48;
          color: #fff;
          border: none;
      }
      .btn-custom:hover {
          background-color: #444a70;
      }
  </style>
</head>
<body>
<div class="container py-5">
  <div class="card p-4">
    <h2 class="text-center mb-4">🔎 Buscar Productos (Empleado)</h2>

    <form method="get" class="row g-3 mb-4">
      <div class="col-md-6">
        <input type="text" class="form-control" name="q" placeholder="Nombre" value="<?=htmlspecialchars($q)?>">
      </div>
      <div class="col-md-4">
        <input type="number" step="0.01" class="form-control" name="max" placeholder="Precio máximo" value="<?=htmlspecialchars($max)?>">
      </div>
      <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-custom">Buscar</button>
      </div>
    </form>

    <h3 class="mb-3">📋 Resultados</h3>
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
              <td>Q<?= number_format($p['Precio'], 2) ?></td>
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
