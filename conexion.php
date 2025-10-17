<?php
$servidor = "localhost";
$usuario = "root"; // Usuario por defecto en XAMPP
$contrasena = ""; // Contraseña por defecto en XAMPP es vacía
$base_de_datos = "proyecto_cursos";

try {
    $conexion = new PDO("mysql:host=$servidor;dbname=$base_de_datos", $usuario, $contrasena);
    // Configurar PDO para que lance excepciones en caso de error
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "La conexión ha fallado: " . $e->getMessage();
    die(); // Terminar el script si no se puede conectar
}
?>