<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Principal</title>
    <link rel="stylesheet" type="text/css" href="./Css/maqueta.css">
    <link rel="stylesheet" type="text/css" href="./Css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div id="encabezado"><div id="menu">
    <br><br><br><br><br>
    <div class="topbar">
    <img src="./Imagenes/logo.png" width="90" height="90" alt="Logotipo">
    <div class="hamburguesa" onclick="toggleMenu()">
        <i class="fas fa-bars"></i>
    </div></div>
    <ul id="button">
        <li><a href="#">Inicio</a></li>
        <li><a href="./Paginas/Productos.php">Productos</a></li>
        <li><a href="./Paginas/ProductosN.php">Niños</a></li>
        <li><a href="./Paginas/ProductosA.php">Adultos</a></li>
        <div style="text-align: center;">
            <!-- Carrito -->
            <a href="./Paginas/Vcarrito.php" style="text-decoration:none;">
                <img src="./Imagenes/carrito.png" width="45" height="45">
            </a>

            <!-- Usuario -->
            <?php
            if (isset($_SESSION["id_usuario"])) {
                // Ir a su página según el tipo de usuario
                $paginaUsuario = ($_SESSION["id_tipo_usu"] == 1) ? "pag_admin.php" : "pag_user.php";
                echo "
                    <a href='./paginas/$paginaUsuario' style='text-decoration:none; display:inline-flex; align-items:center; gap:6px; color:white;'>
                        <img src='./Imagenes/Usuario.png' width='45' height='45'>
                        <span>" . $_SESSION['nombre'] . "</span>
                    </a>
                ";
            } else {
                echo "
                    <a href='./Paginas/INICIO DE SESION.html' style='text-decoration:none; display:inline-flex; align-items:center; gap:6px; color:white;'>
                        <img src='./Imagenes/Usuario.png' width='45' height='45'>
                        <span>Acceder</span>
                    </a>
                ";
            }
            ?>
        </div>
    </ul>
</div>
<div class="banner-wrapper">
    <div class="contenido-banner">
      <div class="banner-container">
        <div class="banner-imagenes">
          <img src="./Imagenes/1.png" alt="Imagen 1">
          <img src="./Imagenes/2.png" alt="Imagen 2">
          <img src="./Imagenes/3.png" alt="Imagen 3">
          <img src="./Imagenes/4.png" alt="Imagen 4">
          <img src="./Imagenes/5.png" alt="Imagen 5">
          <img src="./Imagenes/6.png" alt="Imagen 6">
          <img src="./Imagenes/7.png" alt="Imagen 7">
        </div>
        <div class="dots"></div>
      </div>
    </div>
  </div>

<div id="contenido">
  
<center><h1>Productos Destacados</h1>
<div id="destacados">
<?php
    include "./Php/Conexion.php";
    $query = "SELECT * FROM gorra WHERE id_destacada = 1";
    $resultado = $conexion->query($query);

    while ($fila = $resultado->fetch_assoc()) {
        echo "
        <div class='producto producto-item'>
            <a href='./paginas/productos.php?id=" . $fila["id_gorra"] . "'>
                <img class='img-prod' src='./Php/" . $fila["gorra_imagen"] . "' alt='gorra_imagen'>
                <div class='producto-info'>
                    <p><strong>" . $fila["gorra_nombre"] . "</strong></p>
                    <p>" . $fila["gorra_descp"] . "</p>
                </div>
            </a>
        </div>";
    }
