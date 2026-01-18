
<?php
session_start();
include '../php/conexion.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User</title>
    <link rel="stylesheet" type="text/css" href="../Css/maqueta.css"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<style>
/* --- CONTENEDOR PRINCIPAL DE LAS 3 COLUMNAS --- */
.usuario-grid {
  display: grid;
  grid-template-columns: 1fr 2fr 1fr; /* 3 columnas: lateral - contenido - lateral */
  gap: 20px;
  align-items: start;
  width: 100%;
  box-sizing: border-box;
}

/* Asegurar que cada columna ocupe 100% al apilarse */
.usuario-grid > div {
  width: 100%;
  box-sizing: border-box;
}

/* === ESTILOS DEL MODAL === */
.modal {
  display: none; /* Oculto por defecto */
  position: fixed;
  z-index: 9999;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.5); /* Fondo semitransparente */
  display: flex;
  justify-content: center;
  align-items: center;
}

/* Contenedor interno del modal */
.modal-content {
  background: #fff;
  padding: 20px;
  border-radius: 12px;
  max-width: 600px;
  width: 90%;
  box-shadow: 0 4px 20px rgba(0,0,0,0.2);
  text-align: center;
  position: relative;
  margin: auto;
}

/* Quitar borde negro */
.modal-content:focus {
  outline: none;
  border: none;
}

/* Botón de cerrar */
.close {
  position: absolute;
  top: 10px;
  right: 15px;
  font-size: 24px;
  font-weight: bold;
  color: #333;
  cursor: pointer;
  transition: color 0.3s;
}
.close:hover {
  color: red;
}

/* ===== Ajustes de inputs en modal ===== */
.modal-content input,
.modal-content select,
.modal-content textarea {
  width: 100%;          /* Que nunca sobresalga */
  box-sizing: border-box;
  padding: 10px;
  margin: 8px 0;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 15px;
}

/* --- RESPONSIVE --- */
@media (max-width: 992px) {
  .usuario-grid {
    grid-template-columns: 1fr !important;
    grid-auto-rows: auto;
    gap: 12px;
  }

  .usuario-grid > div {
    margin-bottom: 16px;
    padding: 20px;
  }

  .usuario-grid button {
    font-size: 14px;
    padding: 8px 10px;
  }

  .modal-content {
    max-width: 480px;
    width: 95%;
  }
}

@media (max-width: 480px) {
  .usuario-grid {
    gap: 10px;
  }

  .usuario-grid > div {
    padding: 12px;
  }

  .usuario-grid button {
    font-size: 13px;
    padding: 6px 8px;
  }

  .modal-content {
    max-width: 400px;
    width: 95%;
    padding: 15px;
  }

  .modal-content input,
  .modal-content select,
  .modal-content textarea {
    font-size: 14px;
    padding: 8px;
  }
}

</style>

<body>
     <div id="contenedor">
        
        <div id="encabezado"><div id="menu">
            <br>
            <br>
            <br>
            <br>
            <br>
                <div class="topbar">
            <img src="../Imagenes/logo.png" width="90" height="90" alt="Logotipo">
            <div class="hamburguesa" onclick="toggleMenu()">
    <i class="fas fa-bars"></i>
</div></div>
            <ul id="button">
                <li><a href="../index.php">Inicio</a></li>
                <li><a href="./Productos.php">Productos</a></li>
                <li><a href="./ProductosN.php">Niños</a></li>
                <li><a href="./ProductosA.php">Adultos</a></li>
                <div style="text-align: center;">
                <a href="./Vcarrito.php" style=text-decoration:none;><img src="../Imagenes/carrito.png" width="45" height="45"></a>
                
                <a href='../php/logout.php' style='text-decoration:none;' title='Cerrar sesión'>
                <img src='../Imagenes/cerrar.png' width='45' height='45'>
            </a>
                </div>
            </ul>
        </div>
        </div>
             <div id="contenido"><br>
<?php

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// ================= DATOS DEL USUARIO =================
$queryUsuario = "SELECT u.id_usuario, u.nombre, u.apellido, u.documento, u.contrasenia, u.correo, u.telefono, t.tipo_descp AS rol
                 FROM usuario u
                 INNER JOIN tipo_usuario t ON u.id_tipo_usu = t.id_tipo_usu
                 WHERE u.id_usuario = ?";
