<?php
require_once "../MODELO/conexion.php";

class Producto {
    public $nombre;
    public $precio;
    public $cantidad;
    public $presentacion;
    public $descripcion;
    public $lote;
    public $f_Vencimiento;

    public function __construct($nombre, $precio, $cantidad, $presentacion, $descripcion, $lote, $f_Vencimiento) {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->cantidad = $cantidad;
        $this->presentacion = $presentacion;
        $this->descripcion = $descripcion;
        $this->lote = $lote;
        $this->f_Vencimiento = $f_Vencimiento;
    }

    public function guardar($conexion) {
        $stmt = $conexion->prepare("INSERT INTO productos (nombre, precio, cantidad, presentacion, descripcion, lote, f_Vencimiento) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $this->nombre,
            $this->precio,
            $this->cantidad,
            $this->presentacion,
            $this->descripcion,
            $this->lote,
            $this->f_Vencimiento
        ]);
    }

    public function getSubtotal() {
        return $this->precio * $this->cantidad;
    }
}

// Cargar productos
$productos = [];
$stmt = $conexion->query("SELECT * FROM productos");
while ($row = $stmt->fetch()) {
    $productos[] = new Producto(
        $row['nombre'],
        $row['precio'],
        $row['cantidad'],
        $row['presentacion'],
        $row['descripcion'],
        $row['lote'],
        $row['f_Vencimiento']
    );
}
?>

