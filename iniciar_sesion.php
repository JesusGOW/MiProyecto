<?php
session_start();
include 'conexion.php';

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT id, nombre, contrasena FROM usuarios WHERE correo = ?";
$stmt = $conexion->prepare($sql);
$stmt->execute([$correo]);
$usuario = $stmt->fetch();

if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nombre'] = $usuario['nombre'];
    
    // CORREGIDO: Redirigimos a inicio.php dentro de la carpeta html
    header('Location: html/inicio.php');
} else {
    // CORREGIDO: Redirigimos de vuelta al login dentro de la carpeta html
    header('Location: html/login.html?error=1');
}
?>