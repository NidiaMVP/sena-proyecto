<?php 
ob_start(); // Evita errores de salida antes del PDF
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

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();

// Encabezado del documento
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetFillColor(49, 186, 163);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(0, 15, utf8_decode('LISTADO DE VENTAS'), 0, 1, 'C', true);
$pdf->Ln(5);

// Encabezado de tabla
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(49, 186, 163);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(25, 10, 'Nro. Venta', 1, 0, 'C', true);
$pdf->Cell(50, 10, 'Producto', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'Precio Unitario', 1, 0, 'C', true);
$pdf->Cell(20, 10, 'Cantidad', 1, 0, 'C', true);
$pdf->Cell(35, 10, 'Subtotal', 1, 0, 'C', true);
$pdf->Cell(60, 10, 'Correo', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Fecha', 1, 0, 'C', true);
$pdf->Cell(25, 10, 'Estado', 1, 1, 'C', true);

// Consulta de ventas
$query = "SELECT v.id_venta, g.gorra_nombre AS producto, g.gorra_precio, d.cantidad, 
                 (g.gorra_precio * d.cantidad) AS subtotal, v.correo, v.fecha, v.estado
          FROM detalle_venta d
          INNER JOIN ventas v ON d.id_venta = v.id_venta
          INNER JOIN gorra g ON d.id_gorra = g.id_gorra
          ORDER BY v.id_venta DESC";

$resultado = $conexion->query($query);

$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(0, 0, 0);

while ($fila = $resultado->fetch_assoc()) {
    $pdf->Cell(25, 8, $fila['id_venta'], 1);
    $pdf->Cell(50, 8, utf8_decode($fila['producto']), 1);
    $pdf->Cell(30, 8, '$' . number_format($fila['gorra_precio'], 0, ',', '.'), 1, 0, 'R');
    $pdf->Cell(20, 8, $fila['cantidad'], 1, 0, 'C');
    $pdf->Cell(35, 8, '$' . number_format($fila['subtotal'], 0, ',', '.'), 1, 0, 'R');
    $pdf->Cell(60, 8, $fila['correo'], 1);
    $pdf->Cell(40, 8, $fila['fecha'], 1);

    // Mostrar el estado real
    $estado = ucfirst(strtolower($fila['estado'])); // Ej: pendiente -> Pendiente
    if ($estado == "Completado") {
        $estado = utf8_decode("Completado");
    }

    $pdf->Cell(25, 8, $estado, 1, 1, 'C');
}

ob_end_clean(); // Limpia el búfer de salida antes de generar el PDF
$pdf->Output('D', 'Ventas.pdf');
?>
