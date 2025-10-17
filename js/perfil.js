document.addEventListener('DOMContentLoaded', function() {
    
    // Formulario para editar el perfil del usuario
    const formPerfil = document.getElementById('form-editar-perfil');
    if(formPerfil) {
        formPerfil.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const mensajeDiv = document.getElementById('mensaje-perfil');

            fetch('../actualizar_perfil.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    mensajeDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                    // Actualizar el nombre en el sidebar si cambió
                    document.querySelector('.profile-usertitle-name').textContent = formData.get('nombre');
                } else {
                    mensajeDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                }
            })
            .catch(error => {
                mensajeDiv.innerHTML = `<div class="alert alert-danger">Ocurrió un error.</div>`;
            });
        });
    }

    // Formulario para cambiar la contraseña
    const formContrasena = document.getElementById('form-cambiar-contrasena');
    if(formContrasena) {
        formContrasena.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const mensajeDiv = document.getElementById('mensaje-contrasena');

            // Validar que las contraseñas nuevas coincidan
            if(formData.get('new_password') !== formData.get('confirm_password')) {
                mensajeDiv.innerHTML = `<div class="alert alert-danger">Las nuevas contraseñas no coinciden.</div>`;
                return;
            }

            fetch('../cambiar_contrasena.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                 if (data.success) {
                    mensajeDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                    formContrasena.reset(); // Limpiar el formulario
                } else {
                    mensajeDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                }
            })
            .catch(error => {
                mensajeDiv.innerHTML = `<div class="alert alert-danger">Ocurrió un error.</div>`;
            });
        });
    }
});