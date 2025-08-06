<?php include '../MODELO/conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
    <!-- Bootstrap 5 desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <h2 class="mb-4">Agregar Producto</h2>

    <form action="insertar_producto.php" method="POST">
        <div class="mb-3">
            <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
        </div>

        <div class="mb-3">
            <input type="number" name="precio" class="form-control" placeholder="Precio" required>
        </div>

        <div class="mb-3">
            <input type="number" name="cantidad" class="form-control" placeholder="Cantidad" required>
        </div>

        <div class="mb-3">
            <input type="text" name="presentacion" class="form-control" placeholder="Presentación" required>
        </div>

        <div class="mb-3">
            <textarea name="descripcion" class="form-control" placeholder="Descripción" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <input type="text" name="lote" class="form-control" placeholder="Lote" required>
        </div>

        <div class="mb-3">
            <label for="f_vencimiento" class="form-label">Fecha de Vencimiento</label>
            <input type="date" name="f_vencimiento" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Guardar
        </button>

        <a href="../VISTA/index.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </form>
</div>

</body>
</html>
