<?php
$host = "sql111.infinityfree.com";
$user = "if0_39591711";
$pass = "BCIDtdcsWxO"; 
$db = "if0_39591711_crud_php";

$conexion = new mysqli($host, $user, $pass, $db);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
