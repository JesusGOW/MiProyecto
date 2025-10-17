<?php
session_start(); 
include_once '../conexion.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cursos nivel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/inicio.css">
</head>
<body>

  <header class="navbar">
    <nav class="container">
      <a href="inicio.php" class="logo">Inicio</a>
      <ul class="nav-links">
        <li id="cursoLink"><a href="curso.php">Cursos</a></li>
        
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
            <li id="logoutLink"><a href="../cerrar_sesion.php">Cerrar Sesión</a></li>
        <?php else: ?>
            <li id="registroLink"><a href="registro.html">Registro</a></li>
            <li id="loginLink"><a href="login.html">Iniciar sesión</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>

  <section class="hero-full">
    <div class="overlay"></div>
    <div class="hero-content">
      <h1>Aprende a tu ritmo,<br>con contenido hecho para ti.</h1>
      <p>Explora cursos y aprende con la ayuda de la tecnología.</p>

      <?php if (isset($_SESSION['usuario_nombre'])): ?>
        <p id="bienvenidaUsuario">¡Bienvenido/a, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>!</p>
      <?php else: ?>
        <a href="registro.html" id="registerBtn" class="btn">Regístrate gratis</a>
      <?php endif; ?>

    </div>
    <div class="hero-gradient"></div>
  </section>

  <section class="container my-5">
    <div class="row">
      <div class="col-12">
        <h2>Sobre Nosotros</h2>
        <hr>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-12">
        <p class="fs-4 text-muted">
          "Tu tiempo frente a la pantalla puede llevarte más lejos de lo que imaginas. Aprende nuevas habilidades y construye el futuro que sueñas, sin salir de casa."
        </p>
      </div>
    </div>
  </section>

  <main class="container">
    <div id="beneficios-grid" class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 pb-5">
        </div>
  </main>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../js/inicio.js"></script>

  <footer class="bg-dark text-white p-4 mt-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
          <div class="mb-4">
            <h5>Ubicación</h5>
            <p>Tecnológico Nacional de México Campus Misantla</p>
            <p>Km. 1.8, Carretera a la desviación, Tecnológico, 93821 Misantla, Ver.</p>
          </div>
          <div>
            <h5>Redes Sociales</h5>
            <a href="https://www.facebook.com/tecnm.campus.misantla" target="_blank" class="text-white me-3">
              <i class="bi bi-facebook fs-3"></i>
            </a>
            <a href="https://www.instagram.com/tecnm_campus_misantla/" target="_blank" class="text-white">
              <i class="bi bi-instagram fs-3"></i>
            </a>
          </div>
        </div>
        <div class="col-md-6">
          <div class="map-responsive">
            <iframe 
                src="https://maps.app.goo.gl/i2FNzSWVknXWYfLBA" 
                width="100%" 
                height="300" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </footer>
</body>
</html>