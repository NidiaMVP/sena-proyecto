<?php
include 'Conexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST['id_venta']);
    $estado = mysqli_real_escape_string($conexion, $_POST['estado']); // Sanitizamos

    $sql = "UPDATE ventas SET estado = '$estado' WHERE id_venta = $id";

    if (mysqli_query($conexion, $sql)) {
        echo "ok";
    } else {
        echo "error";
    }
}
?>
