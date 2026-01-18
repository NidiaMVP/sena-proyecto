<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito</title>
    <link rel="stylesheet" type="text/css" href="../Css/maqueta.css"/>
    <link rel="stylesheet" type="text/css" href="../Css/carrito.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    echo "<script>alert('Debes iniciar sesión para acceder al carrito.'); window.location='../index.php';</script>";
    exit();
}

include ("../php/Conexion.php");
?>
<body>
<div id="contenedor">
    <div id="encabezado"><div id="menu">
    <br><br><br><br><br>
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
            <!-- Carrito -->
            <a href="./Vcarrito.php" style="text-decoration:none;">
                <img src="../Imagenes/carrito.png" width="45" height="45">
            </a>

            <!-- Usuario -->
            <?php
            if (isset($_SESSION["id_usuario"])) {
                $paginaUsuario = ($_SESSION["id_tipo_usu"] == 1) ? "pag_admin.php" : "pag_user.php";
                echo "
                    <a href='../paginas/$paginaUsuario' style='text-decoration:none; display:inline-flex; align-items:center; gap:6px; color:white;'>
                        <img src='../Imagenes/Usuario.png' width='45' height='45'>
                        <span>" . $_SESSION['nombre'] . "</span>
                    </a>
                ";
            } else {
                echo "
                    <a href='./INICIO DE SESION.html' style='text-decoration:none; display:inline-flex; align-items:center; gap:6px; color:white;'>
                        <img src='../Imagenes/Usuario.png' width='45' height='45'>
                        <span>Acceder</span>
                    </a>
                ";
            }
            ?>
        </div>
    </ul>
</div>

    </div>

   <div id="contenido">
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../php/conexion.php';

if (!isset($_SESSION["carrito"]) || empty($_SESSION["carrito"])) {
    echo "<h1>🛒 Carrito de Compras</h1>";
    echo "<p style='font-size:18px; text-align:center; margin-top:20px;'>Tu carrito de compras está vacío.</p>";
    echo "<div style='text-align:center; margin-top:20px;'>
            <button onclick=\"window.location.href='./Productos.php'\" 
                    style='padding:10px 20px; font-size:16px; cursor:pointer; border-radius:8px; border:none; background:#007BFF; color:white;'>
                Agrega Productos
            </button>
          </div>";
} else { 
    echo "<h1>🛒 Carrito de Compras</h1>";
    echo "<table class='tabla-carrito'>
            <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Total</th>
                <th>Acciones</th>
            </tr>";

    $total_carrito = 0;

    foreach ($_SESSION["carrito"] as $id => $cantidad) {
        $consulta = "SELECT g.*, t.talla_descp, s.silueta_descp, m.marca_descp 
                     FROM gorra g
                     LEFT JOIN talla t ON g.id_talla = t.id_talla
                     LEFT JOIN silueta s ON g.id_silueta = s.id_silueta
                     LEFT JOIN marca m ON g.id_marca = m.id_marca
                     WHERE g.id_gorra = $id";
        $resultado = mysqli_query($conexion, $consulta);
        if ($fila = mysqli_fetch_assoc($resultado)) {
            $precioOriginal = $fila["gorra_precio"];
            $descuento = $fila["gorra_descuento"];
            $precioFinal = $precioOriginal;

            if ($descuento > 0) {
                $precioFinal = $precioOriginal - ($precioOriginal * ($descuento / 100));
            }

            $total_producto = $precioFinal * $cantidad;
            $total_carrito += $total_producto;

            echo "<tr>
                <td>
                    <img src='../Php/" . $fila["gorra_imagen"] . "' 
                         alt='gorra_imagen' 
                         class='producto-img' 
                         onclick='abrirModal(" . $fila["id_gorra"] . ")'>
                </td>
                <td>" . htmlspecialchars($fila["gorra_nombre"]) . "</td>
                <td>";

            if ($descuento > 0) {
                echo "<s>$" . number_format($precioOriginal, 2) . "</s><br>
                      <span style='color:green;'>-{$descuento}%</span><br>
                      <b>$" . number_format($precioFinal, 2) . "</b>";
            } else {
                echo "$" . number_format($precioOriginal, 2);
            }

            echo "</td>
                <td>
                    <form method='POST' action='../php/Acarrito.php' style='display:inline;'>
                        <input type='hidden' name='id_gorra' value='$id'>
                        <input type='hidden' name='accion' value='disminuir'>
                        <button " . ($cantidad <= 1 ? "disabled" : "") . ">➖</button>
                    </form>
                    $cantidad
                    <form method='POST' action='../php/Acarrito.php' style='display:inline;'>
                        <input type='hidden' name='id_gorra' value='$id'>
                        <input type='hidden' name='accion' value='aumentar'>
                        <button " . ($cantidad >= 5 ? "disabled" : "") . ">➕</button>
                    </form>
                </td>
                <td>$" . number_format($total_producto, 2) . "</td>
                <td>
                    <form method='POST' action='../php/Acarrito.php'>
                        <input type='hidden' name='id_gorra' value='$id'>
                        <input type='hidden' name='accion' value='eliminar'>
                        <button>🗑️</button>
                    </form>
                </td>
            </tr>";
        }
    }

    // Calcular IVA y Total final
    $iva = $total_carrito * 0.19;
    $total_con_iva = $total_carrito + $iva;

    echo "<tr><td colspan='5'><strong>Subtotal</strong></td>
              <td><strong>$" . number_format($total_carrito, 2) . "</strong></td></tr>";

    echo "<tr><td colspan='5'><strong>IVA (19%)</strong></td>
              <td><strong>$" . number_format($iva, 2) . "</strong></td></tr>";

    echo "<tr><td colspan='5'><strong>Total con IVA</strong></td>
              <td><strong>$" . number_format($total_con_iva, 2) . "</strong></td></tr>";

    echo "</table>";
}
?>

