<?php
session_start();
include '../conexion.php';

// Seguridad: si no hay sesión, redirigir al login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.html');
    exit();
}

$id_usuario = $_SESSION['usuario_id'];
$cursos_en_carrito_final = [];
$total_precio = 0;

// Paso A: Obtener los IDs de los cursos que el usuario tiene en su carrito local
$stmt_ids = $conexion->prepare("SELECT id_curso, id as id_carrito FROM carrito WHERE id_usuario = ?");
$stmt_ids->execute([$id_usuario]);
$items_carrito = $stmt_ids->fetchAll(PDO::FETCH_ASSOC);

if (count($items_carrito) > 0) {
    $ids_cursos_en_carrito = array_column($items_carrito, 'id_curso');

    // Paso B: Obtener TODOS los cursos actualizados desde la API de Dolibarr
    $apiKey = '7VZp3W512Z4KH3iAxbNnVEygp1xr6dI7'; // Tu clave de API
    $apiUrl = 'http://localhost/dolibarr/api/index.php/products?sortfield=t.ref&sortorder=ASC&limit=100&type=1';
    
    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json', 'DOLAPIKEY: ' . $apiKey]);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $todos_los_cursos_api = json_decode($response, true);

    // Paso C: Filtrar y combinar para obtener los datos correctos
    if (is_array($todos_los_cursos_api)) {
        foreach ($todos_los_cursos_api as $curso_api) {
            if (in_array($curso_api['id'], $ids_cursos_en_carrito)) {
                $curso_formateado = [
                    'id' => $curso_api['id'],
                    'nombre' => $curso_api['label'],
                    'precio' => $curso_api['price'],
                    'imagen_url' => $curso_api['note_public']
                ];

                foreach($items_carrito as $item) {
                    if ($item['id_curso'] == $curso_api['id']) {
                        $curso_formateado['id_carrito'] = $item['id_carrito'];
                        break;
                    }
                }

                $cursos_en_carrito_final[] = $curso_formateado;
                $total_precio += $curso_api['price'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Carrito de Compras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/curso.css"> 
</head>
<body>
    
    <header>
        <nav>
            <a href="inicio.php" class="logo">Inicio</a>
            <ul class="nav-links" id="navLinks">
                <li><a href="curso.php">Cursos</a></li>
                <?php if (isset($_SESSION['usuario_nombre'])): ?>
                    <li><a href="perfil.php" class="usuario-nombre"><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></a></li>
                    <li>
                        <a href="carrito.php" style="font-size: 1.2rem; color: #CA752B;">
                            <i class="fas fa-shopping-cart"></i>
                            <?php
                                if (count($cursos_en_carrito_final) > 0) {
                                    echo '<span class="badge bg-danger rounded-pill" style="vertical-align: top; margin-left: -5px;">' . count($cursos_en_carrito_final) . '</span>';
                                }
                            ?>
                        </a>
                    </li>
                    <li><a href="../cerrar_sesion.php">Cerrar Sesión</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main class="container mt-5 pt-5">
        <h2 class="mb-4">Mi Carrito de Compras</h2>
        <div class="row">
            <div class="col-lg-8">
                <?php if (empty($cursos_en_carrito_final)): ?>
                    <div class="alert alert-info">Tu carrito está vacío. <a href="curso.php">Explora nuestros cursos</a>.</div>
                <?php else: ?>
                    <?php foreach ($cursos_en_carrito_final as $curso): ?>
                        <div class="card mb-3">
                            <div class="row g-0">
                                <div class="col-md-3">
                                    <img src="<?php echo htmlspecialchars($curso['imagen_url']); ?>" class="img-fluid rounded-start" alt="<?php echo htmlspecialchars($curso['nombre']); ?>">
                                </div>
                                <div class="col-md-9">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($curso['nombre']); ?></h5>
                                        <p class="card-text fs-4 fw-bold">$<?php echo number_format($curso['precio'], 2); ?></p>
                                        <a href="../eliminar_del_carrito.php?id=<?php echo $curso['id_carrito']; ?>" class="btn btn-outline-danger btn-sm">Eliminar</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Resumen del Pedido</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center fw-bold">
                                Total
                                <span>$<?php echo number_format($total_precio, 2); ?></span>
                            </li>
                        </ul>
                        <button class="btn btn-primary w-100 mt-3" <?php echo empty($cursos_en_carrito_final) ? 'disabled' : ''; ?>>Proceder al Pago</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>