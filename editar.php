<?php
include("conexion.php");

$id = $_GET['id'];
$resultado = $conexion->query("SELECT * FROM estudiantes WHERE id=$id");
$fila = $resultado->fetch_assoc();

if($_POST){
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $carrera = $_POST['carrera'];

    $conexion->query("UPDATE estudiantes 
                      SET nombre='$nombre', correo='$correo', carrera='$carrera'
                      WHERE id=$id");

    header("Location: index.php");
}
?>

<h2>Editar Estudiante</h2>

<form method="POST">
Nombre: <input type="text" name="nombre" value="<?php echo $fila['nombre']; ?>" required><br><br>
Correo: <input type="email" name="correo" value="<?php echo $fila['correo']; ?>" required><br><br>
Carrera: <input type="text" name="carrera" value="<?php echo $fila['carrera']; ?>" required><br><br>
<input type="submit" value="Actualizar">
</form>