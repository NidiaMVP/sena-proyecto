<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale.0">
        <title>Empresa Diamond Cap</title>
        <link rel="stylesheet" type="text/css" href="../Css/maqueta.css"/>
        <link rel="stylesheet" type="text/css" href="../Css/nempresa.css"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    </head>

    <body>
        <center>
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
                <div id="contenido"><br>
                    <table><TR>
                            </TR><td><h1>🎯 Nuestra Mision 💼</h1>En Diamond Cap nos especializamos en ofrecer una amplia variedad de gorras de las mejores marcas y estilos, adaptadas a todos los estilos y necesidades. 
                                Brindando a nuestros clientes productos de calidad. Nos comprometemos a proporcionar una experiencia de compra segura, ágil y satisfactoria, asegurando que cada 
                                cliente encuentre la gorra perfecta para complementar su estilo personal y tanto como el cliente y nosotros quedemos satisfechos. </td>
                        <td><br><br>
                              <img src="../Imagenes/gorras/looneytunes.webp" width="400" height="400">  
                            </td></TR>
                      
                        <TR>
                            
                            </TR><TR><td><br><br>
                              <img src="../Imagenes/Boinas/Boina 30.jpeg" width="400" height="400">  
                            </td>
                            <td><h1>✨ Nuestra vision 🌟</h1>Para mediados de 2030, Diamond Cap se proyecta como un referente en la distribución mayorista de gorras en Colombia, con múltiples puntos de venta estratégicamente ubicados en Bogotá y otras ciudades clave del país. 
                                Aspiramos a consolidar una red estable de clientes mayoristas recurrentes, ofreciendo productos de alta calidad, variedad y precios competitivos. Además, buscamos incrementar significativamente las 
                                visitas a nuestra página web, convirtiéndola en una plataforma de referencia para nuestros clientes, respaldada por un servicio al cliente excepcional que impulse el crecimiento y éxito de nuestros socios comerciales.</td>
                        </TR>
                        
                            </TR><TR>
                            <td><h1>💎 Historia Empresa Diamond Cap 🧢</h1>Diamond Cap nació gracias a la pasión de Ever Quiceno, un viejo amigo con un gusto inigualable por las gorras. 
                                Desde siempre, Ever compraba gorras para combinar con cada uno de sus atuendos diarios. 
                                Un día, inspirado por su afición, tuvo la idea de convertir su pasión en un negocio.
                                Comenzó vendiendo algunas gorras de su colección. Poco a poco, fue generando ingresos y consiguió su primer proveedor. 
                                Con esfuerzo y dedicación, su pequeño emprendimiento fue creciendo, lo que le permitió alquilar un local para atender a más clientes.
                                Gracias al éxito de su propuesta y al compromiso con la calidad, Ever logró adquirir un local más grande. 
                                También cambió de proveedor para ofrecer gorras de mejor calidad y con materiales de excelencia.
                                Hoy, debido a la eficacia del negocio y al creciente interés por los productos, ha decidido expandir su emprendimiento creando una página web que le permita darse a conocer más en la localidad. 
                                Motivo por el cual nos contrató a nosotros para crear dicha página web con esta plataforma buscamos hacer que Diamond Cap sea más reconocida y facilitar aún más el proceso de compra para nuestros clientes. 
                                Queremos que nuestros clientes se sientan en confianza y en comodidad al navegar por nuestro sitio web y les genere interés por nuestros productos.
</td>
                       <td><br><br><br><br><br><br><br><br>
                              <img src="../Imagenes/gorras/botimont store.webp" width="400" height="400">  
                            </td></TR>
                            <TR>
                            </TR><TR><td><br><br>
                              <img src="../Imagenes/GORROS/3.png" width="400" height="400">  
                            </td>
                            <td><h1>🧢 ¿Quienes Somos? 👥</h1>Somos un grupo de jóvenes creativos y apasionados por el mundo de la publicidad, el diseño y la moda urbana. 
                                Nos une un interés en común: la empresa Diamond Cap, una marca que admiramos por su estilo, autenticidad y enfoque innovador en la venta y promoción de gorras. 
                                Nos inspiramos en Diamond Cap para explorar nuevas formas de comunicar y conectar con las personas a través de un accesorio que va más allá de lo estético. 
                                Vemos a las gorras como un medio ideal para transmitir identidad, mensajes visuales que impactan.</td>
                            </TR>
                    <TR><td><h1>🎥 Descubre nuestro local de gorras 🎩
</h1>Visítanos y encuentra los diseños más exclusivos y modernos para todos los estilos.
Te esperamos con variedad, calidad y los mejores precios. ¡Ven y elige tu gorra favorita!</td><td>
                            <video width="600" height="350" autoplay muted loop playsinline>
  <source src="../Imagenes/VIDEO.mp4" type="video/mp4"></td></TR>
                    </table>
    <iframe src="https://www.google.com/maps/embed?pb=!3m2!1ses-419!2sco!4v1760563472656!5m2!1ses-419!2sco!6m8!1m7!1skv9zf0E3bcE4uQNd6KcMlQ!2m2!1d4.54918745759677!2d-74.0925973509359!3f294.44985848986886!4f1.906001585258636!5f0.7820865974627469" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    
                </div>
                <div id="pie">
    <div class="contenedor-pie">

        <!-- Columna 1 - Sobre nosotros -->
        <div class="columna">
            <h3>Sobre Diamond Cap</h3>
            <a href="#">Quiénes somos</a>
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
            <script src="../Js/hambusqueda.js"></script>
<script src="../js/menu.js"></script>

    </body>
</html>