<?php
$nombre_usuario = "";
$correo_usuario = "";

if (isset($_SESSION['id_usuario'])) {
    $id_usuario = intval($_SESSION['id_usuario']);

    $queryUser = "SELECT nombre, apellido, correo 
                  FROM usuario 
                  WHERE id_usuario = $id_usuario 
                  LIMIT 1";
    $resUser = mysqli_query($conexion, $queryUser);

    if ($resUser && mysqli_num_rows($resUser) > 0) {
        $user = mysqli_fetch_assoc($resUser);
        $nombre_usuario = htmlspecialchars($user['nombre'] . " " . $user['apellido']);
        $correo_usuario = htmlspecialchars($user['correo']);
    }
}
?>

<form method="POST" action="../php/apartar.php" class="form-apartar">
    <h3>Completa tus datos para apartar:</h3>
    
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" value="<?php echo $nombre_usuario; ?>" required <?php echo $nombre_usuario ? "readonly" : ""; ?>>
    <br>
    <label for="correo">Correo:</label>
    <input type="email" name="correo" value="<?php echo $correo_usuario; ?>" required <?php echo $correo_usuario ? "readonly" : ""; ?>>
<br>
    <label for="codigo_descuento">Código de Descuento:</label>
    <select name="codigo_descuento" id="codigo_descuento" onchange="aplicarDescuento()">
        <option value="" data-desc="0">Selecciona el descuento</option>
        <?php
        if (isset($_SESSION['id_usuario'])) {
            $queryPromo = "SELECT id_promo, nombre_promo, promo_desc
                           FROM promocion
                           WHERE estado = 'Activo' AND id_usuario = $id_usuario";
            $resPromo = mysqli_query($conexion, $queryPromo);

            if ($resPromo && mysqli_num_rows($resPromo) > 0) {
                while ($promo = mysqli_fetch_assoc($resPromo)) {
                    echo "<option value='{$promo['id_promo']}' data-desc='{$promo['promo_desc']}'>"
                       . htmlspecialchars($promo['nombre_promo']) 
                       . " ({$promo['promo_desc']}%)"
                       . "</option>";
                }
            } else {
                echo "<option value='' data-desc='0'>No tienes promociones disponibles</option>";
            }
        } else {
            echo "<option value='' data-desc='0'>Inicia sesión para ver promociones</option>";
        }
        ?>
    </select>

    <!-- Ahora el subtotal incluye IVA -->
    <input type="hidden" id="subtotal" value="<?php echo htmlspecialchars($total_con_iva, ENT_QUOTES); ?>">
    <input type="hidden" name="total" id="total" value="<?php echo htmlspecialchars($total_con_iva, ENT_QUOTES); ?>">
    <input type="hidden" name="id_promo" id="id_promo" value="">

    <div id="total_con_descuento"></div>

    <input type="submit" value=" Confirmar apartado">
    <input type="button" value=" Vaciar carrito" onclick="window.location.href='../php/Lcarrito.php';">
    <input type="button" value=" Regresar" onclick="window.location.href='../index.php';">
