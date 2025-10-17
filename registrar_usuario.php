<?php
// Mantenemos la primera parte igual
include 'conexion.php'; 
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];
$contrasena_hasheada = password_hash($contrasena, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nombre, correo, contrasena) VALUES (?, ?, ?)";
$stmt= $conexion->prepare($sql);

$registro_exitoso = $stmt->execute([$nombre, $correo, $contrasena_hasheada]);

if ($registro_exitoso) {
    echo "Paso 1: Registro en la base de datos local fue exitoso.<br><br>";

    // --- SECCIÓN DE DEPURACIÓN DE LA API DE DOLIBARR ---
    
    $apiKey = '7VZp3W512Z4KH3iAxbNnVEygp1xr6dI7'; // Tu clave de API
    $apiUrl = 'http://localhost/dolibarr/api/index.php/thirdparties'; // La URL que creemos correcta

    echo "Paso 2: Intentando conectar a la API en la URL: " . $apiUrl . "<br><br>";

    $data = [
        'name' => $nombre,
        'email' => $correo,
        'client' => 1
    ];

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'DOLAPIKEY: ' . $apiKey
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);

    // --- Mostramos toda la información que obtuvimos ---
    echo "Paso 3: Resultados de la llamada a la API:<br>";
    echo "--------------------------------------------------<br>";
    echo "Código de estado HTTP: " . $http_code . "<br>";
    echo "Respuesta de Dolibarr (el texto que devuelve): <br><pre>" . htmlspecialchars($response) . "</pre><br>";
    if ($curl_error) {
        echo "Error de cURL (problema de conexión): " . $curl_error . "<br>";
    }
    echo "--------------------------------------------------<br>";


    // MODIFICACIÓN IMPORTANTE: Comentamos la redirección para poder ver los mensajes
    header('Location: html/login.html?status=success');
    // exit();

} else {
    echo "Error al registrar el usuario en la base de datos local.";
}
?>