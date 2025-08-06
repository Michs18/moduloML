<?php
require_once '../MODELO/conexion.php';
require_once '../MODELO/clases_Inventario.php';
require_once '../MODELO/clases_Producto.php';
require_once '../MODELO/clases_Proveedores.php';

$mensaje = $_GET['mensaje'] ?? null;

$cantidadProductos = $conexion->query("SELECT COUNT(*) FROM productos")->fetchColumn();
$cantidadInventario = $conexion->query("SELECT COUNT(*) FROM inventario")->fetchColumn();
$cantidadProveedores = $conexion->query("SELECT COUNT(*) FROM proveedores")->fetchColumn();

if ($cantidadProductos == 0) {
    $producto = new Producto('COMPLEJO B', 200000, 2, 'Capsulas', 'Vitaminas necesarias para el cuerpo', 'L234567', 2027-12-31);
    $producto->guardar($conexion);
}
if ($cantidadInventario == 0) {
    $inventario = new Inventario("C123", "COMPLEJO B", 10);
    $inventario->guardar($conexion);
}
if ($cantidadProveedores == 0) {
    $proveedor = new Proveedor("Juliana Lugo", "3125558888", "calle 72 b sur #56 - 78");
    $proveedor->guardar($conexion);
}

$productos = $conexion->query("SELECT * FROM productos")->fetchAll(PDO::FETCH_ASSOC);
$inventarios = $conexion->query("SELECT * FROM inventario")->fetchAll(PDO::FETCH_ASSOC);
$proveedores = $conexion->query("SELECT * FROM proveedores")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Tienda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="container py-5">
    <h1 class="mb-4"> Sistema de Inventario</h1>

    <?php if ($mensaje): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?= htmlspecialchars($mensaje) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
      </div>
    <?php endif; ?>

    <div class="mb-4">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProducto"> Agregar Producto</button>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalInventario">Agregar Inventario</button>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProveedor"> Agregar Proveedor</button>
    </div>

    <h2>Productos</h2>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Cantidad</th><th>Presentación</th><th>Descripcion</th><th>Lote</th><th>Fecha de Vencimiento</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['nombre'] ?></td>
                <td>$<?= number_format($p['precio'], 0) ?></td>
                <td><?= $p['cantidad'] ?></td>
                <td><?= $p['presentacion'] ?></td>
                <td><?= $p['descripcion'] ?></td>
                <td><?= $p['lote'] ?></td>
                <td><?= isset ($p['f_vencimiento'])?$p ['f_vencimiento'] : 'Sin fecha'?>
                </td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick='cargarDatosEditar(<?= json_encode($p) ?>)'> Actualizar </button>
                    <a href="../CONTROLADOR/ProductoController.php?accion=eliminar&id=<?= $p['id'] ?>&mensaje=Producto eliminado correctamente" class="btn btn-danger btn-sm">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Inventario</h2>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr><th>ID</th><th>Código</th><th>Producto</th><th>Stock</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        <?php foreach ($inventarios as $i): ?>
            <tr>
                <td><?= $i['id'] ?></td>
                <td><?= $i['codigo'] ?></td>
                <td><?= $i['nombre_producto'] ?></td>
                <td><?= $i['stock'] ?></td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick='cargarEditarInventario(<?= json_encode($i) ?>)'>Actualizar</button>
                    <a href="../CONTROLADOR/InventarioController.php?accion=eliminar&id=<?= $i['id'] ?>&mensaje=Inventario eliminado correctamente" class="btn btn-danger btn-sm">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Proveedores</h2>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Empresa</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        <?php foreach ($proveedores as $prov): ?>
            <tr>
                <td><?= $prov['id'] ?></td>
                <td><?= $prov['nombre'] ?></td>
                <td><?= $prov['telefono'] ?></td>
                <td><?= $prov['empresa'] ?></td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick='cargarEditarProveedor(<?= json_encode($prov) ?>)'>Actualizar</button>
                    <a href="../CONTROLADOR/ProveedorController.php?accion=eliminar&id=<?= $prov['id'] ?>&mensaje=Proveedor eliminado correctamente" class="btn btn-danger btn-sm">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?php include 'partials/modal_producto.php'; ?>
    <?php include 'partials/modal_inventario.php'; ?>
    <?php include 'partials/modal_proveedor.php'; ?>

    <script src="js/scripts.js"></script>
</body>
</html>