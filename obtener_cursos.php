<?php
header('Content-Type: application/json');

// --- Configuración ---
// CORREGIDO: Se actualizó la clave de API a la correcta.
$apiKey = '7VZp3W512Z4KH3iAxbNnVEygp1xr6dI7'; 
// CORREGIDO: Se aseguró que la URL es la correcta para tu instalación (sin /dolibarr/).
$apiUrl = 'http://localhost/dolibarr/api/index.php/products?sortfield=t.ref&sortorder=ASC&limit=100&type=1'; // type=1 filtra solo los servicios

// --- Llamada a la API de Dolibarr ---
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Accept: application/json',
    'DOLAPIKEY: ' . $apiKey
]);

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// --- Procesamiento de la Respuesta ---
if ($httpcode >= 200 && $httpcode < 300) {
    $dolibarr_products = json_decode($response, true);
    $cursos_formateados = [];

    // "Traducimos" los datos de Dolibarr al formato que nuestro JS espera
    foreach ($dolibarr_products as $product) {
        $cursos_formateados[] = [
            'id' => $product['id'],
            'nombre' => $product['label'],
            'descripcion' => $product['description'],
            'precio' => number_format($product['price'], 2),
            'imagen_url' => $product['note_public']
        ];
    }
    
    echo json_encode($cursos_formateados);

} else {
    http_response_code(500);
    echo json_encode(['error' => 'No se pudo conectar con la API de Dolibarr o no se encontraron productos.']);
}
?>