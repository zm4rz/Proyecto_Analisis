<?php
session_start();
$usuario = $_SESSION['usuario'] ?? 'empleado';

// Conexión a la BD
$conn = new mysqli("localhost", "root", "", "ventasbd");

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener lista de productos
$result = $conn->query("SELECT id, nombre, precio FROM productos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Venta</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #2c2f48; /* Azul oscuro */
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            background: #fff;
            color: #333;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.4);
        }
        .btn-custom {
            background-color: #2c2f48;
            color: #fff;
            border: none;
        }
        .btn-custom:hover {
            background-color: #444a70;
        }
        h2 {
            color: #ffcc00;
        }
    </style>
    <script>
        function calcularTotal() {
            let select = document.getElementById("producto");
            let precio = parseFloat(select.options[select.selectedIndex]?.getAttribute("data-precio")) || 0;
            let cantidad = parseInt(document.getElementById("cantidad").value) || 0;
            let total = precio * cantidad;
            document.getElementById("total").value = total.toFixed(2);
        }
    </script>
</head>
<body>

<div class="container py-5">
    <div class="card p-4">
        <h2 class="text-center mb-4">🛒 Registrar Venta</h2>
        <p class="text-center text-muted">Empleado: <b><?= htmlspecialchars($usuario) ?></b></p>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Producto:</label>
                <select class="form-select" name="producto" id="producto" onchange="calcularTotal()" required>
                    <option value="">Seleccione...</option>
                    <?php while($row = $result->fetch_assoc()) { ?>
                        <option value="<?= $row['id']; ?>" data-precio="<?= $row['precio']; ?>">
                            <?= htmlspecialchars($row['nombre']) . " ($" . $row['precio'] . ")" ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Cantidad:</label>
                <input type="number" class="form-control" name="cantidad" id="cantidad" min="1" oninput="calcularTotal()" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Total:</label>
                <input type="text" class="form-control" name="total" id="total" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha:</label>
                <input type="date" class="form-control" name="fecha" required>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" name="guardar" class="btn btn-custom">💾 Guardar Venta</button>
                <a href="empleado.php" class="btn btn-secondary">⬅️ Ir a Empleado</a>
            </div>
        </form>

        <div class="mt-3">
            <?php
            // Procesar formulario
            if (isset($_POST['guardar'])) {
                $producto = $_POST['producto'];
                $cantidad = $_POST['cantidad'];
                $fecha = $_POST['fecha'];
                $total = $_POST['total'];

                $sql = "INSERT INTO ventas (Producto, Cantidad, Fecha, Total) 
                        VALUES ('$producto', '$cantidad', '$fecha', '$total')";

                if ($conn->query($sql) === TRUE) {
                    echo "<div class='alert alert-success mt-3'>✅ Venta registrada correctamente.</div>";
                } else {
                    echo "<div class='alert alert-danger mt-3'>❌ Error: " . $conn->error . "</div>";
                }
            }

            $conn->close();
            ?>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>






