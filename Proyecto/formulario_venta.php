<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="registrar_venta.php" method="POST">
    <label for="producto">Producto (ID):</label>
    <input type="number" name="producto" id="producto" required><br>

    <label for="cantidad">Cantidad:</label>
    <input type="number" name="cantidad" id="cantidad" required><br>

    <label for="total">Total:</label>
    <input type="number" step="0.01" name="total" id="total" required><br>

    <button type="submit">Registrar Venta</button>
</form>

</body>
</html>
