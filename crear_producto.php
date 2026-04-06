<?php
include("conexion.php");
$nombre = $_POST['nombre'];
$precio = $_POST['precio'];

$conn->query("INSERT INTO productos (nombre, precio) VALUES ('$nombre','$precio')");
echo "Producto creado";
?>