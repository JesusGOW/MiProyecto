document.addEventListener('DOMContentLoaded', () => {

    // Botón "Cancelar" redirige a inicio.html
    document.getElementById('cancelBtn').addEventListener('click', function () {
        window.location.href = 'inicio.php';
    });

    // Botón "Registrarse" redirige a registro.html
    document.getElementById('registerBtn').addEventListener('click', function () {
        window.location.href = 'registro.html';
    });

    // --- Lógica para mostrar error de login ---
    // Esto revisa si la URL tiene "?error=1"
    const params = new URLSearchParams(window.location.search);
    if (params.get('error') === '1') {
        const errorMessage = document.getElementById('error-message');
        if (errorMessage) {
            errorMessage.textContent = 'Correo o contraseña incorrectos.';
        }
    }
});