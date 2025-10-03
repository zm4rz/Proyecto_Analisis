<?php
session_start();
if ($_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit;
}
require 'db.php';
$q = $_GET['q'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM productos WHERE nombre LIKE ? OR categoria LIKE ?");
$stmt->execute(["%$q%", "%$q%"]);
$productos = $stmt->fetchAll();
?>

<h2>Productos</h2>
<form method="GET">
    <input type="text" name="q" placeholder="Buscar producto..." value="<?= $q ?>">
    <button type="submit">Buscar</button>
</form>

<a href="agregar.php">Agregar Producto</a>
<table border="1">
<tr><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr>
<?php foreach ($productos as $p): ?>
<tr>
    <td><?= $p['nombre'] ?></td>
    <td><?= $p['categoria'] ?></td>
    <td><?= $p['precio'] ?></td>
    <td><?= $p['stock'] > 0 ? $p['stock'] : "AGOTADO" ?></td>
    <td>
        <a href="editar.php?id=<?= $p['id'] ?>">Editar</a> |
        <a href="eliminar.php?id=<?= $p['id'] ?>">Eliminar</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
