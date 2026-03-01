<?php
require_once 'database.php';
require_once 'includes/funciones.php';

// obtener empleados
$empleados = obtenerEmpleados();

// verificar resultado
if(!$empleados){
    die("Error al obtener empleados");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Empleados</title>
    <link rel="stylesheet" href="build/css/style.css">
</head>
<body>

<h1>Lista de Empleados</h1>

<a href="crear.php">Agregar Empleado</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Puesto</th>
        <th>Salario</th>
        <th>Acciones</th>
    </tr>

    <?php if($empleados->num_rows > 0): ?>
        <?php while($emp = $empleados->fetch_assoc()): ?>
        <tr>
            <td><?= $emp['id']; ?></td>

            <td>
                <?= htmlspecialchars($emp['nombre'] . " " . $emp['apellido']); ?>
            </td>

            <td>
                <?= htmlspecialchars($emp['puesto']); ?>
            </td>

            <td>
                $<?= number_format($emp['salario'], 2); ?>
            </td>

            <td>
                <a href="editar.php?id=<?= $emp['id']; ?>">Editar</a> |
                <a href="eliminar.php?id=<?= $emp['id']; ?>" 
                   onclick="return confirm('¿Eliminar este empleado?');">
                   Eliminar
                </a>
            </td>

        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">No hay empleados registrados</td>
        </tr>
    <?php endif; ?>

</table>

</body>
</html>