$stmtUser = $conexion->prepare($queryUsuario);

if ($stmtUser) {
    $stmtUser->bind_param("i", $id_usuario);
    $stmtUser->execute();
    $resultUser = $stmtUser->get_result();

    if ($rowUser = $resultUser->fetch_assoc()) {
echo "<div class='usuario-grid'>";

        // ================= COLUMNA IZQUIERDA - INFORMACIÓN =================
        echo "<div style='background:#78CCAF; padding:15px; border-radius:10px; font-size:X-large;'>";
        echo "<h2>Mi Información</h2>";

        echo "<p><strong>Nombre:</strong> " . htmlspecialchars($rowUser['nombre']) . "</p>";
        echo "<p><strong>Apellido:</strong> " . htmlspecialchars($rowUser['apellido']) . "</p>";
        echo "<p><strong>Documento:</strong> " . htmlspecialchars($rowUser['documento']) . "</p>";
        echo "<p><strong>Correo:</strong> " . htmlspecialchars($rowUser['correo']) . "</p>";
        echo "<p><strong>Teléfono:</strong> " . htmlspecialchars($rowUser['telefono']) . "</p>";
        echo "<p><strong>Rol:</strong> " . htmlspecialchars($rowUser['rol']) . "</p>";

        echo "<button onclick='abrirModal()'>Actualizar Datos</button>";

        // Modal oculto
        echo "<div id='modalEditar' class='modal' style='display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6);'>
                <div style='background:#fff; margin:5% auto; padding:20px; width:400px; border-radius:10px; position:relative;'>
                    <span onclick='cerrarModal()' style='cursor:pointer; position:absolute; top:10px; right:15px; font-size:20px;'>&times;</span>
                    <h3>Editar Mis Datos</h3>
                    <form method='POST' action='../Php/actualizarU.php'>
                        <input type='hidden' name='id_usuario' value='" . htmlspecialchars($rowUser['id_usuario']) . "'>

                        <label><strong>Nombre:</strong></label>
                        <input type='text' name='nombre' value='" . htmlspecialchars($rowUser['nombre']) . "' required><br><br>

                        <label><strong>Apellido:</strong></label>
                        <input type='text' name='apellido' value='" . htmlspecialchars($rowUser['apellido']) . "' required><br><br>

                        <label><strong>Documento:</strong></label>
                        <input type='text' name='documento' value='" . htmlspecialchars($rowUser['documento']) . "' required><br><br>

                        <label><strong>Contraseña:</strong></label>
                        <input type='password' name='contrasenia' value='" . htmlspecialchars($rowUser['contrasenia']) . "' required><br><br>

                        <label><strong>Correo:</strong></label>
                        <input type='email' name='correo' value='" . htmlspecialchars($rowUser['correo']) . "' required><br><br>

                        <label><strong>Teléfono:</strong></label>
                        <input type='text' name='telefono' value='" . htmlspecialchars($rowUser['telefono']) . "'><br><br>

                        <button type='submit'>Guardar Cambios</button>
                    </form>
                </div>
              </div>";
        echo "</div>";

        // ================= COLUMNA CENTRO - COMPRAS PENDIENTES =================
        echo "<div style='background:#BCF7E2; padding:15px; border-radius:10px; font-size:X-large;'>";
        echo "<h2>Compras Pendientes</h2>";

        $queryPendientes = "SELECT v.id_venta, v.fecha, v.subtotal, v.total, v.estado
                            FROM ventas v 
                            WHERE v.id_usuario = ? AND v.estado = 'Pendiente'
                            ORDER BY v.fecha DESC";
        $stmtPend = $conexion->prepare($queryPendientes);
        if ($stmtPend) {
            $stmtPend->bind_param("i", $id_usuario);
            $stmtPend->execute();
            $resultPend = $stmtPend->get_result();
            if ($resultPend->num_rows > 0) {
                while ($rowCompra = $resultPend->fetch_assoc()) {
                    echo "<div style='border: 1px solid #000000ff; padding: 10px; margin-bottom: 15px; border-radius:8px;'>";
                    echo "<p><strong>Venta #:</strong> " . $rowCompra['id_venta'] . "</p>";
                    echo "<p><strong>Fecha:</strong> " . $rowCompra['fecha'] . "</p>";
                    echo "<p><strong>Subtotal:</strong> $" . number_format($rowCompra['subtotal'], 2) . "</p>";
                    echo "<p><strong>Total (con descuento):</strong> $" . number_format($rowCompra['total'], 2) . "</p>";
                    echo "<p><strong>Estado:</strong> " . htmlspecialchars($rowCompra['estado']) . "</p>";

                    // Productos de esta venta
                    $qProductos = "SELECT g.gorra_nombre, dv.cantidad 
                                   FROM detalle_venta dv
                                   INNER JOIN gorra g ON dv.id_gorra = g.id_gorra
                                   WHERE dv.id_venta = ?";
                    $stmtProd = $conexion->prepare($qProductos);
                    $stmtProd->bind_param("i", $rowCompra['id_venta']);
                    $stmtProd->execute();
                    $resProd = $stmtProd->get_result();

                    echo "<ul>";
                    while ($p = $resProd->fetch_assoc()) {
                        echo "<li>" . htmlspecialchars($p['gorra_nombre']) . " - Cantidad: " . $p['cantidad'] . "</li>";
                    }
                    echo "</ul>";

                    $stmtProd->close();
                    echo "</div>";
                }
            } else {
                echo "<p>No tienes compras pendientes.</p>";
            }
            $stmtPend->close();
        }
        echo "</div>";

        // ================= COLUMNA DERECHA - HISTORIAL =================
        echo "<div style='background:#78CCAF; padding:15px; border-radius:10px; font-size:X-large;'>";
        echo "<h2>Historial</h2>";

        $queryHistorial = "SELECT v.id_venta, v.fecha, v.subtotal, v.total, v.estado
                           FROM ventas v 
                           WHERE v.id_usuario = ? AND v.estado <> 'Pendiente'
                           ORDER BY v.fecha DESC";
        $stmtHist = $conexion->prepare($queryHistorial);
        if ($stmtHist) {
            $stmtHist->bind_param("i", $id_usuario);
            $stmtHist->execute();
            $resultHist = $stmtHist->get_result();
            if ($resultHist->num_rows > 0) {
                while ($rowCompra = $resultHist->fetch_assoc()) {
                    echo "<div style='border: 1px solid #000000ff; padding: 10px; margin-bottom: 15px; border-radius:8px;'>";
                    echo "<p><strong>Venta #:</strong> " . $rowCompra['id_venta'] . "</p>";
                    echo "<p><strong>Fecha:</strong> " . $rowCompra['fecha'] . "</p>";
                    echo "<p><strong>Subtotal:</strong> $" . number_format($rowCompra['subtotal'], 2) . "</p>";
                    echo "<p><strong>Total (con descuento):</strong> $" . number_format($rowCompra['total'], 2) . "</p>";
                    echo "<p><strong>Estado:</strong> " . htmlspecialchars($rowCompra['estado']) . "</p>";

                    // Productos de esta venta
                    $qProductos = "SELECT g.gorra_nombre, dv.cantidad 
                                   FROM detalle_venta dv
                                   INNER JOIN gorra g ON dv.id_gorra = g.id_gorra
                                   WHERE dv.id_venta = ?";
                    $stmtProd = $conexion->prepare($qProductos);
                    $stmtProd->bind_param("i", $rowCompra['id_venta']);
                    $stmtProd->execute();
                    $resProd = $stmtProd->get_result();

                    echo "<ul>";
                    while ($p = $resProd->fetch_assoc()) {
                        echo "<li>" . htmlspecialchars($p['gorra_nombre']) . " - Cantidad: " . $p['cantidad'] . "</li>";
                    }
                    echo "</ul>";

                    $stmtProd->close();
                    echo "</div>";
                }
            } else {
                echo "<p>No has realizado compras todavía.</p>";
            }
            $stmtHist->close();
        }
        echo "</div>"; // cierre historial

        echo "</div>"; // cierre grid
        echo "<hr>";
    }
    $stmtUser->close();
}

