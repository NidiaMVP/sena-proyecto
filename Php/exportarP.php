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

// Consulta con JOIN usando los *_descp
$sql = "SELECT g.id_gorra, g.gorra_nombre, g.gorra_color
          , g.gorra_stock, g.gorra_precio, 
               t.talla_descp AS talla, 
               s.silueta_descp AS silueta, 
               m.marca_descp AS marca, 
               d.estado AS destacada
        FROM gorra g
        LEFT JOIN talla t ON g.id_talla = t.id_talla
        LEFT JOIN silueta s ON g.id_silueta = s.id_silueta
        LEFT JOIN marca m ON g.id_marca = m.id_marca
        LEFT JOIN destacada d ON g.id_destacada = d.id_destacada";

$result = $conexion->query($sql);

// Crear PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(190, 10, 'Lista de Productos', 0, 1, 'C');
$pdf->Ln(5);

// Encabezado
$pdf->SetFont('Arial', 'B', 7);
$pdf->Cell(10, 6, 'ID', 1, 0, 'C');
$pdf->Cell(25, 6, 'Nombre', 1, 0, 'C');
$pdf->Cell(15, 6, 'Color', 1, 0, 'C');
$pdf->Cell(10, 6, 'Stock', 1, 0, 'C');
$pdf->Cell(15, 6, 'Precio', 1, 0, 'C');
$pdf->Cell(15, 6, 'Talla', 1, 0, 'C');
$pdf->Cell(35, 6, 'Silueta', 1, 0, 'C');
$pdf->Cell(20, 6, 'Marca', 1, 0, 'C');
$pdf->Cell(20, 6, 'Destacada', 1, 1, 'C');

$pdf->SetFont('Arial', '', 6);

while ($row = $result->fetch_assoc()) {
    $pdf->Cell(10, 6, $row['id_gorra'], 1);
    $pdf->Cell(25, 6, utf8_decode($row['gorra_nombre']), 1);
    $pdf->Cell(15, 6, utf8_decode($row['gorra_color']), 1);
    $pdf->Cell(10, 6, $row['gorra_stock'], 1);
    $pdf->Cell(15, 6, $row['gorra_precio'], 1);
    $pdf->Cell(15, 6, utf8_decode($row['talla']), 1);
    $pdf->Cell(35, 6, utf8_decode($row['silueta']), 1);
    $pdf->Cell(20, 6, utf8_decode($row['marca']), 1);
    $pdf->Cell(20, 6, utf8_decode($row['destacada']), 1);
    $pdf->Ln();
}

$pdf->Output('D', 'productos.pdf');
?>
