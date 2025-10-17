<?php
session_start();
include 'conexion.php';

// Seguridad: si no hay sesión, no hacer nada
if (!isset($_SESSION['usuario_id'])) {
    header('Location: html/login.html');
    exit();
}

$id_carrito = $_GET['id'] ?? 0;
$id_usuario = $_SESSION['usuario_id'];

if ($id_carrito > 0) {
    // La condición 'AND id_usuario = ?' es una medida de seguridad crucial
    // para asegurar que un usuario solo pueda borrar sus propios artículos.
    $stmt = $conexion->prepare("DELETE FROM carrito WHERE id = ? AND id_usuario = ?");
    $stmt->execute([$id_carrito, $id_usuario]);
}

// Redirigir de vuelta a la página del carrito
header('Location: html/carrito.php');
exit();
?>