<?php
session_start();
include("conexion.php");

$correo = $_POST['correo'];
$password = $_POST['password'];

$sql = $conexion->prepare("SELECT * FROM usuarios WHERE correo = ?");
$sql->bind_param("s", $correo);
$sql->execute();
$resultado = $sql->get_result();

if($resultado->num_rows > 0){

    $usuario = $resultado->fetch_assoc();

    if($usuario['bloqueado'] == 1){
        echo "Cuenta bloqueada.";
        exit();
    }

    if($password == $usuario['password']){

        $conexion->query("UPDATE usuarios SET intentos = 0 WHERE correo='$correo'");
        $_SESSION['usuario'] = $correo;
        header("Location: dashboard.php");

    } else {

        $intentos = $usuario['intentos'] + 1;

        if($intentos >= 3){
            $conexion->query("UPDATE usuarios SET intentos=$intentos, bloqueado=1 WHERE correo='$correo'");
        } else {
            $conexion->query("UPDATE usuarios SET intentos=$intentos WHERE correo='$correo'");
        }

        $conexion->query("INSERT INTO auditoria_intentos (correo, estado) VALUES ('$correo','Intento fallido')");
        echo "Contraseña incorrecta.";
    }

} else {
    echo "Usuario no existe.";
}
?>
