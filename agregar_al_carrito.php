<?php
session_start();
// Se usa __DIR__ para asegurar que la ruta siempre sea correcta, sin importar cómo se llame al archivo.
include_once __DIR__ . '/conexion.php'; 
header('Content-Type: application/json');

// 1. Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión para agregar cursos al carrito.']);
    exit();
}

// 2. Obtener los datos enviados desde JavaScript
$data = json_decode(file_get_contents('php://input'), true);
$id_curso = $data['id_curso'] ?? 0;
$id_usuario = $_SESSION['usuario_id'];

if ($id_curso <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID de curso no válido.']);
    exit();
}

try {
    // 3. Verificar si el curso ya está en el carrito del usuario
    $stmt_check = $conexion->prepare("SELECT id FROM carrito WHERE id_usuario = ? AND id_curso = ?");
    $stmt_check->execute([$id_usuario, $id_curso]);
    
    if ($stmt_check->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Este curso ya está en tu carrito.']);
        exit();
    }

    // 4. Insertar el curso en el carrito
    $stmt_insert = $conexion->prepare("INSERT INTO carrito (id_usuario, id_curso) VALUES (?, ?)");
    $stmt_insert->execute([$id_usuario, $id_curso]);

    echo json_encode(['success' => true, 'message' => '¡Curso agregado al carrito!']);

} catch (PDOException $e) {
    // Para depuración, podemos registrar el error real en un archivo de log en el futuro
    echo json_encode(['success' => false, 'message' => 'Ocurrió un error en la base de datos.']);
}
?>