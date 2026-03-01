<?php
require_once 'database.php';
require_once 'includes/funciones.php';

// verificar si existe el id
if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$empleado = obtenerEmpleado($id);

// verificar si existe el empleado
if(!$empleado){
    echo "Empleado no encontrado";
    exit;
}

// actualizar empleado
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $_POST['id'] = $id;

    $resultado = actualizarEmpleado($_POST);

    if($resultado){
        header("Location: index.php");
        exit;
    } else {
        echo "Error al actualizar empleado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Empleado</title>
    <link rel="stylesheet" href="build/css/style.css">
</head>
<body>

<h1>Editar Empleado</h1>

<a href="index.php">Volver</a>

<form method="POST">

    <input type="text" name="nombre" 
    value="<?php echo htmlspecialchars($empleado['nombre']); ?>" required>
    <br><br>

    <input type="text" name="apellido" 
    value="<?php echo htmlspecialchars($empleado['apellido']); ?>" required>
    <br><br>

    <input type="email" name="email" 
    value="<?php echo htmlspecialchars($empleado['email']); ?>" required>
    <br><br>

    <input type="text" name="telefono" 
    value="<?php echo htmlspecialchars($empleado['telefono']); ?>">
    <br><br>

    <input type="text" name="puesto" 
    value="<?php echo htmlspecialchars($empleado['puesto']); ?>">
    <br><br>

    <input type="text" name="departamento" 
    value="<?php echo htmlspecialchars($empleado['departamento']); ?>">
    <br><br>

    <input type="number" step="0.01" name="salario" 
    value="<?php echo htmlspecialchars($empleado['salario']); ?>">
    <br><br>

    <input type="date" name="fecha_ingreso" 
    value="<?php echo htmlspecialchars($empleado['fecha_ingreso']); ?>">
    <br><br>

    <input type="text" name="estado" 
    value="<?php echo htmlspecialchars($empleado['estado']); ?>">
    <br><br>

    <input type="text" name="direccion" 
    value="<?php echo htmlspecialchars($empleado['direccion']); ?>">
    <br><br>

    <button type="submit">Actualizar</button>

</form>

</body>
</html>