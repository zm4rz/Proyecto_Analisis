<?php
session_start();
if ($_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit;
}
require 'db.php';
$ventas = $pdo->query("SELECT v.id, v.fecha, v.total, u.usuario 
                       FROM ventas v 
                       JOIN usuarios u ON v.usuario_id = u.id 
                       ORDER BY v.fecha DESC")->fetchAll();
?>

<h2>Historial de Ventas</h2>
<table border="1">
<tr><th>ID</th><th>Fecha</th><th>Empleado</th><th>Total</th></tr>
<?php foreach ($ventas as $v): ?>
<tr>
    <td><?= $v['id'] ?></td>
    <td><?= $v['fecha'] ?></td>
    <td><?= $v['usuario'] ?></td>
    <td><?= $v['total'] ?></td>
</tr>
<?php endforeach; ?>
</table>
