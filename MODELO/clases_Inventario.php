<?php
require_once "../MODELO/conexion.php";

class Inventario {
    public $codigo;
    public $nombre_producto;
    public $stock;

    public function __construct($codigo, $nombre_producto, $stock) {
        $this->codigo = $codigo;
        $this->nombre_producto = $nombre_producto;
        $this->stock = $stock;
    }

    public function guardar($conexion) {
        $sql = "INSERT INTO inventario (codigo, nombre_producto, stock) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$this->codigo, $this->nombre_producto, $this->stock]);
    }

    public function agregarStock($cantidad) {
        $this->stock += $cantidad;
    }

    public function reducirStock($cantidad) {
        if ($cantidad <= $this->stock) {
            $this->stock -= $cantidad;
        } else {
            echo "No hay suficiente stock para retirar $cantidad unidades.";
        }
    }
}

// Cargar inventarios
$inventarios = [];
$stmt = $conexion->query("SELECT * FROM inventario");
while ($row = $stmt->fetch()) {
    $inventarios[] = new Inventario($row['codigo'], $row['nombre_producto'], $row['stock']);
}
?>
