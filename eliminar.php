<?php
include("conexion.php");

$id = $_GET['id'];

$conexion->query("UPDATE estudiantes SET estado=0 WHERE id=$id");

header("Location: index.php");
?>