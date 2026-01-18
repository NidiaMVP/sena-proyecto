<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit();
}

// Solo admin puede bloquear
if ($_SESSION['id_tipo_usu'] != 1) {
    echo "<script>alert('Acceso no autorizado'); window.location='../index.php';</script>";
    exit();
}

include_once("Conexion.php");

// Verificar si se envió el id del usuario por GET
if (isset($_GET['id_usuario'])) {
    $id_usuario = $_GET['id_usuario'];

    // En vez de eliminar, actualizamos el tipo de usuario a "3 = Bloqueado"
    $query = "UPDATE usuario SET id_tipo_usu = 3 WHERE id_usuario = '$id_usuario'";
    $resultado = mysqli_query($conexion, $query);

    if ($resultado) {
        header("Location: ../Paginas/pag_admin.php");
        exit();
    } else {
        echo "Error al bloquear el Usuario: " . mysqli_error($conexion);
    }

} else {
    echo "Usuario no recibido correctamente.";
}
?>
