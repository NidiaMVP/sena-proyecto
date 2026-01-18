<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale.0">
    <title>Productos Niños</title>
    <link rel="stylesheet" type="text/css" href="../Css/maqueta.css" />
    <link rel="stylesheet" type="text/css" href="../Css/productos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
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
        <li><a href="#">Adultos</a></li>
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
</div></div>

<h1>Productos Adultos</h1>

<?php
include "../Php/Conexion.php";

// Filtros desde la URL
$filtro_color   = isset($_GET['color']) ? $_GET['color'] : '';
$filtro_marca   = isset($_GET['marca']) ? $_GET['marca'] : '';
$filtro_silueta = isset($_GET['silueta']) ? $_GET['silueta'] : '';

// Consulta base (restringida a id_talla = 1 -> Niños)
$sql = "SELECT g.id_gorra, g.gorra_nombre, g.gorra_descp, g.gorra_color, g.gorra_imagen, 
               g.gorra_stock, g.gorra_precio, 
               t.talla_descp, s.silueta_descp, m.marca_descp
        FROM gorra g
        INNER JOIN talla t ON g.id_talla = t.id_talla
        INNER JOIN silueta s ON g.id_silueta = s.id_silueta
        INNER JOIN marca m ON g.id_marca = m.id_marca
        WHERE g.id_talla = 2";   // <--- SOLO ADULTOS

// Aplicar filtros dinámicos
if (!empty($filtro_color)) {
    $sql .= " AND g.gorra_color = '" . $conexion->real_escape_string($filtro_color) . "'";
}
if (!empty($filtro_marca)) {
    $sql .= " AND g.id_marca = '" . intval($filtro_marca) . "'";
}
if (!empty($filtro_silueta)) {
    $sql .= " AND g.id_silueta = '" . intval($filtro_silueta) . "'";
}

$resultado = $conexion->query($sql);

// Opciones de filtros (solo adultos)
$colores  = $conexion->query("SELECT DISTINCT gorra_color FROM gorra WHERE id_talla=1 ORDER BY gorra_color ASC");
$marcas   = $conexion->query("SELECT * FROM marca WHERE id_marca IN (SELECT DISTINCT id_marca FROM gorra WHERE id_talla=1) ORDER BY marca_descp ASC");
$siluetas = $conexion->query("SELECT * FROM silueta WHERE id_silueta IN (SELECT DISTINCT id_silueta FROM gorra WHERE id_talla=1) ORDER BY silueta_descp ASC");

// Función para mostrar stock
function mostrarStock($stock) {
    if ($stock == 0) {
        return "<span style='color:white; background:red; padding:2px 6px; border-radius:4px;'>Agotado</span>";
    } else {
        return $stock;
    }
}
?>

<!-- FORMULARIO DE FILTROS (sin talla) -->
<form method="GET" style="margin:20px; padding:10px; border:1px solid #ddd; background:#f9f9f9;">
    <label>Color:</label>
    <select name="color">
        <option value="">Todos</option>
        <?php while ($c = $colores->fetch_assoc()) { ?>
            <option value="<?= $c['gorra_color']; ?>" <?= ($filtro_color == $c['gorra_color']) ? 'selected' : ''; ?>>
                <?= $c['gorra_color']; ?>
            </option>
        <?php } ?>
    </select>

    <label>Marca:</label>
    <select name="marca">
        <option value="">Todas</option>
        <?php while ($m = $marcas->fetch_assoc()) { ?>
            <option value="<?= $m['id_marca']; ?>" <?= ($filtro_marca == $m['id_marca']) ? 'selected' : ''; ?>>
                <?= $m['marca_descp']; ?>
            </option>
        <?php } ?>
    </select>

    <label>Silueta:</label>
    <select name="silueta">
        <option value="">Todas</option>
        <?php while ($s = $siluetas->fetch_assoc()) { ?>
            <option value="<?= $s['id_silueta']; ?>" <?= ($filtro_silueta == $s['id_silueta']) ? 'selected' : ''; ?>>
                <?= $s['silueta_descp']; ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit">Filtrar</button>
</form>

<div id="productos-contenedor">
<?php
if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        echo "<div class='producto'>
            <img src='../Php/" . $fila["gorra_imagen"] . "' alt='gorra_imagen' class='producto-img' onclick='abrirModal(" . $fila["id_gorra"] . ")'>
            <div class='producto-info'>
                <p><strong>" . $fila["gorra_nombre"] . "</strong></p>
                <p><strong>Precio:</strong> $" . $fila["gorra_precio"] . "</p>
            </div>
        </div>";

        echo "<div id='modal_" . $fila["id_gorra"] . "' class='modal'>
                <div class='modal-contenido'>
                    <span class='cerrar' onclick='cerrarModal(" . $fila["id_gorra"] . ")'>&times;</span>
                    <img src='../Php/" . $fila["gorra_imagen"] . "' alt='gorra_imagen' class='modal-img'>
                    <h2>" . $fila["gorra_nombre"] . "</h2>
                    <p>" . $fila["gorra_descp"] . "</p>
                    <p><strong>Stock:</strong> " . mostrarStock($fila["gorra_stock"]) . "</p>
                    <p><strong>Precio:</strong> $" . $fila["gorra_precio"] . "</p>
                    <p><strong>Talla:</strong> " . $fila["talla_descp"] . "</p>
                    <p><strong>Color:</strong> " . $fila["gorra_color"] . "</p>
                    <p><strong>Silueta:</strong> " . $fila["silueta_descp"] . "</p>
                    <p><strong>Marca:</strong> " . $fila["marca_descp"] . "</p>

                    <form method='POST' action='../Php/Acarrito.php'>
                        <input type='hidden' name='id_gorra' value='" . $fila["id_gorra"] . "'>
                        <input type='number' name='cantidad' min='1' max='" . min($fila["gorra_stock"], 5) . "' required placeholder='Cantidad'>
                        <input type='submit' value='Agregar al Carrito'>
                    </form>
                </div>
            </div>";
    }
} else {
    echo "<p>No se encontraron productos de adultos con los filtros seleccionados.</p>";
}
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
</div>
<button id="btnArriba">↑</button>

  <script>
    // Obtener el botón
    const btnArriba = document.getElementById("btnArriba");

    // Mostrar el botón cuando se baja 200px
    window.onscroll = function() {
      if (document.documentElement.scrollTop > 200) {
        btnArriba.style.display = "block";
      } else {
        btnArriba.style.display = "none";
      }
    };

    // Al hacer click, subir al inicio
    btnArriba.addEventListener("click", () => {
      window.scrollTo({
        top: 0,
        behavior: "smooth" // desplazamiento suave
      });
    });

function abrirModal(id) {
    document.getElementById("modal_" + id).style.display = "block";
}
function cerrarModal(id) {
    document.getElementById("modal_" + id).style.display = "none";
}
window.onclick = function(event) {
    let modales = document.getElementsByClassName('modal');
    for (let i = 0; i < modales.length; i++) {
        if (event.target == modales[i]) {
            modales[i].style.display = "none";
        }
    }
}
</script>
<script src="../js/menu.js"></script>
<script src="../Js/hambusqueda.js"></script>
</body>
</html>
