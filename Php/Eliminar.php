<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['id_tipo_usu'] != 1) {
    echo "<script>alert('Acceso no autorizado'); window.location='../index.php';</script>";
    exit();
}
include_once("Conexion.php");

if (isset($_GET['id_gorra'])) {
    $id_gorra = $_GET['id_gorra'];

    $query = "DELETE FROM gorra WHERE id_gorra = '$id_gorra'";
    $resultado = mysqli_query($conexion, $query);

    if ($resultado) {
        header("Location: ../Paginas/pag_admin.php");
    } else {
        echo "Error al eliminar el producto: " . mysqli_error($conexion);
    }

} else {
    echo "ID no recibido correctamente.";
}
?>
