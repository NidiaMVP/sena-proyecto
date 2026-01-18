<?php
include('conexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre_responsable'];
    $cedula = $_POST['cedula_responsable'];
    $total_nomina = $_POST['total_nomina'];
    $sena = $_POST['sena'];
    $icbf = $_POST['icbf'];
    $caja = $_POST['caja'];
    $total_parafiscales = $_POST['total_parafiscales'];

    $sql = "INSERT INTO parafiscales (nombre_responsable, cedula_responsable, total_nomina, sena, icbf, caja_compensacion, total_parafiscales)
            VALUES ('$nombre', '$cedula', '$total_nomina', '$sena', '$icbf', '$caja', '$total_parafiscales')";

    if (mysqli_query($conexion, $sql)) {
        echo "OK_" . mysqli_insert_id($conexion);
    } else {
        echo "Error SQL: " . mysqli_error($conexion);
    }

    mysqli_close($conexion);
}
?>
