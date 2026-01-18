<?php
include('conexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre_empleado'];
    $cedula = $_POST['cedula'];
    $salario = $_POST['salario_mensual'];
    $ingreso = $_POST['fecha_ingreso'];
    $retiro = $_POST['fecha_retiro'];
    $dias = $_POST['dias_trabajados'];
    $cesantias = $_POST['cesantias'];
    $interes = $_POST['interes_cesantias'];
    $prima = $_POST['prima_servicios'];
    $vacaciones = $_POST['vacaciones'];
    $total = $_POST['total_pagar'];

    $sql = "INSERT INTO prestaciones (nombre_empleado, cedula, salario_mensual, fecha_ingreso, fecha_retiro, dias_trabajados, cesantias, interes_cesantias, prima_servicios, vacaciones, total_pagar)
            VALUES ('$nombre', '$cedula', '$salario', '$ingreso', '$retiro', '$dias', '$cesantias', '$interes', '$prima', '$vacaciones', '$total')";

    if (mysqli_query($conexion, $sql)) {
        echo "OK_" . mysqli_insert_id($conexion);
    } else {
        echo "Error SQL: " . mysqli_error($conexion);
    }

    mysqli_close($conexion);
}
?>
