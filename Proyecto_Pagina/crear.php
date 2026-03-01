<?php
require_once 'database.php';
require_once 'includes/funciones.php';

$error = false;

// verificar si se envió el formulario
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    // validar campos obligatorios
    if(empty($_POST['nombre']) || empty($_POST['apellido']) || empty($_POST['email'])){
        $error = "Nombre, apellido y email son obligatorios";
    } else {

        // crear empleado
        $resultado = crearEmpleado($_POST);

        if($resultado){
            header("Location: index.php");
            exit;
        } else {
            $error = "Error al crear empleado";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Empleado</title>
    <link rel="stylesheet" href="build/css/style.css">
</head>
<body>

<h1>Agregar Empleado</h1>

<a href="index.php">Volver</a>

<?php if($error): ?>
    <p style="color:red;">
        <?php echo $error; ?>
    </p>
<?php endif; ?>

<form method="POST" onsubmit="return validarFormulario();">

    <input type="text" name="nombre" placeholder="Nombre" required>
    <br><br>

    <input type="text" name="apellido" placeholder="Apellido" required>
    <br><br>

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="text" name="telefono" placeholder="Teléfono">
    <br><br>

    <input type="text" name="puesto" placeholder="Puesto">
    <br><br>

    <input type="text" name="departamento" placeholder="Departamento">
    <br><br>

    <input type="number" step="0.01" name="salario" placeholder="Salario">
    <br><br>

    <input type="date" name="fecha_ingreso">
    <br><br>

    <input type="text" name="estado" placeholder="Estado">
    <br><br>

    <input type="text" name="direccion" placeholder="Dirección">
    <br><br>

    <button type="submit">Guardar</button>

</form>

<script src="build/js/validations.js"></script>

</body>
</html>