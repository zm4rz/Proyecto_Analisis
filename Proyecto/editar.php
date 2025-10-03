<?php
include("conexion.php");
session_start();
if (!isset($_SESSION['usuario']) || ($_SESSION['rol'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit();
}

// editar producto
if (isset($_POST['editar'])) {
    $id = (int)$_POST['id'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $stmt = $conexion->prepare("UPDATE productos SET Nombre=?, Descripcion=?, Precio=?, Stock=? WHERE ID=?");
    $stmt->bind_param("ssdii", $nombre, $descripcion, $precio, $stock, $id);
    $stmt->execute();
    header("Location: editar.php");
    exit();
}

// eliminar producto
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $stmt = $conexion->prepare("DELETE FROM productos WHERE ID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: editar.php");
    exit();
}

// consulta filtrada
if (isset($_GET['stock']) && $_GET['stock'] === 'bajo') {
    $sql = "SELECT * FROM productos WHERE Stock <= 5";
} else {
    $sql = "SELECT * FROM productos";
}
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Editar Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #2c2f48; /* azul oscuro */
            color: #fff;
        }
        .container {
            background: #fff;
            color: #333;
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        h2 {
            color: #2c2f48;
            font-weight: bold;
            margin-bottom: 20px;
        }
        table {
            border-radius: 10px;
            overflow: hidden;
        }
        th {
            background: #2c2f48 !important;
            color: white !important;
        }
        td {
            vertical-align: middle;
        }
        .btn-guardar {
            background: #2c2f48;
            color: white;
        }
        .btn-guardar:hover {
            background: #444a70;
        }
        .btn-eliminar {
            background: #dc3545;
            color: white;
        }
        .btn-eliminar:hover {
            background: #a71d2a;
        }
        .btn-volver {
            background: gray;
            color: white;
        }
        .btn-volver:hover {
            background: #5a5a5a;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center">
            <?php echo (isset($_GET['stock']) && $_GET['stock']==='bajo') ? '📉 Productos con stock bajo' : '🛠 Editar / Eliminar Productos'; ?>
        </h2>
        
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($p = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?= $p['ID'] ?></td>
                        <td><?= htmlspecialchars($p['Nombre']) ?></td>
                        <td><?= htmlspecialchars($p['Descripcion']) ?></td>
                        <td><?= $p['Precio'] ?></td>
                        <td><?= $p['Stock'] ?></td>
                        <td>
                            <form method="post" class="d-flex flex-wrap gap-2">
                                <input type="hidden" name="id" value="<?= $p['ID'] ?>">
                                <input type="text" name="nombre" value="<?= htmlspecialchars($p['Nombre']) ?>" class="form-control form-control-sm" required>
                                <input type="text" name="descripcion" value="<?= htmlspecialchars($p['Descripcion']) ?>" class="form-control form-control-sm">
                                <input type="number" step="0.01" name="precio" value="<?= $p['Precio'] ?>" class="form-control form-control-sm" required>
                                <input type="number" name="stock" value="<?= $p['Stock'] ?>" class="form-control form-control-sm" required>
                                <button type="submit" name="editar" class="btn btn-sm btn-guardar">Guardar</button>
                            </form>
                            <a href="editar.php?eliminar=<?= $p['ID'] ?>" class="btn btn-sm btn-eliminar mt-1" onclick="return confirm('¿Eliminar producto?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-4">
            <a href="admin.php" class="btn btn-volver">⬅ Volver al panel</a>
        </div>
    </div>
</body>
</html>



