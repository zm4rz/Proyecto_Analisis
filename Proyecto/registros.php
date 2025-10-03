<?php
session_start();
if (!isset($_SESSION['usuario']) || ($_SESSION['rol'] ?? '') !== "admin") {
    header("Location: login.php");
    exit();
}

include("conexion.php");

// consulta con join corregido
$sql = "SELECT v.*, p.Nombre 
        FROM ventas v
        JOIN productos p ON v.IdProducto = p.IdProducto
        ORDER BY v.fecha DESC";

$result = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registros de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Registros de Ventas</h2>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Total</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['IdVenta']) ?></td>
                    <td><?= htmlspecialchars($row['Nombre']) ?></td>
                    <td><?= htmlspecialchars($row['Cantidad']) ?></td>
                    <td><?= htmlspecialchars($row['Total']) ?></td>
                    <td><?= htmlspecialchars($row['fecha']) ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">No hay registros</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <a href="panel_admin.php" class="btn btn-secondary">Volver</a>
</div>
</body>
</html>
