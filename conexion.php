<?php

$server = "localhost";
$user = "JPaulino";
$pass = "joshua01072009";
$db = "computo";

$conexion = new mysqli($server, $user, $pass, $db);

if ($conexion->connect_errno) {
    die("Conexión fallida: " . $conexion->connect_error);
} else {
    echo "Conexión exitosa";
}
?>

