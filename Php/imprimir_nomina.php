<?php
require(__DIR__ . '/pdf/fpdf.php');
include('conexion.php');

if (!isset($_GET['id_nomina'])) {
    die("No se encontró la nómina.");
}

$id = intval($_GET['id_nomina']);
$sql = "SELECT * FROM nomina WHERE id_nomina = $id";
$res = mysqli_query($conexion, $sql);

if (mysqli_num_rows($res) == 0) {
    die("No se encontró la nómina.");
}

$dato = mysqli_fetch_assoc($res);

// --- Cálculos ---
$SMLV = 1423500;
$SUB_TRANSPORTE = 200000;
$salario = $dato['salario_mensual'];
$dias = $dato['dias_laborados'];
$valorDia = $salario / 30;
$salarioBasico = $valorDia * $dias;
$subsidio = ($salario <= 2 * $SMLV) ? $SUB_TRANSPORTE * ($dias / 30) : 0;
$valorHora = $salario / 240;
$hed = $dato['horas_extras_diurnas'] * $valorHora * 1.25;
$hen = $dato['horas_extras_nocturnas'] * $valorHora * 1.75;
$hedf = $dato['horas_extras_diurnas_festivas'] * $valorHora * 2.0;
$henf = $dato['horas_extras_nocturnas_festivas'] * $valorHora * 2.5;

$devengado = $salarioBasico + $subsidio + $hed + $hen + $hedf + $henf;

$eps = ($devengado - $subsidio) * 0.04;
$pension = ($devengado - $subsidio) * 0.04;
$fondoSolid = ($salario >= 4 * $SMLV) ? $devengado * 0.01 : 0;
$totalDeducciones = $eps + $pension + $fondoSolid;
$neto = $devengado - $totalDeducciones;

// --- Generar PDF ---
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetTitle("Recibo de Nómina");
$pdf->SetMargins(15, 10, 15);

// Encabezado
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('RECIBO DE NÓMINA - SENA DICAP'), 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 6, utf8_decode('Documento generado automáticamente | Colombia'), 0, 1, 'C');
$pdf->Ln(5);

$pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
$pdf->Ln(8);

// Info del empleado
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(45, 8, utf8_decode('Empleado:'), 0, 0);
$pdf->Cell(60, 8, utf8_decode($dato['nombre_empleado']), 0, 1);
$pdf->Cell(45, 8, utf8_decode('Cédula:'), 0, 0);
$pdf->Cell(60, 8, $dato['cedula'], 0, 1);
$pdf->Cell(45, 8, utf8_decode('Fecha de generación:'), 0, 0);
$pdf->Cell(60, 8, date('Y-m-d H:i:s'), 0, 1);
$pdf->Ln(5);

// Título de tabla
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, utf8_decode('Detalle de Liquidación'), 0, 1, 'C');
$pdf->Ln(3);

// Encabezado tabla
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(230, 230, 230);
$pdf->Cell(80, 8, utf8_decode('Devengados'), 1, 0, 'C', true);
$pdf->Cell(80, 8, utf8_decode('Deducciones'), 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 11);

// Filas
$pdf->Cell(80, 8, 'Salario basico: $' . number_format($salarioBasico, 2, ',', '.'), 1);
$pdf->Cell(80, 8, 'EPS (4%): $' . number_format($eps, 2, ',', '.'), 1, 1);

$pdf->Cell(80, 8, 'Subsidio transporte: $' . number_format($subsidio, 2, ',', '.'), 1);
$pdf->Cell(80, 8, 'Pension (4%): $' . number_format($pension, 2, ',', '.'), 1, 1);

$pdf->Cell(80, 8, 'Horas extras diurnas: $' . number_format($hed, 2, ',', '.'), 1);
$pdf->Cell(80, 8, 'Fondo solidaridad: $' . number_format($fondoSolid, 2, ',', '.'), 1, 1);

$pdf->Cell(80, 8, 'Horas extras nocturnas: $' . number_format($hen, 2, ',', '.'), 1);
$pdf->Cell(80, 8, '', 1, 1);

$pdf->Cell(80, 8, 'H. extras diurnas festivas: $' . number_format($hedf, 2, ',', '.'), 1);
$pdf->Cell(80, 8, '', 1, 1);

$pdf->Cell(80, 8, 'H. extras nocturnas festivas: $' . number_format($henf, 2, ',', '.'), 1);
$pdf->Cell(80, 8, '', 1, 1);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(80, 8, 'TOTAL DEVENGADO: $' . number_format($devengado, 2, ',', '.'), 1);
$pdf->Cell(80, 8, 'TOTAL DEDUCCIONES: $' . number_format($totalDeducciones, 2, ',', '.'), 1, 1);

$pdf->Ln(6);
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(200, 230, 200);
$pdf->Cell(160, 10, 'NETO A PAGAR: $' . number_format($neto, 2, ',', '.'), 1, 1, 'C', true);
$pdf->Ln(10);

// Firma
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 10, utf8_decode('Firma del empleado: ___________________________'), 0, 1);
$pdf->Cell(0, 8, utf8_decode('Cédula: ' . $dato['cedula']), 0, 1);

$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 9);
$pdf->Cell(0, 8, utf8_decode('Este recibo no requiere firma física. Documento generado automáticamente por el sistema DICAP - SENA.'), 0, 1, 'C');

$pdf->Output('D', 'Nomina_' . $dato['cedula'] . '.pdf');
?>
