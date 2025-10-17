<?php
session_start();
include_once '../conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Nuestros Cursos</title>
  <link rel="stylesheet" href="../css/curso.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav>
      <a href="inicio.php" class="logo">Inicio</a>
      <div class="hamburger" id="hamburger"><i class="fas fa-bars"></i></div>
      <ul class="nav-links" id="navLinks">
        <?php if (isset($_SESSION['usuario_nombre'])): ?>
            <li><a href="perfil.php" class="usuario-nombre"><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></a></li>
            <li>
                <a href="carrito.php" style="font-size: 1.2rem;">
                    <i class="fas fa-shopping-cart"></i>
                    <?php
                        if(isset($_SESSION['usuario_id'])) {
                            $stmt = $conexion->prepare("SELECT COUNT(*) as total FROM carrito WHERE id_usuario = ?");
                            $stmt->execute([$_SESSION['usuario_id']]);
                            $resultado = $stmt->fetch();
                            $total_items = $resultado['total'] ?? 0;
                            if ($total_items > 0) {
                                echo '<span class="badge bg-danger rounded-pill" style="vertical-align: top; margin-left: -5px;">' . $total_items . '</span>';
                            }
                        }
                    ?>
                </a>
            </li>
            <li><a href="../cerrar_sesion.php">Cerrar Sesión</a></li>
        <?php else: ?>
            <li><a href="registro.html">Registro</a></li>
            <li><a href="login.html">Iniciar sesión</a></li>
        <?php endif; ?>
      </ul>
      </nav>
  </header>

  <main class="container">
    <section class="hero">
        <div class="hero-content">
            <p>Explora nuestros cursos.</p>
        </div>
    </section>

    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Buscar cursos de..." />
        <button onclick="buscarCursos()">Buscar</button>
    </div>

    <h2 id="curso-count">0 cursos disponibles</h2>
    <div id="coursesContainer" class="course-grid"></div>
  </main>

  <script src="../js/curso.js"></script>
</body>
</html>