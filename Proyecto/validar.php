<?php
// validar.php
session_start();

$usuario = $_POST['usuario'] ?? '';
$clave = $_POST['clave'] ?? '';

// credenciales fijas (puedes cambiar)
$credenciales = [
    "admin"    => ["pass" => "1234", "rol" => "admin"],
    "empleado" => ["pass" => "5678", "rol" => "empleado"]
];

if (isset($credenciales[$usuario]) && $credenciales[$usuario]['pass'] === $clave) {
    $_SESSION['usuario'] = $usuario;
    $_SESSION['rol'] = $credenciales[$usuario]['rol'];

    if ($_SESSION['rol'] === 'admin') {
        header("Location: admin.php");
        exit();
    } else {
        header("Location: empleado.php");
        exit();
    }
} else {
    echo "⚠ Usuario o contraseña incorrectos.";
}

