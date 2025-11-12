document.addEventListener('DOMContentLoaded', function() {
    const formProducto = document.getElementById('formProducto');
    const btnRegistrar = document.getElementById('btnRegistrar');
    const btnCancelar = document.getElementById('btnCancelar');
    let modoEdicion = false;
    
    // Cargar productos al iniciar
    ListarProductos();
    
    // Evento submit del formulario
    formProducto.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(formProducto);
        formData.append('Accion', modoEdicion ? 'Modificar' : 'Guardar');
        
        fetch('registrar.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            switch(data.accion) {
                case 'Guardar':
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: data.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        formProducto.reset();
                        ListarProductos();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message
                        });
                    }
                    break;
                    
                case 'Modificar':
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Actualizado!',
                            text: data.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        cancelarEdicion();
                        ListarProductos();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message
                        });
                    }
                    break;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error de conexión'
            });
        });
    });
    
    // Función para listar productos
    function ListarProductos() {
        const formData = new FormData();
        formData.append('Accion', 'Listar');
        
        fetch('registrar.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarTabla(data.data);
            }
        })
        .catch(error => console.error('Error:', error));
    }
    
    // Función para mostrar la tabla
    function mostrarTabla(productos) {
        const tbody = document.getElementById('tablaProductos');
        tbody.innerHTML = '';
        
        productos.forEach(producto => {
            tbody.innerHTML += `
                <tr>
                    <td>${producto.id}</td>
                    <td>${producto.codigo}</td>
                    <td>${producto.producto}</td>
                    <td>$${producto.precio}</td>
                    <td>${producto.cantidad}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick="editarProducto(${producto.id})">
                            Editar
                        </button>
                        <button class="btn btn-sm btn-info" onclick="buscarProducto(${producto.id})">
                            Ver
                        </button>
                    </td>
                </tr>
            `;
        });
    }
    
    // Función para editar producto
    window.editarProducto = function(id) {
        const formData = new FormData();
        formData.append('Accion', 'Buscar');
        formData.append('id', id);
        
        fetch('registrar.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('id').value = data.data.id;
                document.getElementById('codigo').value = data.data.codigo;
                document.getElementById('producto').value = data.data.producto;
                document.getElementById('precio').value = data.data.precio;
                document.getElementById('cantidad').value = data.data.cantidad;
                
                modoEdicion = true;
                btnRegistrar.textContent = 'Actualizar';
                btnRegistrar.className = 'btn btn-warning';
                btnCancelar.style.display = 'block';
            }
        });
    };
    
    // Función para buscar producto
    window.buscarProducto = function(id) {
        const formData = new FormData();
        formData.append('Accion', 'Buscar');
        formData.append('id', id);
        
        fetch('registrar.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    title: 'Detalles del Producto',
                    html: `
                        <p><strong>ID:</strong> ${data.data.id}</p>
                        <p><strong>Código:</strong> ${data.data.codigo}</p>
                        <p><strong>Producto:</strong> ${data.data.producto}</p>
                        <p><strong>Precio:</strong> $${data.data.precio}</p>
                        <p><strong>Cantidad:</strong> ${data.data.cantidad}</p>
                    `,
                    icon: 'info'
                });
            }
        });
    };
    
    // Cancelar edición
    btnCancelar.addEventListener('click', cancelarEdicion);
    
    function cancelarEdicion() {
        formProducto.reset();
        modoEdicion = false;
        btnRegistrar.textContent = 'Registrar';
        btnRegistrar.className = 'btn btn-primary';
        btnCancelar.style.display = 'none';
    }
});