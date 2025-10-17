document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('coursesContainer');
    const countElement = document.getElementById('curso-count');

    // Función para cargar los cursos desde el backend
    function cargarCursos() {
        fetch('../obtener_cursos.php')
            .then(response => {
                if (!response.ok) { throw new Error('La respuesta de la red no fue correcta'); }
                return response.json();
            })
            .then(cursos => {
                container.innerHTML = ''; 
                
                if (cursos && cursos.length > 0) {
                    countElement.textContent = `${cursos.length} curso(s) disponible(s)`;
                } else {
                    countElement.textContent = '0 cursos disponibles';
                }
                
                cursos.forEach(curso => {
                    // CORREGIDO: Se reemplaza el botón con un ícono que guarda el ID del curso.
                    // Ya no se usa onclick="...".
                    container.innerHTML += `
                        <div class="card">
                            <img src="${curso.imagen_url}" alt="${curso.nombre}">
                            <div class="card-content">
                                <h3>${curso.nombre}</h3>
                                <p>${curso.descripcion}</p>
                            </div>
                            <div class="card-footer">
                                <span>Precio: $${curso.precio}</span>
                                <i class="fas fa-cart-plus add-to-cart" data-curso-id="${curso.id}" title="Agregar al carrito"></i>
                            </div>
                        </div>
                    `;
                });
            })
            .catch(error => {
                console.error('Error al cargar los cursos:', error);
                container.innerHTML = '<p>No se pudieron cargar los cursos en este momento.</p>';
            });
    }

    // NUEVO: Event listener para manejar los clics en los íconos del carrito.
    // Esta es la lógica que realmente agrega el curso.
    container.addEventListener('click', function(e) {
        // Solo reacciona si se hizo clic en un elemento con la clase 'add-to-cart'
        if (e.target && e.target.classList.contains('add-to-cart')) {
            const cursoId = e.target.getAttribute('data-curso-id');
            
            fetch('../agregar_al_carrito.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id_curso: cursoId })
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message); // Muestra el mensaje de éxito o error del servidor
                if(data.success) {
                    // Opcional: Recargar la página para que se actualice el contador del carrito en el menú
                    window.location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ocurrió un error al agregar el curso.');
            });
        }
    });

    // Cargar los cursos cuando la página esté lista
    cargarCursos();
});