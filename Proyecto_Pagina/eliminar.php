<?php
require_once 'database.php';
require_once 'includes/funciones.php';

// verificar si existe el id
if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: index.php");
    exit;
}

// convertir a entero por seguridad
$id = intval($_GET['id']);

// eliminar empleado
$resultado = eliminarEmpleado($id);

// verificar resultado
if($resultado){
    header("Location: index.php");
    exit;
} else {
    echo "Error al eliminar empleado";
}
?>