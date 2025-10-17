<?php
session_start();
include_once '../conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit();
}

// Obtener la información del usuario
$stmt_user = $conexion->prepare("SELECT nombre, correo FROM usuarios WHERE id = ?");
$stmt_user->execute([$_SESSION['usuario_id']]);
$usuario = $stmt_user->fetch(PDO::FETCH_ASSOC);

// Obtener los cursos en los que el usuario está inscrito
$stmt_cursos = $conexion->prepare("
    SELECT c.nombre, c.descripcion, c.imagen_url 
    FROM cursos c
    JOIN inscripciones i ON c.id = i.id_curso
    WHERE i.id_usuario = ?
");
$stmt_cursos->execute([$_SESSION['usuario_id']]);
$cursos_inscritos = $stmt_cursos->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/perfil.css">
</head>
<body>

    <header class="navbar">
        <nav class="container">
            <a href="inicio.php" class="logo">Inicio</a>
            <ul class="nav-links">
                <li><a href="curso.php">Cursos</a></li>
                <li>
                    <a href="carrito.php" style="font-size: 1.2rem;">
                        <i class="fas fa-shopping-cart"></i>
                        <?php
                            if(isset($_SESSION['usuario_id'])) {
                                $stmt_cart = $conexion->prepare("SELECT COUNT(*) as total FROM carrito WHERE id_usuario = ?");
                                $stmt_cart->execute([$_SESSION['usuario_id']]);
                                $resultado_cart = $stmt_cart->fetch();
                                $total_items = $resultado_cart['total'] ?? 0;
                                if ($total_items > 0) {
                                    echo '<span class="badge bg-danger rounded-pill" style="vertical-align: top; margin-left: -5px;">' . $total_items . '</span>';
                                }
                            }
                        ?>
                    </a>
                </li>
                <li><a href="../cerrar_sesion.php">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <div class="container profile-container mt-5 pt-5">
        <div class="row">
            <div class="col-md-3">
                <div class="profile-sidebar">
                    <div class="profile-userpic">
                        <img src="https://via.placeholder.com/150" class="img-responsive" alt="">
                    </div>
                    <div class="profile-usertitle">
                        <div class="profile-usertitle-name">
                            <?php echo htmlspecialchars($usuario['nombre']); ?>
                        </div>
                    </div>
                    <div class="profile-usermenu">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link active" href="#mis-cursos" data-bs-toggle="tab">Mis Cursos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#editar-perfil" data-bs-toggle="tab">Editar Perfil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#cambiar-contrasena" data-bs-toggle="tab">Cambiar Contraseña</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="mis-cursos">
                        <h3>Mis Cursos</h3>
                        <div class="row">
                            <?php if (count($cursos_inscritos) > 0): ?>
                                <?php foreach ($cursos_inscritos as $curso): ?>
                                    <div class="col-md-4 mb-4">
                                        <div class="card h-100">
                                            <img src="<?php echo htmlspecialchars($curso['imagen_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($curso['nombre']); ?>">
                                            <div class="card-body">
                                                <h5 class="card-title"><?php echo htmlspecialchars($curso['nombre']); ?></h5>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>Aún no te has inscrito a ningún curso. <a href="curso.php">¡Explora nuestro catálogo!</a></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="editar-perfil">
                        <h3>Editar Información Personal</h3>
                        <form id="form-editar-perfil">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="correo" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="correo" name="correo" value="<?php echo htmlspecialchars($usuario['correo']); ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                        </form>
                        <div id="mensaje-perfil" class="mt-3"></div>
                    </div>
                    <div class="tab-pane fade" id="cambiar-contrasena">
                        <h3>Cambiar Contraseña</h3>
                        <form id="form-cambiar-contrasena">
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Contraseña Actual</label>
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                            </div>
                            <div class="mb-3">
                                <label for="new_password" class="form-label">Nueva Contraseña</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirmar Nueva Contraseña</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Actualizar Contraseña</button>
                        </form>
                         <div id="mensaje-contrasena" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/perfil.js"></script> 
</body>
</html>