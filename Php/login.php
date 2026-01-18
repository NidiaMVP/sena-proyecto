<?php
// Mantener sesión activa durante 1 hora
ini_set('session.gc_maxlifetime', 3600);
session_set_cookie_params(3600);
session_start();

include("../php/Conexion.php");

$nombre = $_POST["nombre"];
$contrasenia = $_POST["contrasenia"];
$id_tipo_usu = $_POST["id_tipo_usu"];

if (empty($nombre) || empty($contrasenia) || empty($id_tipo_usu)) {
    echo "<script>alert('Por favor, complete todos los campos.'); window.history.back();</script>";
    exit();
}

$query = $conexion->prepare("SELECT * FROM usuario WHERE nombre = ? AND contrasenia = ? AND id_tipo_usu = ?");
$query->bind_param("ssi", $nombre, $contrasenia, $id_tipo_usu);
$query->execute();
$result = $query->get_result();

if ($result->num_rows > 0) {
    $usuario = $result->fetch_assoc();
    $_SESSION['id_usuario'] = $usuario['id_usuario'];
    $_SESSION['nombre'] = $usuario['nombre'];
    $_SESSION['id_tipo_usu'] = $usuario['id_tipo_usu'];


    if ($_SESSION['id_tipo_usu'] == 2) {
        header("Location: ../paginas/pag_user.php");
        exit();
    } elseif ($_SESSION['id_tipo_usu'] == 1) {
        header("Location: ../paginas/pag_admin.php");
        exit();
    }
} else {
    echo "<script>alert('Usuario, contraseña o rol incorrecto.'); window.history.back();</script>";
}

$query->close();
$conexion->close();
?>
