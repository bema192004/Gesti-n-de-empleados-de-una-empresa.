<?php

$server = "localhost";
$user = "emmanuel_2022110083";
$pss = "2022110083";
$db = "empresa";

$conexion = new mysqli($server, $user, $pss, $db);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}   
?>