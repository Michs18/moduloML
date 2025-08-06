<?php
require_once '../MODELO/conexion.php';
$id = $_GET['id'] ?? null;
$dato = null;

if ($id) {
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $dato = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $id ? 'Editar' : 'Agregar' ?> Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4><?= $id ? 'Editar' : 'Agregar' ?> Producto</h4>
        </div>
        <div class="card-body">
            <form method="post" action="../CONTROLADOR/acciones.php">
                <input type="hidden" name="accion" value="<?= $id ? 'actualizar' : 'insertar' ?>">
                <input type="hidden" name="tabla" value="producto">
                <input type="hidden" name="id" value="<?= $dato['id'] ?? '' ?>">

                <div class="mb-3"><label>Nombre</label><input name="nombre" class="form-control" value="<?= $dato['nombre'] ?? '' ?>"></div>
                <div class="mb-3"><label>Precio</label><input name="precio" class="form-control" value="<?= $dato['precio'] ?? '' ?>"></div>
                <div class="mb-3"><label>Cantidad</label><input name="cantidad" class="form-control" value="<?= $dato['cantidad'] ?? '' ?>"></div>
                <div class="mb-3"><label>Presentación</label><input name="presentacion" class="form-control" value="<?= $dato['presentacion'] ?? '' ?>"></div>
                <div class="mb-3"><label>Descripción</label><textarea name="descripcion" class="form-control"><?= $dato['descripcion'] ?? '' ?></textarea></div>
                <div class="mb-3"><label>Lote</label><input name="lote" class="form-control" value="<?= $dato['lote'] ?? '' ?>"></div>
                <div class="mb-3"><label>Fecha de Vencimiento</label><input type="date" name="f_vencimiento" class="form-control" value="<?= $dato['f_vencimiento'] ?? '' ?>"></div>

                <button type="submit" class="btn btn-success">💾 Guardar</button>
                <a href="../VISTA/index.php" class="btn btn-secondary">⬅️ Volver</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
