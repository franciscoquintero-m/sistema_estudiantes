<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistema de Estudiantes</title>
</head>
<body>

<h2>Lista de Estudiantes</h2>
<a href="agregar.php">Agregar Estudiante</a>
<br><br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Correo</th>
    <th>Carrera</th>
    <th>Acciones</th>
</tr>

<?php
$resultado = $conexion->query("SELECT * FROM estudiantes WHERE estado=1");

while($fila = $resultado->fetch_assoc()){
?>
<tr>
    <td><?php echo $fila['id']; ?></td>
    <td><?php echo $fila['nombre']; ?></td>
    <td><?php echo $fila['correo']; ?></td>
    <td><?php echo $fila['carrera']; ?></td>
    <td>
        <a href="editar.php?id=<?php echo $fila['id']; ?>">Editar</a>
        <a href="eliminar.php?id=<?php echo $fila['id']; ?>">Eliminar</a>
    </td>
</tr>
<?php } ?>

</table>
</body>
</html>