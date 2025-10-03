<?php include("conexion.php"); ?>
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
        h1 {
            color: #ffcc00;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="card p-4">
        <h1 class="text-center mb-4">🛒 Registrar Venta</h1>

        <form action="guardar_venta.php" method="POST">
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM productos");
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>".htmlspecialchars($row['nombre'])."</td>
                                    <td>$".number_format($row['precio'], 2)."</td>
                                    <td>
                                        <input type='number' class='form-control text-center' 
                                               name='productos[{$row['id']}]' min='0' value='0'>
                                    </td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-custom px-4 py-2 mt-3">💾 Guardar Venta</button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

