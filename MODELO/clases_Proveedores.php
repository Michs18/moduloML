<?php
require_once "../MODELO/conexion.php";

class Proveedor {
    public $nombre;
    public $telefono;
    public $empresa;

    public function __construct($nombre, $telefono, $empresa) {
        $this->nombre = $nombre;
        $this->telefono = $telefono;
        $this->empresa = $empresa;
    }

    public function guardar($conexion) {
        $sql = "INSERT INTO proveedores (nombre, telefono, empresa) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$this->nombre, $this->telefono, $this->empresa]);
    }

    public function getInfoContacto() {
        return "Proveedor: $this->nombre - Tel: $this->telefono - Empresa: $this->empresa";
    }
}

// Cargar proveedores
$proveedores = [];
$stmt = $conexion->query("SELECT * FROM proveedores");
while ($row = $stmt->fetch()) {
    $proveedores[] = new Proveedor($row['nombre'], $row['telefono'], $row['empresa']);
}
?>
