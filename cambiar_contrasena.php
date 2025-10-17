<?php
session_start();
include 'conexion.php';
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

$current_password = $_POST['current_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$usuario_id = $_SESSION['usuario_id'];

// Obtener la contraseña actual hasheada de la BD
$stmt = $conexion->prepare("SELECT contrasena FROM usuarios WHERE id = ?");
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Verificar la contraseña actual
if (!$usuario || !password_verify($current_password, $usuario['contrasena'])) {
    echo json_encode(['success' => false, 'message' => 'La contraseña actual es incorrecta.']);
    exit();
}

// Hashear la nueva contraseña
$new_password_hashed = password_hash($new_password, PASSWORD_DEFAULT);

// Actualizar en la base de datos
$stmt_update = $conexion->prepare("UPDATE usuarios SET contrasena = ? WHERE id = ?");
$stmt_update->execute([$new_password_hashed, $usuario_id]);

echo json_encode(['success' => true, 'message' => '¡Contraseña actualizada con éxito!']);

?>