<?php
session_start();
include 'conexion.php';
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

$nombre = $_POST['nombre'] ?? '';
$correo = $_POST['correo'] ?? '';
$usuario_id = $_SESSION['usuario_id'];

if (empty($nombre) || empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Por favor, complete todos los campos correctamente.']);
    exit();
}

try {

    $stmt = $conexion->prepare("UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?");
    $stmt->execute([$nombre, $correo, $usuario_id]);

    $_SESSION['usuario_nombre'] = $nombre;

    echo json_encode(['success' => true, 'message' => '¡Perfil actualizado con éxito!']);

} catch (PDOException $e) {
  
    if ($e->errorInfo[1] == 1062) {
         echo json_encode(['success' => false, 'message' => 'El correo electrónico ya está en uso por otra cuenta.']);
    } else {
         echo json_encode(['success' => false, 'message' => 'Error al actualizar el perfil.']);
    }
}
?>