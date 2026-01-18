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

include 'Conexion.php';

// Obtener tallas
$tallasQuery = "SELECT id_talla, talla_descp FROM talla";
$tallasResult = $conexion->query($tallasQuery);

// Obtener siluetas
$siluetasQuery = "SELECT id_silueta, silueta_descp FROM silueta";
$siluetasResult = $conexion->query($siluetasQuery);

// Obtener marcas con `marca_descp`
$marcasQuery = "SELECT id_marca, marca_descp FROM marca";
$marcasResult = $conexion->query($marcasQuery);

// Obtener opciones destacada
$destacadaQuery = "SELECT id_destacada, estado FROM destacada";
$destacadaResult = $conexion->query($destacadaQuery);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $gorra_nombre = $_POST['gorra_nombre'];
    $gorra_descp = $_POST['gorra_descp'];
    $gorra_color = $_POST['gorra_color'];
    $gorra_stock = $_POST['gorra_stock'];
    $gorra_precio = $_POST['gorra_precio'];
    $id_talla = $_POST['id_talla'];
    $id_silueta = $_POST['id_silueta'];
    $id_marca = $_POST['id_marca'];
    $id_destacada = $_POST['id_destacada'];
    $nombregorra_imagen = $_FILES['gorra_imagen']['name'];
    $rutaTemporal = $_FILES['gorra_imagen']['tmp_name'];
    $carpetaDestino = 'uploads/' . $nombregorra_imagen;
    move_uploaded_file($rutaTemporal, $carpetaDestino);

    $query = "INSERT INTO gorra (gorra_nombre, gorra_descp, gorra_color, gorra_stock, gorra_precio, id_talla, id_silueta, id_marca, id_destacada, gorra_imagen) 
              VALUES ('$gorra_nombre', '$gorra_descp', '$gorra_color', '$gorra_stock', '$gorra_precio', '$id_talla', '$id_silueta', '$id_marca', '$id_destacada', '$carpetaDestino')";

    if ($conexion->query($query)) {
        header("Location: ../Paginas/pag_admin.php");
    } else {
        echo "Error al guardar en la base de datos: " . $conexion->error;
    }
}
?>