</form>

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
</div>
<script>
function abrirModal(id) {
    document.getElementById("modal_" + id).style.display = "block";
}
function cerrarModal(id) {
    document.getElementById("modal_" + id).style.display = "none";
}
// Cerrar si se hace clic fuera del modal
window.onclick = function(event) {
    if (event.target.classList.contains("modal")) {
        event.target.style.display = "none";
    }
}
//codigo de descuento 
function aplicarDescuento() {
    const select = document.getElementById('codigo_descuento');
    const opt = select.options[select.selectedIndex];
    const desc = parseFloat(opt.getAttribute('data-desc')) || 0; // porcentaje
    const idPromo = select.value || ""; // id_promo seleccionado
    document.getElementById('id_promo').value = idPromo;

    const subtotal = parseFloat(document.getElementById('subtotal').value) || 0;
    const total = subtotal - (subtotal * desc / 100);

    document.getElementById('total').value = total.toFixed(2);
    document.getElementById('total_con_descuento').innerHTML =
        `<p><strong>Descuento:</strong> ${desc}%</p>
         <p><strong>Total con descuento:</strong> $${total.toFixed(2)}</p>`;
}
</script>


<script src="../js/menu.js"></script>
<script src="../Js/hambusqueda.js"></script>
<style>
/* --- ESTILO GENERAL DEL FORMULARIO --- */
input[type="text"],
input[type="email"],
select {
  width: 100%;
  padding: 12px 15px;
  border-radius: 12px;
  border: 1.8px solid #5b95ecff;
  font-size: 16px;
  background-color: #fffafc;
  color: #4a306d;
  transition: all 0.3s ease;
  box-shadow: inset 0 2px 5px rgba(210, 150, 240, 0.15);
}

input[type="text"]:focus,
input[type="email"]:focus,
select:focus {
  border-color: #5b95ecff;
  box-shadow: 0 0 8px rgba(181, 125, 224, 0.3);
  outline: none;
}

/* Contenedor de botones del formulario */
.botones-form {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 15px;
}

/* --- BOTONES PRINCIPALES Y SECUNDARIOS (todos iguales) --- */
button,
input[type="submit"] {
  background: linear-gradient(135deg, #5b95ecff, #a487ff);
  color: white;
  border: none;
  border-radius: 25px;
  padding: 12px 26px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(120, 80, 220, 0.4);
}

button:hover,
input[type="submit"]:hover {
  transform: translateY(-2px);
  background: linear-gradient(135deg, #7ea9ff, #c38bfa);
  box-shadow: 0 6px 15px rgba(140, 90, 230, 0.45);
}

/* Botón "Agrega Productos" especial */
button.agregar {
  background: linear-gradient(135deg, #cba7ff, #5b95ecff);
  color: white;
  border: none;
  border-radius: 30px;
  padding: 12px 28px;
  font-size: 17px;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(203, 167, 255, 0.4);
}

button.agregar:hover {
  transform: translateY(-3px);
  background: linear-gradient(135deg, #b983f9, #5b95ecff);
}
<style>
/* --- ESTILO GENERAL DEL FORMULARIO --- */
input[type="text"],
input[type="email"],
select {
  width: 100%;
  padding: 12px 15px;
  border-radius: 12px;
  border: 1.8px solid #5b95ecff;
  font-size: 16px;
  background-color: #fffafc;
  color: #4a306d;
  transition: all 0.3s ease;
  box-shadow: inset 0 2px 5px rgba(210, 150, 240, 0.15);
}

input[type="text"]:focus,
input[type="email"]:focus,
select:focus {
  border-color: #5b95ecff;
  box-shadow: 0 0 8px rgba(181, 125, 224, 0.3);
  outline: none;
}

/* Contenedor de botones del formulario */
.botones-form {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 15px;
}

/* --- BOTONES PRINCIPALES Y SECUNDARIOS (Confirmar, Vaciar y Regresar) --- */
input[type="submit"],
input[type="button"] {
  background: linear-gradient(135deg, #5b95ecff, #a487ff);
  color: white;
  border: none;
  border-radius: 25px;
  padding: 12px 28px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(120, 80, 220, 0.4);
  margin: 6px;
}

/* ✨ Hover bonito */
input[type="submit"]:hover,
input[type="button"]:hover {
  transform: translateY(-2px);
  background: linear-gradient(135deg, #7ea9ff, #c38bfa);
  box-shadow: 0 6px 15px rgba(140, 90, 230, 0.45);
}

/* 📱 Responsive: botones en columna en pantallas pequeñas */
@media (max-width: 600px) {
  input[type="submit"],
  input[type="button"] {
    width: 90%;
    display: block;
    margin: 10px auto;
  }
}

/* Botón "Agrega Productos" especial */
button.agregar {
  background: linear-gradient(135deg, #cba7ff, #5b95ecff);
  color: white;
  border: none;
  border-radius: 30px;
  padding: 12px 28px;
  font-size: 17px;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(203, 167, 255, 0.4);
}

button.agregar:hover {
  transform: translateY(-3px);
  background: linear-gradient(135deg, #b983f9, #5b95ecff);
}
</style>

</body>
</html>
