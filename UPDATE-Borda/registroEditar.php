<?php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$basededatos = "biblioBD6";

$conexion = new mysqli($servidor, $usuario, $contrasena, $basededatos);

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$id = $_POST['CI'];
$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$grado = $_POST['grado'];
$paralelo = $_POST['paralelo'];
$nivel = $_POST['nivel'];

$sql = "UPDATE lector SET 
        nombre='$nombre',
        telefono='$telefono',
        grado='$grado',
        paralelo='$paralelo',
        nivel='$nivel'
        WHERE CI='$id'";

if ($conexion->query($sql) === TRUE) {
    echo "El lector se editó exitosamente :)";
} else {
    echo "Error: " . $conexion->error;
}
$conexion->close();
?>
<br><br>
<a href="lectores.php">Volver a la lista</a>
