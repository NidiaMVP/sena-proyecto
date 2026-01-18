<?php
include 'Conexion.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["id_gorra"])) {
        $id_gorra = intval($_POST["id_gorra"]);
        $accion = $_POST["accion"] ?? "agregar"; // Por defecto agregar
        $cantidad = intval($_POST["cantidad"] ?? 1);

        if (!isset($_SESSION["carrito"])) {
            $_SESSION["carrito"] = [];
        }

        switch ($accion) {
            case "agregar":
                if ($cantidad > 0) {
                    if (isset($_SESSION["carrito"][$id_gorra])) {
                        $nuevaCantidad = $_SESSION["carrito"][$id_gorra] + $cantidad;
                        if ($nuevaCantidad <= 5) {
                            $_SESSION["carrito"][$id_gorra] = $nuevaCantidad;
                        } else {
                            $_SESSION["carrito"][$id_gorra] = 5;
                            echo "<script>alert('Solo puedes llevar máximo 5 unidades de este producto.');</script>";
                        }
                    } else {
                        $_SESSION["carrito"][$id_gorra] = min($cantidad, 5);
                    }
                }
                break;

            case "aumentar":
                if (isset($_SESSION["carrito"][$id_gorra]) && $_SESSION["carrito"][$id_gorra] < 5) {
                    $_SESSION["carrito"][$id_gorra]++;
                }
                break;

            case "disminuir":
                if (isset($_SESSION["carrito"][$id_gorra]) && $_SESSION["carrito"][$id_gorra] > 1) {
                    $_SESSION["carrito"][$id_gorra]--;
                }
                break;

            case "eliminar":
                unset($_SESSION["carrito"][$id_gorra]);
                break;
        }

        // Redirección después de actualizar carrito
        header("Location: ../Paginas/Vcarrito.php");
        exit;
    } else {
        echo "<script>alert('No se recibieron los datos necesarios.'); window.history.back();</script>";
        exit;
    }
}
?>
