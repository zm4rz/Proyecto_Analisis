<?php
session_start();

// Simulación de login (esto ya lo debes tener hecho en tu sistema)
if (!isset($_SESSION['usuario'])) {
    $_SESSION['usuario'] = "empleado1"; // ejemplo de empleado logueado
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_SESSION['usuario'];  
    $fecha = $_POST['fecha'];
    $total = $_POST['total'];

    if (!empty($fecha) && !empty($total)) {
        $linea = "$usuario|$fecha|$total\n";

        // Guardar en archivo ventas.txt
        $archivo = fopen("ventas.txt", "a");
        fwrite($archivo, $linea);
        fclose($archivo);

        echo "✅ Venta registrada correctamente.<br>";
        echo "<a href='registrar_venta.php'>Registrar otra venta</a>";
    } else {
        echo "❌ Error: Faltan datos.";
    }
}
?>



