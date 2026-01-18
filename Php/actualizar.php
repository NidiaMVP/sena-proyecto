<?php
include 'Conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_GET['id'])) {
        echo json_encode(["error" => "ID no recibido"]);
        exit;
    }

    $id = intval($_GET['id']);
    $sql = "SELECT * FROM gorra WHERE id_gorra = $id";
    $res = mysqli_query($conexion, $sql);

    if (!$res || mysqli_num_rows($res) == 0) {
        echo json_encode(["error" => "Producto no encontrado"]);
        exit;
    }

    $gorra = mysqli_fetch_assoc($res);

    function cargar($tabla, $campo, $conexion) {
        $id = "id_" . $tabla;
        $q = mysqli_query($conexion, "SELECT $id as id, $campo as texto FROM $tabla");
        $datos = [];
        while ($row = mysqli_fetch_assoc($q)) $datos[] = $row;
        return $datos;
    }

    $gorra['tallas'] = cargar('talla', 'talla_descp', $conexion);
    $gorra['siluetas'] = cargar('silueta', 'silueta_descp', $conexion);
    $gorra['marcas'] = cargar('marca', 'marca_descp', $conexion);
    $gorra['destacadas'] = cargar('destacada', 'estado', $conexion);

    echo json_encode($gorra);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_gorra'];
    $nombre = $_POST['gorra_nombre'];
    $desc = $_POST['gorra_descp'];
    $color = $_POST['gorra_color'];
    $stock = $_POST['gorra_stock'];
    $precio = $_POST['gorra_precio'];
    $id_talla = $_POST['id_talla'];
    $id_silueta = $_POST['id_silueta'];
    $id_marca = $_POST['id_marca'];
    $id_destacada = $_POST['id_destacada'];

    $imagen = '';
    if (!empty($_FILES['gorra_imagen']['name'])) {
        $imagen = 'uploads/' . basename($_FILES['gorra_imagen']['name']);
        move_uploaded_file($_FILES['gorra_imagen']['tmp_name'], $imagen);
    }

    $sql = "UPDATE gorra SET 
        gorra_nombre='$nombre',
        gorra_descp='$desc',
        gorra_color='$color',
        gorra_stock='$stock',
        gorra_precio='$precio',
        id_talla='$id_talla',
        id_silueta='$id_silueta',
        id_marca='$id_marca',
        id_destacada='$id_destacada'";

    if ($imagen != '') {
        $sql .= ", gorra_imagen='$imagen'";
    }

    $sql .= " WHERE id_gorra = $id";

    if (mysqli_query($conexion, $sql)) {
        header("Location: ../Paginas/pag_admin.php");
        exit();
    } else {
        echo "Error al actualizar: " . mysqli_error($conexion);
    }
}
?>
