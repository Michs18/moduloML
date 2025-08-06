<?php
require_once '../MODELO/conexion.php';
$id = $_GET['id'] ?? null;
$dato = null;

if ($id) {
    $stmt = $conexion->prepare("SELECT * FROM proveedores WHERE id = ?");
    $stmt->execute([$id]);
    $dato = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $id ? 'Editar' : 'Agregar' ?> Proveedor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4><?= $id ? 'Editar' : 'Agregar' ?> Proveedor</h4>
        </div>
        <div class="card-body">
            <form method="post" action="../CONTROLADOR/acciones.php">
                <input type="hidden" name="accion" value="<?= $id ? 'actualizar' : 'insertar' ?>">
                <input type="hidden" name="tabla" value="proveedor">
                <input type="hidden" name="id" value="<?= $dato['id'] ?? '' ?>">

                <div class="mb-3"><label>Nombre</label><input name="nombre" class="form-control" value="<?= $dato['nombre'] ?? '' ?>"></div>
                <div class="mb-3"><label>Teléfono</label><input name="telefono" class="form-control" value="<?= $dato['telefono'] ?? '' ?>"></div>
                <div class="mb-3"><label>Empresa</label><input name="empresa" class="form-control" value="<?= $dato['empresa'] ?? '' ?>"></div>

                <button type="submit" class="btn btn-success">💾 Guardar</button>
                <a href="../VISTA/index.php" class="btn btn-secondary">⬅️ Volver</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
