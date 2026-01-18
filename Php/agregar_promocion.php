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

session_start();
include("../php/Conexion.php");

if (!isset($_SESSION['id_usuario']) || !isset($_GET['id_promo'])) {
    echo "Faltan datos.";
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$id_promocion = $_GET['id_promo'];

$verificar = $conexion->prepare("SELECT id FROM promocion_usuario WHERE id_usuario = ? AND id_promocion = ?");
$verificar->bind_param("ii", $id_usuario, $id_promocion);
$verificar->execute();
$verificar->store_result();

if ($verificar->num_rows == 0) {
    $insertar = $conexion->prepare("INSERT INTO promocion_usuario (id_usuario, id_promocion) VALUES (?, ?)");
    $insertar->bind_param("ii", $id_usuario, $id_promocion);
    if ($insertar->execute()) {
        echo "Promoción agregada correctamente.";
    } else {
        echo "Error al agregar promoción.";
    }
} else {
    echo "Ya tienes esta promoción.";
}

$verificar->close();
$conexion->close();
?>
