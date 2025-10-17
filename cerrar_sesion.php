<?php
session_start(); // Iniciar la sesión para poder destruirla

// Eliminar todas las variables de sesión
session_unset();

// Destruir la sesión
session_destroy();

// Redirigir al usuario a la página de inicio
header("Location: html/inicio.php");
exit();
?>