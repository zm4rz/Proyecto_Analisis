<?php
session_start();
// Protegemos la página: solo admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario'] !== "admin") {
    header("Location: login.php");
    exit();
}

include 'conexion.php'; // debe definir $conexion (mysqli)

// Mensaje de estado
$msg = "";

// Eliminar venta si viene delete_id por GET
if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];
    $conexion->query("DELETE FROM ventas WHERE id = $delete_id");
    if ($conexion->affected_rows > 0) {
        $msg = "✅ Venta eliminada correctamente.";
    } else {
        $msg = "⚠️ No se pudo eliminar la venta (ID inválido).";
    }
}

// Leer filtros desde GET (sanitizar)
$desde = isset($_GET['desde']) ? $conexion->real_escape_string($_GET['desde']) : '';
$hasta = isset($_GET['hasta']) ? $conexion->real_escape_string($_GET['hasta']) : '';
$order = isset($_GET['order']) ? strtolower($_GET['order']) : 'desc';
if (!in_array($order, ['asc', 'desc'])) $order = 'desc';

// Construir cláusulas WHERE según filtros de fecha
$where = [];
if ($desde !== '') {
    $where[] = "fecha >= '$desde'";
}
if ($hasta !== '') {
    $where[] = "fecha <= '$hasta'";
}

$sql = "SELECT id, producto, cantidad, fecha, total FROM ventas";
if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY fecha $order, id DESC";

// Ejecutar consulta
$result = $conexion->query($sql);
if (!$result) {
    die("Error en la consulta: " . $conexion->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas (Administrador)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #2c2f48; /* Azul oscuro */
            color: #fff;
        }
        .card {
            background: #fff;
            color: #333;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        .btn-primary {
            background-color: #2c2f48;
            border: none;
        }
        .btn-primary:hover {
            background-color: #444a70;
        }
        .btn-secondary {
            background-color: gray;
            border: none;
        }
        .btn-secondary:hover {
            background-color: #5a5a5a;
        }
        .table thead {
            background-color: #2c2f48;
            color: #fff;
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="card p-4">
        <h1 class="mb-4 text-center">📊 Reporte de Ventas (Administrador)</h1>

        <?php if ($msg): ?>
            <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <form method="get" action="reporte_admin.php" class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label">Desde:</label>
                <input type="date" name="desde" value="<?= htmlspecialchars($desde) ?>" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Hasta:</label>
                <input type="date" name="hasta" value="<?= htmlspecialchars($hasta) ?>" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Orden:</label>
                <select name="order" class="form-select">
                    <option value="desc" <?= $order === 'desc' ? 'selected' : '' ?>>Más recientes primero</option>
                    <option value="asc"  <?= $order === 'asc'  ? 'selected' : '' ?>>Más antiguos primero</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="reporte_admin.php" class="btn btn-secondary">Limpiar</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows === 0): ?>
                        <tr><td colspan="6" class="text-center">No hay registros para los filtros seleccionados.</td></tr>
                    <?php else: ?>
                        <?php while ($fila = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $fila['id'] ?></td>
                                <td><?= htmlspecialchars($fila['producto'] ?: 'N/A') ?></td>
                                <td><?= (int)$fila['cantidad'] ?></td>
                                <td><?= htmlspecialchars($fila['fecha']) ?></td>
                                <td>Q<?= number_format($fila['total'], 2) ?></td>
                                <td>
                                    <a href="reporte_admin.php?delete_id=<?= $fila['id'] ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('¿Eliminar el registro ID <?= $fila['id'] ?>?');">
                                       ❌ Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="text-end mt-3">
            <a href="admin.php" class="btn btn-primary">🏠 Ir a Panel Admin</a>
        </div>
    </div>
</div>
</body>
</html>

