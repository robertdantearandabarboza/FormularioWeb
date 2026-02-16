<?php
$conexion = new mysqli("localhost:3306", "root", "", "sistema_empresarial");

if ($conexion->connect_error) {
    die("Error: " . $conexion->connect_error);
}

echo "Servidor: " . $_SERVER['SERVER_NAME'];
echo "<br>Base de datos conectada correctamente.";
?>
