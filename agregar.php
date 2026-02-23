<?php
include("conexion.php");

if($_POST){
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $carrera = $_POST['carrera'];

    $conexion->query("INSERT INTO estudiantes (nombre, correo, carrera) 
                      VALUES ('$nombre','$correo','$carrera')");
    
    header("Location: index.php");
}
?>

<h2>Agregar Estudiante</h2>

<form method="POST">
Nombre: <input type="text" name="nombre" required><br><br>
Correo: <input type="email" name="correo" required><br><br>
Carrera: <input type="text" name="carrera" required><br><br>
<input type="submit" value="Guardar">
</form>