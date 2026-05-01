<?php
$host     = "localhost";
$usuario  = "root";       
$password = "";           
$base     = "biblioteca_digital";

$conexion = new mysqli($host, $usuario, $password, $base);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>