<?php
$host = "localhost";
$dbname = "modulos_hieribal";
$usuario = "root"; // cambia si tu usuario es diferente
$contrasena = "";  // cambia si tienes contraseña

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usuario, $contrasena);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

?>