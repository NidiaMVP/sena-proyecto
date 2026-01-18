<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuidado de tus Gorras</title>
    <link rel="stylesheet" type="text/css" href="../Css/maqueta.css"/>
    <link rel="stylesheet" type="text/css" href="../Css/cuidado.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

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
    <div id="contenido">
        <h1>Cómo Cuidar Tu Gorra 🧢</h1> <br><br>
        <p>Mantén tu gorra como nueva con estos consejos:</p>
        <br>
        <ul>
            <li><img src="../imagenes/jabon.png" alt="Agua"> Usa agua tibia y jabón suave.</li>
            <li><img src="../imagenes/istockphoto-1997106879-1024x1024.jpg" alt="No lavadora"> Evita la lavadora para conservar su forma.</li>
            <li><img src="../imagenes/cepillo.png" alt="Cepillo"> Utiliza un cepillo suave para limpiar la suciedad.</li>
            <li><img src="../imagenes/sol.png" alt="Secado"> Déjala secar al aire libre, evitando el sol directo.</li>
            <li><img src="../imagenes/frsco.png" alt="Almacenamiento"> Guárdala en un lugar fresco y seco.</li>
        </ul>

        <div class="dry-cleaning">
            <h2>Lavado en Seco 🧼</h2>
            <p>Si prefieres evitar el agua, puedes limpiar tu gorra en seco con espuma especial y un paño suave.</p>
        </div>
        <div class="images"><a href="./Productos.php">
            <img src="../imagenes/gorra reluciente.png" alt="Gorra limpia">
    <a href="./INICIO DE SESION.html">
        <img src="../imagenes/inicio.png" alt="inicia">
        
   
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
            <a href="#">Cuidado de tu gorra</a>
            <h3>Aprender a usar todas las funciones</h3>
            <a href="../Documentos/Manual de usuario.pdf" target="_blank">
            Manual del Usuario
            </a>

        </div>

    </div>
</div></center>
<script src="../js/menu.js"></script>         
<script src="../Js/hambusqueda.js"></script>
    </body>
</html>

