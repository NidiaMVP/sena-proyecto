<?php
session_start();
include 'conexion.php';

// si no hay login redirige
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario']; // el usuario logueado

// obtener datos del usuario
$sql = "SELECT * FROM usuario WHERE id_usuario = $id_usuario";
$result = $conexion->query($sql);
$usuario = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $documento = $_POST['documento'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $contrasenia = $_POST['contrasenia'];

    $query = "UPDATE usuario SET 
                nombre='$nombre',
                apellido='$apellido',
                documento='$documento',
                correo='$correo',
                telefono='$telefono',
                contrasenia='$contrasenia'
              WHERE id_usuario=$id_usuario";

    if ($conexion->query($query)) {
        header("Location: ../Paginas/pag_user.php"); // vuelve a su página
        exit();
    } else {
        echo "Error al actualizar: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Editar Usuario</title>
</head>
<body>
    <h2>Actualizar mis datos</h2>
    <form method="POST">
        <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required>
        <input type="text" name="apellido" value="<?php echo $usuario['apellido']; ?>" required>
        <input type="number" name="documento" value="<?php echo $usuario['documento']; ?>" required>
        <input type="email" name="correo" value="<?php echo $usuario['correo']; ?>" required>
        <input type="number" name="telefono" value="<?php echo $usuario['telefono']; ?>" required>
        <input type="text" name="contrasenia" value="<?php echo $usuario['contrasenia']; ?>" required>
        <button type="submit">Actualizar</button>
    </form>
    <br>
    <a href="user.php">Volver</a>
</body>
</html>
