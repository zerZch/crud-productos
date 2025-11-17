document.addEventListener('DOMContentLoaded', function() {
    const formProducto = document.getElementById('formProducto');
    const btnRegistrar = document.getElementById('btnRegistrar');
    const btnCancelar = document.getElementById('btnCancelar');
    const inputBuscarCodigo = document.getElementById('inputBuscarCodigo');
    const btnBuscarCodigo = document.getElementById('btnBuscarCodigo');
    const btnLimpiarBusqueda = document.getElementById('btnLimpiarBusqueda');
    const alertaBusqueda = document.getElementById('alertaBusqueda');
    let modoEdicion = false;
    let enBusqueda = false;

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

    // ============== FUNCIONALIDAD DE BÚSQUEDA ==============

    /**
     * Busca productos por código
     */
    window.buscarPorCodigo = function() {
        const codigo = inputBuscarCodigo.value.trim();

        if (!codigo) {
            Swal.fire({
                icon: 'warning',
                title: 'Búsqueda vacía',
                text: 'Por favor ingrese un código para buscar'
            });
            return;
        }

        const formData = new FormData();
        formData.append('Accion', 'BuscarPorCodigo');
        formData.append('codigo', codigo);

        fetch('registrar.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.length > 0) {
                enBusqueda = true;
                btnLimpiarBusqueda.style.display = 'block';

                // Mostrar alerta de búsqueda exitosa
                alertaBusqueda.innerHTML = `
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>¡Búsqueda exitosa!</strong> Se encontraron ${data.data.length} producto(s) con código "${codigo}"
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                alertaBusqueda.style.display = 'block';

                // Mostrar resultados
                mostrarTabla(data.data);
            } else {
                // No se encontraron resultados
                alertaBusqueda.innerHTML = `
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong>Sin resultados</strong> No se encontraron productos con código "${codigo}"
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                alertaBusqueda.style.display = 'block';

                // Limpiar tabla
                document.getElementById('tablaProductos').innerHTML = '';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al buscar productos: ' + error.message
            });
        });
    };

    /**
     * Limpia la búsqueda y muestra todos los productos
     */
    window.limpiarBusqueda = function() {
        enBusqueda = false;
        inputBuscarCodigo.value = '';
        alertaBusqueda.innerHTML = '';
        alertaBusqueda.style.display = 'none';
        btnLimpiarBusqueda.style.display = 'none';
        ListarProductos();
    };

    // Evento: Buscar cuando se presiona Enter en el campo de búsqueda
    inputBuscarCodigo.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            buscarPorCodigo();
        }
    });

    // Evento: Botón Buscar
    btnBuscarCodigo.addEventListener('click', buscarPorCodigo);

    // Evento: Botón Limpiar Búsqueda
    btnLimpiarBusqueda.addEventListener('click', limpiarBusqueda);

    /**
     * Actualiza la lista después de guardar o modificar
     * para que se refleje en la búsqueda actual
     */
    const actualizarListaDespuesDeOperacion = function() {
        if (enBusqueda) {
            const codigo = inputBuscarCodigo.value.trim();
            if (codigo) {
                buscarPorCodigo();
            }
        } else {
            ListarProductos();
        }
    };

    // Incorporar la actualización inteligente en las operaciones CRUD
    const originalFormProductoOnSubmit = formProducto.onsubmit;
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
                        actualizarListaDespuesDeOperacion();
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
                        actualizarListaDespuesDeOperacion();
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
});