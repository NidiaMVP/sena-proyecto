<?php
require(__DIR__ . '/pdf/fpdf.php');
include('conexion.php');

if (!isset($_GET['id_prestacion'])) {
    die("No se encontró la liquidación.");
}

$id = intval($_GET['id_prestacion']);
$sql = "SELECT * FROM prestaciones WHERE id_prestacion = $id";
$res = mysqli_query($conexion, $sql);

if (mysqli_num_rows($res) == 0) {
    die("No se encontró la liquidación.");
}

$dato = mysqli_fetch_assoc($res);

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetTitle("Recibo de Prestaciones Sociales");
$pdf->SetMargins(15, 10, 15);

// Encabezado
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('RECIBO DE PRESTACIONES SOCIALES'), 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 6, utf8_decode('Sistema DICAP - SENA | Colombia'), 0, 1, 'C');
$pdf->Ln(8);

// Datos del empleado
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(50, 8, 'Empleado:', 0, 0);
$pdf->Cell(80, 8, utf8_decode($dato['nombre_empleado']), 0, 1);
$pdf->Cell(50, 8, 'Cédula:', 0, 0);
$pdf->Cell(80, 8, $dato['cedula'], 0, 1);
$pdf->Cell(50, 8, 'Fecha Ingreso:', 0, 0);
$pdf->Cell(80, 8, $dato['fecha_ingreso'], 0, 1);
$pdf->Cell(50, 8, 'Fecha Retiro:', 0, 0);
$pdf->Cell(80, 8, $dato['fecha_retiro'], 0, 1);
$pdf->Ln(5);

// Tabla
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(230, 230, 230);
$pdf->Cell(100, 8, utf8_decode('Concepto'), 1, 0, 'C', true);
$pdf->Cell(60, 8, utf8_decode('Valor (COP)'), 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(100, 8, 'Cesantías', 1);
$pdf->Cell(60, 8, '$' . number_format($dato['cesantias'], 2, ',', '.'), 1, 1, 'R');
$pdf->Cell(100, 8, 'Interés Cesantías', 1);
$pdf->Cell(60, 8, '$' . number_format($dato['interes_cesantias'], 2, ',', '.'), 1, 1, 'R');
$pdf->Cell(100, 8, 'Prima Servicios', 1);
$pdf->Cell(60, 8, '$' . number_format($dato['prima_servicios'], 2, ',', '.'), 1, 1, 'R');
$pdf->Cell(100, 8, 'Vacaciones', 1);
$pdf->Cell(60, 8, '$' . number_format($dato['vacaciones'], 2, ',', '.'), 1, 1, 'R');

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(200, 230, 200);
$pdf->Cell(100, 10, 'TOTAL A PAGAR', 1, 0, 'C', true);
$pdf->Cell(60, 10, '$' . number_format($dato['total_pagar'], 2, ',', '.'), 1, 1, 'R', true);

$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 9);
$pdf->Cell(0, 8, utf8_decode('Documento generado automáticamente por el sistema DICAP - SENA.'), 0, 1, 'C');

$pdf->Output('D', 'Prestaciones_' . $dato['cedula'] . '.pdf');
?>