?>
</div>
<button id="boton-retroceder" onclick="mostrarAnterior()">Anterior</button>
<button id="boton-avanzar" onclick="mostrarSiguiente()">Siguiente</button>

                <div id="curiosidades">
        <h1>¿Sabias Que?</h1>
        <div class="curio-grid">
            <div class="curio-box">
                <h3>Gorras</h3>
                <ul>
                    <li>La gorra de béisbol nació en 1849 con los New York Knickerbockers.</li>
                    <li>Snapback vs Fitted: ajustable vs talla exacta.</li>
                    <li>Ícono cultural en el hip-hop y el skate.</li>
                    <li>Flat caps originarias de Inglaterra en el siglo XVI.</li>
                    <li>Trucker caps nacieron como promoción para granjeros.</li>
                    <li>Michael Jackson también ayudó a popularizarlas.</li>
                </ul>
            </div>

            <div class="curio-box">
                <h3>Boinas</h3>
                <ul>
                    <li>Origen campesino y militar en Europa.</li>
                    <li>Icono de intelectuales y artistas.</li>
                    <li>Moda femenina en pasarelas.</li>
                    <li>Boinas de colores en unidades militares.</li>
                    <li>Pablo Picasso era fanático de las boinas.</li>
                </ul>
            </div>

            <div class="curio-box">
                <h3>Gorros</h3>
                <ul>
                    <li>Usados por obreros y pescadores para el frío.</li>
                    <li>Básico en la cultura skater y urbana.</li>
                    <li>Pompones como distinción militar y artesanal.</li>
                    <li>Vikingos usaban gorros de lana, no con cuernos.</li>
                    <li>La palabra "beanie" viene de “bean” (frijol).</li>
                </ul>
            </div>

            <div class="curio-box bonus">
                <h3>Bonus</h3>
                <ul>
                    <li>La gorra al revés es símbolo de rebeldía desde los 90s.</li>
                    <li>Existen gorras con paneles solares para cargar el celular.</li>
                    <li>Gorras de edición limitada pueden costar hasta 10,000 USD.</li>
                </ul>
            </div>
        </div>
            </div>
            <div id="reseñas">
   <h1>Reseñas</h1>
<div class="reseñas-grid">
    <?php
    include "./Php/Conexion.php";
    $query = "SELECT * FROM resena";
    $resultado = $conexion->query($query);

    while ($fila = $resultado->fetch_assoc()) {
        echo '<div class="reseña resena-item">';
        echo '<h2>' . htmlspecialchars($fila["nombre"]) . ':</h2>';

        // Mostrar estrellas según la calificación
        echo '<div class="estrellas">';
        for ($i = 1; $i <= 5; $i++) {
            echo ($i <= $fila["estrellas"]) ? '★' : '☆';
        }
        echo '</div>';

        echo '<p>' . htmlspecialchars($fila["mensaje"]) . '</p>';
        echo '</div>';
    }
    ?>
</div>

<style>
.estrellas {
    color: gold;
    font-size: 1.2rem;
    margin-bottom: 5px;
}
</style>

    <br>
<button id="boton-retroceder" onclick="mostrarAnteriorResena()">Anterior</button>
<button id="boton-avanzar" onclick="mostrarSiguienteResena()">Siguiente</button>
    <br><br>
    </div>
   <div class="contenedor-centro">
    <div class="caja1">
        <h3>¿Quieres compartir tu experiencia?</h3>

        <?php
        // Asegurar sesión
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        include './php/conexion.php';

        $nombre_completo = "";
        $correo = "";

        if (isset($_SESSION['id_usuario'])) {
            $id_usuario = intval($_SESSION['id_usuario']);
            $queryUser = "SELECT nombre, apellido, correo 
                          FROM usuario 
                          WHERE id_usuario = $id_usuario 
                          LIMIT 1";
            $resultUser = mysqli_query($conexion, $queryUser);

            if ($resultUser && mysqli_num_rows($resultUser) > 0) {
                $userData = mysqli_fetch_assoc($resultUser);
                $nombre_completo = $userData['nombre'] . " " . $userData['apellido'];
                $correo = $userData['correo'];
            }
        }
        ?>

        <form action="./php/guardar_reseña.php" method="POST">
            
            <label for="nombre">Nombre:</label><br>
            <input type="text" id="nombre" name="nombre" 
                   value="<?php echo htmlspecialchars($nombre_completo); ?>" 
                   readonly required><br><br>

            <label for="rating">Calificación:</label>
            <div class="rating">
                <input type="radio" name="rating" id="star5" value="5"><label for="star5">★</label>
                <input type="radio" name="rating" id="star4" value="4"><label for="star4">★</label>
                <input type="radio" name="rating" id="star3" value="3"><label for="star3">★</label>
                <input type="radio" name="rating" id="star2" value="2"><label for="star2">★</label>
                <input type="radio" name="rating" id="star1" value="1"><label for="star1">★</label>
                <input type="radio" name="rating" id="star0" value="0" checked hidden>
            </div>
            <br>

            <label for="mensaje">Mensaje:</label><br>
            <textarea id="mensaje" name="mensaje" rows="5" required></textarea><br><br>

            <button id="boton" type="submit">Subir</button>
        </form>
        <p>Por favor, sé amable y honesto/a</p>
    </div>
