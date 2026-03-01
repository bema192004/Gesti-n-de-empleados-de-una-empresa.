<?php
require_once __DIR__ . '/../database.php';

function obtenerEmpleados(){
    global $conexion;

    $sql = "SELECT * FROM empleados";
    $resultado = $conexion->query($sql);

    if(!$resultado){
        die("Error en consulta: " . $conexion->error);
    }

    return $resultado;
}

function crearEmpleado($datos){
    global $conexion;

    $stmt = $conexion->prepare("INSERT INTO empleados 
    (nombre, apellido, email, telefono, puesto, departamento, salario, fecha_ingreso, estado, direccion)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if(!$stmt){
        die("Error prepare: " . $conexion->error);
    }

    $stmt->bind_param("ssssssdsss",
        $datos['nombre'],
        $datos['apellido'],
        $datos['email'],
        $datos['telefono'],
        $datos['puesto'],
        $datos['departamento'],
        $datos['salario'],
        $datos['fecha_ingreso'],
        $datos['estado'],
        $datos['direccion']
    );

    return $stmt->execute();
}

function obtenerEmpleado($id){
    global $conexion;

    $stmt = $conexion->prepare("SELECT * FROM empleados WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultado = $stmt->get_result();
    return $resultado->fetch_assoc();
}

function actualizarEmpleado($datos){
    global $conexion;

    $stmt = $conexion->prepare("UPDATE empleados SET 
        nombre=?, apellido=?, email=?, telefono=?, puesto=?, 
        departamento=?, salario=?, fecha_ingreso=?, estado=?, direccion=?
        WHERE id=?");

    $stmt->bind_param("ssssssdsssi",
        $datos['nombre'],
        $datos['apellido'],
        $datos['email'],
        $datos['telefono'],
        $datos['puesto'],
        $datos['departamento'],
        $datos['salario'],
        $datos['fecha_ingreso'],
        $datos['estado'],
        $datos['direccion'],
        $datos['id']
    );

    return $stmt->execute();
}

function eliminarEmpleado($id){
    global $conexion;

    $stmt = $conexion->prepare("DELETE FROM empleados WHERE id=?");
    $stmt->bind_param("i", $id);

    return $stmt->execute();
}

?>