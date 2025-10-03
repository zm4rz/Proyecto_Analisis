<?php include "conexion.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar Precios</title>
</head>
<body>
    <h2>Cambiar Precios</h2>
    <?php
    $productos = $conn->query("SELECT * FROM productos")->fetchAll();
    foreach ($productos as $p) {
        echo "<form method='POST'>
            <input type='hidden' name='id' value='{$p['id']}'>
            {$p['nombre']} - Actual: {$p['precio']}
            Nuevo precio: <input type='number' step='0.01' name='precio' required>
            <button type='submit'>Actualizar</button>
        </form><br>";
    }

    if ($_POST) {
        $sql = "UPDATE productos SET precio=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$_POST['precio'], $_POST['id']]);
        echo "✅ Precio actualizado.";
        header("Refresh:0");
    }
    ?>
</body>
</html>
