// === PRODUCTO ===
function cargarDatosEditar(producto) {
    document.getElementById('tituloProducto').innerText = 'Editar Producto';
    document.getElementById('accionProducto').value = 'actualizar';
    document.getElementById('idProducto').value = producto.id;
    document.getElementById('nombreProducto').value = producto.nombre;
    document.getElementById('precioProducto').value = producto.precio;
    document.getElementById('cantidadProducto').value = producto.cantidad;
    document.getElementById('presentacionProducto').value = producto.presentacion;
    document.getElementById('descripcionProducto').value = producto.descripcion;
    document.getElementById('loteProducto').value = producto.lote;
    document.getElementById('vencimientoProducto').value = producto.f_vencimiento;

    new bootstrap.Modal(document.getElementById('modalProducto')).show();
}

// === INVENTARIO ===
function cargarEditarInventario(inventario) {
    document.getElementById('tituloInventario').innerText = 'Editar Inventario';
    document.getElementById('accionInventario').value = 'actualizar';
    document.getElementById('idInventario').value = inventario.id;
    document.getElementById('codigoInventario').value = inventario.codigo;
    document.getElementById('nombreInventario').value = inventario.nombre_producto;
    document.getElementById('stockInventario').value = inventario.stock;

    new bootstrap.Modal(document.getElementById('modalInventario')).show();
}


// === PROVEEDOR ===
function cargarEditarProveedor(p) {
    document.getElementById('proveedor-id').value = p.id;
    document.getElementById('proveedor-nombre').value = p.nombre;
    document.getElementById('proveedor-telefono').value = p.telefono;
    document.getElementById('proveedor-empresa').value = p.empresa;

    new bootstrap.Modal(document.getElementById('modalEditarProveedor')).show();
}
