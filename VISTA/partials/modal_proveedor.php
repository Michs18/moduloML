<!-- Modal Proveedor -->
<div class="modal fade" id="modalProveedor" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="../CONTROLADOR/ProveedorController.php">
      <div class="modal-header">
        <h5 class="modal-title" id="tituloProveedor">Agregar Proveedor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="accion" id="accionProveedor" value="insertar">
        <input type="hidden" name="id" id="idProveedor">
        <input name="nombre" id="nombreProveedor" placeholder="Nombre" class="form-control mb-2">
        <input name="telefono" id="telefonoProveedor" placeholder="Teléfono" class="form-control mb-2">
        <input name="empresa" id="empresaProveedor" placeholder="Empresa" class="form-control mb-2">
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="submit">💾 Guardar</button>
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancelar</button>
      </div>
    </form>
  </div>
</div>
<!-- Modal Editar Proveedor -->
<div class="modal fade" id="modalEditarProveedor" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" action="../CONTROLADOR/ProveedorController.php">
        <input type="hidden" name="accion" value="actualizar">
        <input type="hidden" name="id" id="proveedor-id">
        <div class="modal-header">
          <h5 class="modal-title">Editar Proveedor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input name="nombre" id="proveedor-nombre" class="form-control mb-2" placeholder="Nombre">
          <input name="telefono" id="proveedor-telefono" class="form-control mb-2" placeholder="Teléfono">
          <input name="empresa" id="proveedor-empresa" class="form-control mb-2" placeholder="Empresa">
        </div>
        <div class="modal-footer">
          <button class="btn btn-success">💾 Guardar</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>
