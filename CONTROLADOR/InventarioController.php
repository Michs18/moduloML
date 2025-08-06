<?php
require_once '../MODELO/conexion.php';
require_once '../MODELO/clases_Inventario.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['accion']) && $_GET['accion'] == 'eliminar' && isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $stmt = $conexion->prepare("DELETE FROM inventario WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: ../VISTA/index.php");
        exit;
    } catch (PDOException $e) {
        echo "Error al eliminar el inventario: " . $e->getMessage();
    }
}

elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    $codigo = $_POST['codigo'] ?? '';
    $nombre_producto = $_POST['nombre_producto'] ?? '';
    $stock = $_POST['stock'] ?? 0;

    if ($_POST['accion'] == 'insertar') {
        try {
            $inventario = new Inventario($codigo, $nombre_producto, $stock);
            $inventario->guardar($conexion);
            header("Location: ../VISTA/index.php");
            exit;
        } catch (PDOException $e) {
            echo "Error al insertar inventario: " . $e->getMessage();
        }
    }
    elseif ($_POST['accion'] == 'actualizar' && isset($_POST['id'])) {
        $id = $_POST['id'];
        try {
            $stmt = $conexion->prepare("UPDATE inventario SET codigo=?, nombre_producto=?, stock=? WHERE id=?");
            $stmt->execute([$codigo, $nombre_producto, $stock, $id]);
            header("Location: ../VISTA/index.php");
            exit;
        } catch (PDOException $e) {
            echo "Error al actualizar inventario: " . $e->getMessage();
        }
    } else {
        echo "Acción POST no válida o falta el ID.";
    }
}

else {
    echo "Acción no válida o ID no especificado.";
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] == 'actualizar') {
    $id = $_POST['id'];
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre_producto'];
    $stock = $_POST['stock'];

    try {
        $stmt = $conexion->prepare("UPDATE inventario SET codigo = ?, nombre_producto = ?, stock = ? WHERE id = ?");
        $stmt->execute([$codigo, $nombre, $stock, $id]);

        header("Location: ../VISTA/index.php");
        exit;
    } catch (PDOException $e) {
        echo "Error al actualizar inventario: " . $e->getMessage();
    }
}