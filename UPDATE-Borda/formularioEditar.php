<?php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$basededatos = "biblioBD6";

$conexion = new mysqli($servidor, $usuario, $contrasena, $basededatos);

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
$id = $_GET['CI'];

$sql = "SELECT * FROM lector WHERE CI = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();

$resultado = $stmt->get_result();

if ($fila = $resultado->fetch_assoc()) {

    $nombre = $fila['nombre'];
    $telefono = $fila['telefono'];
    $grado = $fila['grado'];
    $paralelo = $fila['paralelo'];
    $nivel = $fila['nivel'];

} else {
    die("El lector no existe.");
}

$stmt->close();
$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar lector</title>
</head>

<body>

    <h2>Editar lector</h2>

    <form action="registroEditar.php" method="post">

        <input type="hidden" name="CI" value="<?= htmlspecialchars($id) ?>">

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre"
        value="<?= htmlspecialchars($nombre) ?>" required>
        <br><br>

        <label for="telefono">Teléfono:</label>
        <input type="number" id="telefono" name="telefono"
        value="<?= htmlspecialchars($telefono) ?>" required>
        <br><br>

        <label for="grado">Grado:</label>
        <input type="number" id="grado" name="grado" min="0"
        value="<?= htmlspecialchars($grado) ?>" required>
        <br><br>

        <label for="paralelo">Paralelo:</label>
        <input type="text" id="paralelo" name="paralelo"
        value="<?= htmlspecialchars($paralelo) ?>" required>
        <br><br>

        <label for="nivel">Nivel:</label>
        <input type="text" id="nivel" name="nivel"
        value="<?= htmlspecialchars($nivel) ?>" required>
        <br><br>

        <input type="submit" value="Guardar cambios">

    </form>
</body>
</html>
