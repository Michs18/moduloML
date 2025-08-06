<!-- Modal Producto -->
<div class="modal fade" id="modalProducto" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="../CONTROLADOR/ProductoController.php">
      <div class="modal-header">
        <h5 class="modal-title" id="tituloProducto">Agregar Producto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="accion" id="accionProducto" value="insertar">
        <input type="hidden" name="id" id="idProducto">
        <input name="nombre" id="nombreProducto" placeholder="Nombre" class="form-control mb-2">
        <input name="precio" id="precioProducto" placeholder="Precio" class="form-control mb-2">
        <input name="cantidad" id="cantidadProducto" placeholder="Cantidad" class="form-control mb-2">
        <input name="presentacion" id="presentacionProducto" placeholder="Presentación" class="form-control mb-2">
        <textarea name="descripcion" id="descripcionProducto" placeholder="Descripción" class="form-control mb-2"></textarea>
        <input name="lote" id="loteProducto" placeholder="Lote" class="form-control mb-2">
        <input type="date" name="f_vencimiento" id="vencimientoProducto" class="form-control mb-2">
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="submit">💾 Guardar</button>
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancelar</button>
      </div>
    </form>
  </div>
</div>
