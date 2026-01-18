<?php
include "Conexion.php";

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$nombre = $_POST['nombre'];
$mensaje = $_POST['mensaje'];
$estrellas = isset($_POST['rating']) ? intval($_POST['rating']) : 0;

$sql = "INSERT INTO resena (nombre, mensaje, estrellas) VALUES (?, ?, ?)";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ssi", $nombre, $mensaje, $estrellas);

if ($stmt->execute()) {
    header("Location: ../index.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
