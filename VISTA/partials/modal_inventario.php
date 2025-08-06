<!-- Modal Inventario (Agregar / Editar) -->
<div class="modal fade" id="modalInventario" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="../CONTROLADOR/InventarioController.php">
      <div class="modal-header">
        <h5 class="modal-title" id="tituloInventario">Agregar Inventario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="accion" id="accionInventario" value="insertar">
        <input type="hidden" name="id" id="idInventario">


        <input name="codigo" id="codigoInventario" placeholder="Código" class="form-control mb-2">
        <input name="nombre_producto" id="nombreInventario" placeholder="Nombre del Producto" class="form-control mb-2">
        <input name="stock" id="stockInventario" placeholder="Stock" class="form-control mb-2">
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="submit">💾 Guardar</button>
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancelar</button>
      </div>
    </form>
  </div>
</div>
