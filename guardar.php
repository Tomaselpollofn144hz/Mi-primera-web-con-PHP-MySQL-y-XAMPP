<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$curso = $_POST['curso'];

$sql = "INSERT INTO estudiantes1 (nombre, correo, curso)
    VALUES ('$nombre', '$correo', '$curso')";

if (mysqli_query($conexion, $sql)) {
    echo "Datos guardados correctamente";
} else {
    echo "Error al guardar los datos: " . mysqli_error($conexion);
}
?>