<?php
session_start();
include 'Conexion.php';
include 'enviarcorreo.php';

// ==================== VALIDAR CARRITO ====================
if (!isset($_SESSION["carrito"]) || empty($_SESSION["carrito"])) {
    echo "<script>alert('El carrito está vacío.'); window.location='../paginas/Vcarrito.php';</script>";
    exit();
}

// ==================== DATOS DEL USUARIO ====================
if (isset($_SESSION['id_usuario'])) {
    $id_usuario = $_SESSION['id_usuario'];
} else {
    echo "<script>alert('Error: No hay usuario en sesión.'); window.location='../paginas/login.php';</script>";
    exit();
}

$nombre = $_POST['nombre'] ?? '';
$correo = $_POST['correo'] ?? '';
$fecha = date("Y-m-d");

// Recibo el total con descuento que vino del carrito
$totalConDescuento = $_POST['total'] ?? 0;

// Variables para cálculos
$subtotalGeneral = 0;

// ==================== CREACIÓN DEL MENSAJE PARA EL CORREO ====================
$mensaje = "
<div style='font-family: Arial, sans-serif; padding: 20px; border: 2px solid #2c3e50; border-radius: 10px;'>
    <h2 style='color: #c0392b;'>🧢 Recibo de Apartado - <span style='color: #2980b9;'>Diamond Cap</span></h2>
    <p><strong>Nombre:</strong> $nombre</p>
    <p><strong>Fecha:</strong> $fecha</p>
    <table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%; margin-top: 15px;'>
        <tr style='background-color: #f0f0f0;'>
            <th>Producto</th><th>Cantidad</th><th>Precio</th><th>Total</th>
        </tr>";

// ==================== VALIDAR CARRITO Y CALCULAR SUBTOTAL ====================
foreach ($_SESSION["carrito"] as $id_gorra => $cantidad) {
    $sql = "SELECT gorra_nombre, gorra_precio, gorra_stock FROM gorra WHERE id_gorra = $id_gorra";
    $res = mysqli_query($conexion, $sql);
    $fila = mysqli_fetch_assoc($res);

    $producto = $fila['gorra_nombre'];
    $precio = $fila['gorra_precio'];
    $stockActual = $fila['gorra_stock'];

    // Validar stock
    if ($cantidad > $stockActual) {
        echo "<script>alert('No hay suficiente stock para $producto. Stock disponible: $stockActual'); window.location='../paginas/Vcarrito.php';</script>";
        exit();
    }

    $subtotal = $precio * $cantidad;
    $subtotalGeneral += $subtotal;

    $mensaje .= "<tr>
                    <td>$producto</td>
                    <td>$cantidad</td>
                    <td>$" . number_format($precio, 2) . "</td>
                    <td>$" . number_format($totalConDescuento, 2) . "</td>
                </tr>";
}

// Mostrar Subtotal y Total con Descuento en el correo
$mensaje .= "</table>
<p style='margin-top: 20px;'><strong>Subtotal:</strong> $" . number_format($subtotalGeneral, 2) . "</p>
<p style='margin-top: 5px; color: green;'><strong>Total con descuento aplicado:</strong> $" . number_format($totalConDescuento, 2) . "</p>
<p>Gracias por tu pedido. Tienes 15 días para cancelar y reclamar tu producto, de lo contrarior perderas tu descuento (si aplica). <br>
Si incumples 3 pedidos tu cuenta sera bloqueada automaticamente</p>
</div>";

// ==================== INSERTAR VENTA ====================
$sqlVenta = "INSERT INTO ventas (id_usuario, correo, fecha, subtotal, total) 
             VALUES ('$id_usuario', '$correo','$fecha', '$subtotalGeneral', '$totalConDescuento')";
if (!mysqli_query($conexion, $sqlVenta)) {
    echo "<script>alert('Error al registrar la venta'); window.location='../paginas/Vcarrito.php';</script>";
    exit();
}

$id_venta = mysqli_insert_id($conexion); 

// ==================== INSERTAR DETALLES DE LA VENTA ====================
foreach ($_SESSION["carrito"] as $id_gorra => $cantidad) {
    $res = mysqli_query($conexion, "SELECT gorra_precio, gorra_stock FROM gorra WHERE id_gorra = $id_gorra");
    $fila = mysqli_fetch_assoc($res);
    $precio = $fila['gorra_precio'];
    $stock = $fila['gorra_stock'];
    $subtotal = $precio * $cantidad;

    $sqlDetalle = "INSERT INTO detalle_venta (id_venta, id_gorra, cantidad, stock, costo) 
                   VALUES ('$id_venta', '$id_gorra', '$cantidad', '$stock', '$subtotal')";
    mysqli_query($conexion, $sqlDetalle);

    $nuevoStock = $stock - $cantidad;
    mysqli_query($conexion, "UPDATE gorra SET gorra_stock = '$nuevoStock' WHERE id_gorra = '$id_gorra'");
}

// … después de registrar venta y detalles …

// ==================== ACTUALIZAR PROMOCIÓN (BONO) ====================
$id_promo = isset($_POST['id_promo']) ? intval($_POST['id_promo']) : 0;
if ($id_promo > 0) {
    // (opcional) atar al usuario para mayor seguridad
    $id_usuario = intval($_SESSION['id_usuario']);

    $sqlUpdatePromo = "UPDATE promocion 
                       SET estado = 'Usado' 
                       WHERE id_promo = ? AND id_usuario = ?";
    $stmt = $conexion->prepare($sqlUpdatePromo);
    $stmt->bind_param("ii", $id_promo, $id_usuario);
    $stmt->execute();

    // Si quieres ver el resultado:
    // echo "Filas afectadas promo: " . $stmt->affected_rows;

    $stmt->close();
}


// ==================== ENVIAR CORREO ====================
if (enviarCorreo($correo, "Recibo de apartado - Diamond Cap", $mensaje)) {
    unset($_SESSION["carrito"]); 
    echo "<script>alert('¡Compra exitosa! Revisa tu correo.'); window.location='../index.php';</script>";
} else {
    echo "<script>alert('La compra se registró, pero hubo un error al enviar el correo.'); window.location='../index.php';</script>";
}
?>
