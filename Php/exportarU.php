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

require('./pdf/fpdf.php');
include "Conexion.php";

$pdf = new FPDF();
$pdf->AddPage();

// Encabezado
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetFillColor(49, 186, 163);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(0, 15, utf8_decode('LISTADO DE USUARIOS'), 0, 1, 'C', true);
$pdf->Ln(5);

// Encabezado de tabla
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(49, 186, 163);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(10, 10, 'ID', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Nombre', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Apellido', 1, 0, 'C', true);
$pdf->Cell(60, 10, 'Correo', 1, 0, 'C', true);
$pdf->Cell(25, 10, 'Telefono', 1, 0, 'C', true);
$pdf->Cell(25, 10, 'Rol', 1, 1, 'C', true);

// Contenido de tabla
$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(0, 0, 0);

// 🔹 Hacemos JOIN con la tabla tipo_usuario
$query = "SELECT u.id_usuario, u.nombre, u.apellido, u.correo, u.telefono, 
                 t.tipo_descp AS rol
          FROM usuario u
          LEFT JOIN tipo_usuario t ON u.id_tipo_usu = t.id_tipo_usu";

$resultado = $conexion->query($query);

while ($fila = $resultado->fetch_assoc()) {
    $pdf->Cell(10, 8, $fila['id_usuario'], 1);
    $pdf->Cell(30, 8, utf8_decode($fila['nombre']), 1);
    $pdf->Cell(30, 8, utf8_decode($fila['apellido']), 1);
    $pdf->Cell(60, 8, utf8_decode($fila['correo']), 1);
    $pdf->Cell(25, 8, $fila['telefono'], 1);
    $pdf->Cell(25, 8, utf8_decode($fila['rol']), 1, 1);
}

$pdf->Output('D', 'usuarios.pdf');
?>