</div>

</div>

</center>
       <div id="pie">
    <div class="contenedor-pie">

        <!-- Columna 1 - Sobre nosotros -->
        <div class="columna">
            <h3>Sobre Diamond Cap</h3>
            <a href="./Paginas/nuestra empresa.php">Quiénes somos</a>
            <a href=".\Documentos\Politicas de privacidad.pdf" target="_blank">
            Politicas de privacidad
            </a>
            <a href="./Paginas/contacto.php">Contáctanos</a>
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
            <a href="./Paginas/garantia.php">Garantías</a>
            <a href="./Paginas/promo.php">Promociones</a>
            <a href="./Paginas/cuidado.php">Cuidado de tu gorra</a>
            <h3>Aprender a usar todas las funciones</h3>
            <a href="./Documentos/Manual de usuario.pdf" target="_blank">
            Manual del Usuario
            </a>

        </div>

    </div>
</div>

</center>
    

    
<script>
    let currentImageIndex = 0;
  const bannerImages = document.querySelector('.banner-imagenes');
  const totalImages = document.querySelectorAll('.banner-imagenes img').length;
  const dotsContainer = document.querySelector('.dots');

  // Crear puntos según el número de imágenes
  for (let i = 0; i < totalImages; i++) {
    const dot = document.createElement("span");
    dot.addEventListener("click", () => goToImage(i));
    dotsContainer.appendChild(dot);
  }
  const dots = document.querySelectorAll(".dots span");

  function updateBanner() {
    const imageWidth = document.querySelector('.banner-container').clientWidth;
    bannerImages.style.transform = `translateX(-${currentImageIndex * imageWidth}px)`;
    dots.forEach((dot, i) => dot.classList.toggle("active", i === currentImageIndex));
  }

  function nextImage() {
    currentImageIndex = (currentImageIndex + 1) % totalImages;
    updateBanner();
  }

  function prevImage() {
    currentImageIndex = (currentImageIndex - 1 + totalImages) % totalImages;
    updateBanner();
  }

  function goToImage(index) {
    currentImageIndex = index;
    updateBanner();
  }

  // Cambio automático cada 4 segundos
  setInterval(nextImage, 3000);

  // Ajuste al cambiar el tamaño de pantalla
  window.addEventListener('resize', updateBanner);

  // Inicializar carrusel
  updateBanner();

let inicio = 0;
const cantidadPorPagina = 4;

function mostrarProductos() {
    const productos = document.querySelectorAll(".producto-item");
    const total = productos.length;

    productos.forEach(prod => prod.style.display = "none");

    for (let i = 0; i < cantidadPorPagina && i < total; i++) {
        let index = (inicio + i) % total;
        productos[index].style.display = "block";
    }
}

function mostrarSiguiente() {
    const productos = document.querySelectorAll(".producto-item");
    const total = productos.length;
    inicio = (inicio + cantidadPorPagina) % total;
    mostrarProductos();
}

function mostrarAnterior() {
    const productos = document.querySelectorAll(".producto-item");
    const total = productos.length;
    inicio = (inicio - cantidadPorPagina + total) % total;
    mostrarProductos();
}

let inicioResena = 0;
const cantidadPorPaginaResena = 6;

function mostrarResenas() {
    const resenas = document.querySelectorAll(".resena-item");
    const total = resenas.length;

    resenas.forEach(r => r.style.display = "none");

    for (let i = 0; i < cantidadPorPaginaResena && i < total; i++) {
        let index = (inicioResena + i) % total;
        resenas[index].style.display = "block";
    }
}

function mostrarSiguienteResena() {
    const resenas = document.querySelectorAll(".resena-item");
    const total = resenas.length;
    inicioResena = (inicioResena + cantidadPorPaginaResena) % total;
    mostrarResenas();
}

function mostrarAnteriorResena() {
    const resenas = document.querySelectorAll(".resena-item");
    const total = resenas.length;
    inicioResena = (inicioResena - cantidadPorPaginaResena + total) % total;
    mostrarResenas();
}

// Llamar ambas funciones al cargar la página
window.onload = function () {
    mostrarProductos();
    mostrarResenas();
};

</script>
<script src="./js/menu.js"></script>
<script src="./Js/hambusqueda.js"></script>

</body>
</html>
