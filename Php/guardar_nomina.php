<?php
include('conexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre_empleado'];
    $cedula = $_POST['cedula'];
    $salario = $_POST['salario_mensual'];
    $dias = $_POST['dias_laborados'];
    $hed = $_POST['horas_extras_diurnas'];
    $hen = $_POST['horas_extras_nocturnas'];
    $hedf = $_POST['horas_extras_diurnas_festivas'];
    $henf = $_POST['horas_extras_nocturnas_festivas'];
    $total = $_POST['total_liquidacion'];

    $sql = "INSERT INTO nomina (nombre_empleado, cedula, salario_mensual, dias_laborados,
            horas_extras_diurnas, horas_extras_nocturnas, horas_extras_diurnas_festivas,
            horas_extras_nocturnas_festivas, total_liquidacion)
            VALUES ('$nombre', '$cedula', '$salario', '$dias', '$hed', '$hen', '$hedf', '$henf', '$total')";

    if (mysqli_query($conexion, $sql)) {
        echo "OK_" . mysqli_insert_id($conexion);
    } else {
        echo "Error: " . mysqli_error($conexion);
    }

    mysqli_close($conexion);
}
?>
