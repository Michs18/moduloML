<?php
require_once '../MODELO/conexion.php';
require_once '../MODELO/clases_Producto.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['accion']) && $_GET['accion'] == 'eliminar' && isset($_GET['id'])) {
    // Eliminar producto
    $id = $_GET['id'];

    try {
        $stmt = $conexion->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: ../VISTA/index.php");
        exit;
    } catch (PDOException $e) {
        echo "Error al eliminar el producto: " . $e->getMessage();
    }

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    
    if ($_POST['accion'] === 'insertar') {
        // Insertar producto
        $producto = new Producto(
            $_POST['nombre'],
            $_POST['precio'],
            $_POST['cantidad'],
            $_POST['presentacion'],
            $_POST['descripcion'],
            $_POST['lote'],
            $_POST['f_vencimiento']
            
        );
       
        $producto->guardar($conexion);
        header("Location: ../VISTA/index.php");
        exit;

    } elseif ($_POST['accion'] === 'actualizar' && isset($_POST['id'])) {
        // Actualizar producto
        $id = $_POST['id'];

        try {
            $stmt = $conexion->prepare("UPDATE productos SET nombre=?, precio=?, cantidad=?, presentacion=?, descripcion=?, lote=?, f_vencimiento=? WHERE id=?");
            $stmt->execute([
                $_POST['nombre'],
                $_POST['precio'],
                $_POST['cantidad'],
                $_POST['presentacion'],
                $_POST['descripcion'],
                $_POST['lote'],
                $_POST['f_vencimiento'],
                $id
            ]);
            header("Location: ../VISTA/index.php");
            exit;
        } catch (PDOException $e) {
            echo "Error al actualizar el producto: " . $e->getMessage();
        }

    } else {
        echo "Acción POST no válida o falta el ID.";
    }

} else {
    echo "Acción no válida o ID no especificado.";
}
