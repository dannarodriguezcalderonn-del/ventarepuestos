<?php
include("conexion.php");
 
$nombre = $_POST['nombre'];
$celular = $_POST['celular'];
$correo = $_POST['correo'];
 
$sql = "INSERT INTO contacto (nombre, celular, correo)
        VALUES ('$nombre', '$celular', '$correo')";
 
if ($conn->query($sql) === TRUE) {
    header("Location: VENTAREPUESTOS.php");
} else {
    echo "Error: " . $conn->error;
}
 
$conn->close();
?>