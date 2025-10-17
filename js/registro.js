// El evento 'submit' ahora solo se encarga de la validación inicial.
document.getElementById('registerForm').addEventListener('submit', function (e) {
    // Obtenemos los valores de los campos
    const nombre = document.getElementById('nombre').value.trim();
    const correo = document.getElementById('correo').value.trim();
    const contrasena = document.getElementById('contrasena').value.trim();

    // Verificamos si algún campo está vacío
    if (!nombre || !correo || !contrasena) {
        // Si un campo está vacío, PREVENIMOS el envío del formulario
        e.preventDefault(); 
        // Y mostramos un mensaje de error en el modal
        showModal('Por favor, complete todos los campos.');
    }
});

// Función para mostrar el modal (sin cambios)
function showModal(message) {
    const modal = document.getElementById('modal');
    const modalMessage = document.getElementById('modalMessage');
    modalMessage.innerHTML = message;
    modal.classList.remove('hidden');
}

// Evento para cerrar el modal (sin cambios)
document.getElementById('closeModal').addEventListener('click', function () {
    document.getElementById('modal').classList.add('hidden');
});


// --- Eventos para los botones de navegación ---

// Botón "Cancelar" redirige a inicio.php
document.getElementById('cancelBtn').addEventListener('click', function () {
    // CORREGIDO: Apunta a inicio.php, que está en la misma carpeta 'html'
    window.location.href = 'inicio.php';
});

// Botón "Inicio de sesión" redirige a login.html
document.getElementById('loginBtn').addEventListener('click', function () {
    // Esta ruta ya estaba bien, ya que login.html está en la misma carpeta
    window.location.href = 'login.html';
});