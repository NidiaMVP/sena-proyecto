<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Formulario Registro</title>
  <link rel="stylesheet" type="text/css" href="../Css/maqueta.css"/>
  <link rel="stylesheet" type="text/css" href="../Css/contacto.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body><div id="contenedor">
        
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
                // Ir a su página según el tipo de usuario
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
                <?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include '../php/Conexion.php'; // Ajusta ruta si tu archivo está en otra carpeta

$nombre_contacto = '';
$correo_contacto = '';

// 1) Intentar desde la sesión (si ya guardas estos datos al iniciar sesión)
if (!empty($_SESSION['nombre']) && !empty($_SESSION['apellido'])) {
    $nombre_contacto = $_SESSION['nombre'] . ' ' . $_SESSION['apellido'];
}
if (!empty($_SESSION['correo'])) {
    $correo_contacto = $_SESSION['correo'];
}

// 2) Si no están completos pero hay id_usuario, traer desde la BD
if (isset($_SESSION['id_usuario']) && ($nombre_contacto === '' || $correo_contacto === '')) {
    $id_usuario = (int) $_SESSION['id_usuario'];
    $sqlUser = "SELECT nombre, apellido, correo FROM usuario WHERE id_usuario = $id_usuario LIMIT 1";
    if ($res = mysqli_query($conexion, $sqlUser)) {
        if ($u = mysqli_fetch_assoc($res)) {
            if ($nombre_contacto === '') { $nombre_contacto = $u['nombre'] . ' ' . $u['apellido']; }
            if ($correo_contacto === '') { $correo_contacto = $u['correo']; }
        }
        mysqli_free_result($res);
    }
}
?>

<div id="contenido">
  <div class="contenedor-centro">
    <div class="caja1">
      <h3>¿Tienes alguna duda?</h3>

      <form action="../php/guardar_mensaje.php" method="POST">
        <label for="nombre">Nombre:</label><br>
        <input
          type="text"
          id="nombre"
          name="nombre"
          value="<?php echo htmlspecialchars($nombre_contacto, ENT_QUOTES, 'UTF-8'); ?>"
          required
          readonly
        ><br><br>

        <label for="correo">Correo electrónico:</label><br>
        <input
          type="email"
          id="correo"
          name="correo"
          value="<?php echo htmlspecialchars($correo_contacto, ENT_QUOTES, 'UTF-8'); ?>"
          required
          readonly
        ><br><br>

        <label for="mensaje">Mensaje:</label><br>
        <textarea id="mensaje" name="mensaje" rows="5" required></textarea><br><br>

        <button id="boton" type="submit">Enviar Mensaje</button>
      </form>

      <form action="../index.php">
        <input type="submit" value="Regresar">
      </form>
    </div>
  </div>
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
            <a href="#">Contáctanos</a>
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
</center>
<script src="../js/menu.js"></script>
<script src="../Js/hambusqueda.js"></script>
</body>
</html>