// ================= PROMOCIONES =================
$queryPromo = "SELECT id_promo, nombre_promo, promo_desc, fecha_inicio, estado 
               FROM promocion 
               WHERE id_usuario = ? AND estado = 'Activo'";
$stmtPromo = $conexion->prepare($queryPromo);

if ($stmtPromo) {
    $stmtPromo->bind_param("i", $id_usuario);
    $stmtPromo->execute();
    $resultPromo = $stmtPromo->get_result();

    echo "<h2>Mis Promociones</h2>";

    if ($resultPromo->num_rows === 0) {
        echo "<p>No tienes promociones disponibles.</p>";
    } else {
        while ($row = $resultPromo->fetch_assoc()) {
            echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px;'>";
            echo "<h3>" . htmlspecialchars($row['nombre_promo']) . "</h3>";
            echo "<p>" . htmlspecialchars($row['promo_desc']) . "</p>";
            echo "<p><strong>Fecha inicio:</strong> " . htmlspecialchars($row['fecha_inicio']) . "</p>";
            echo "<p><strong>Estado:</strong> " . htmlspecialchars($row['estado']) . "</p>";
            echo "</div>";
        }
    }

    $stmtPromo->close();
}           

$conexion->close();
?>
</div>

<div id="pie">
    <div class="contenedor-pie">

        <!-- Columna 1 - Sobre nosotros -->
        <div class="columna">
            <h3>Sobre Diamond Cap</h3>
            <a href="./nuestra empresa.php">Quiénes somos</a>
            <a href="..\Documentos\Politicas de privacidad.pdf" target="_blank">
            Politicas de privacidad
            </a>
            <a href="./contacto.php">Contáctanos</a>
            <p>
                📧 capdiamond6@gmail.com <br>
                📍 Cra 1 #43B-98 Sur, San Cristóbal <br><br>
                Creado por: Luis Diaz · Nidia Vargas · Tania Jimenez · Juan Moreno · Jhon Espinel
            </p>
        </div>

        <!-- Columna 2 - Síguenos -->
        <div class="columna">
            <h3>Síguenos</h3>
            <div class="redes-sociales">
                <a href="https://www.facebook.com/share/1JL4ZQ2f9d/?mibextid=wwXIfr" target="_blank">
                    <i class="fab fa-facebook-f"></i> Facebook
                </a>
                <a href="https://www.instagram.com/diamond_capoficial?igsh=MWU4ZWM3YzFjOGU3Mw%3D%3D&utm_source=qr" target="_blank">
                    <i class="fab fa-instagram"></i> Instagram
                </a>
                <a href="https://mail.google.com/mail/?view=cm&fs=1&to=capdiamond6@gmail.com" target="_blank">
                    <i class="fas fa-envelope"></i> Correo
                </a>
                <a href="https://www.tiktok.com/@diamond_capoficial?_t=ZS-8w8uzMhwgOl&_r=1" target="_blank">
                    <i class="fab fa-tiktok"></i> TikTok
                </a>
                <a href="https://x.com/dcapoficial?s=21" target="_blank">
                    <i class="fab fa-twitter"></i> X (Twitter)
                </a>
            </div>
        </div>

        <!-- Columna 3 - Preguntas frecuentes -->
        <div class="columna">
            <h3>Preguntas frecuentes</h3>
            <a href="./garantia.php">Garantías</a>
            <a href="./promo.php">Promociones</a>
            <a href="./cuidado.php">Cuidado de tu gorra</a>
            <h3>Aprender a usar todas las funciones</h3>
            <a href="../Documentos/Manual de usuario.pdf" target="_blank">
            Manual del Usuario
            </a>

        </div>

    </div>
</div><script>
function abrirModal() {
    document.getElementById('modalEditar').style.display = 'block';
}
function cerrarModal() {
    document.getElementById('modalEditar').style.display = 'none';
}
</script> <script src="../js/menu.js"></script>
<script src="../Js/hambusqueda.js"></script>
</body></html>
