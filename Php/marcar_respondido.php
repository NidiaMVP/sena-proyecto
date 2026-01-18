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

include "Conexion.php";

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $query = "UPDATE mensajes SET respondido = 1 WHERE id = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../paginas/pag_admin.php"); 
        exit();
    } else {
        echo "Error al actualizar: " . $stmt->error;
    }

    $stmt->close();
}
$conexion->close();
?>
