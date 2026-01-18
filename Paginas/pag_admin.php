<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['id_tipo_usu'] != 1) {
    echo "<script>alert('Acceso no autorizado'); window.location='../index.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" type="text/css" href="../Css/maqueta.css"/>
    <link rel="stylesheet" type="text/css" href="../Css/admin.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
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
                <div id="botones-secciones">
    <button onclick="mostrarSeccion('productos')">Productos</button>
    <button onclick="mostrarSeccion('usuario')">Usuarios</button>
    <button onclick="mostrarSeccion('ventas')">Ventas</button>
    <button onclick="mostrarSeccion('mensaje')">Mensajes</button>
    <button onclick="mostrarSeccion('promo')">Promociones</button>
   <a href="./Acciones_jefe.html" class="btn-jefe">Acciones Jefe</a>

</div>

        <?php
include "../Php/Conexion.php";

// el JOIN es para obtener los nombres en lugar del id
$query = "SELECT g.id_gorra, g.gorra_nombre, g.gorra_descp, g.gorra_color, g.gorra_imagen,
                 g.gorra_stock, g.gorra_precio, t.talla_descp, s.silueta_descp, m.marca_descp, d.estado 
          FROM gorra g
          INNER JOIN talla t ON g.id_talla = t.id_talla
          INNER JOIN silueta s ON g.id_silueta = s.id_silueta
          INNER JOIN marca m ON g.id_marca = m.id_marca
          INNER JOIN destacada d ON g.id_destacada = d.id_destacada
          ORDER BY g.id_gorra ASC";


$resultado = $conexion->query($query);
?>
<?php
function mostrarStock($stock) {
    if ($stock == 0) {
        return '<span style="color:white; background:red; padding:2px 6px; border-radius:4px;">Agotado</span>';
    } else {
        return $stock;
    }
}
?>

<div id="productos" class="seccion">



<h1>Productos</h1>
<button onclick="abrirModalInsertar()" class="btn btn-insertar">➕ Insertar Producto</button>

<br><br>
<!-- Tabla de productos -->
<table>
  <thead>
    <tr>
      <th>Nro.</th>
      <th>Nombre</th>
      <th>Descripción</th>
      <th>Color</th>
      <th>Imagen</th>
      <th>Stock</th>
      <th>Precio</th>
      <th>Talla</th>
      <th>Silueta</th>
      <th>Marca</th>
      <th>Destacada</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($fila = $resultado->fetch_assoc()) { ?>
      <tr>
        <td><?= $fila["id_gorra"]; ?></td>
        <td><?= $fila["gorra_nombre"]; ?></td>
        <td><?= $fila["gorra_descp"]; ?></td>
        <td><?= $fila["gorra_color"]; ?></td>
        <td><img src='../Php/<?= $fila["gorra_imagen"]; ?>' width='50'></td>
        <td><?= mostrarStock($fila["gorra_stock"]); ?></td>
        <td><?= $fila["gorra_precio"]; ?></td>
        <td><?= $fila["talla_descp"]; ?></td>
        <td><?= $fila["silueta_descp"]; ?></td>
        <td><?= $fila["marca_descp"]; ?></td>
        <td><?= $fila["estado"]; ?></td>
        <td>
          <button onclick="abrirModalEditar(<?= $fila['id_gorra']; ?>)">✏️ Editar</button>
        </td>
      </tr>
    <?php } ?>
  </tbody>
</table>

<!-- ================= MODAL INSERTAR ================= -->
<div id="modalInsertar" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
background-color:rgba(0,0,0,0.6); justify-content:center; align-items:center; z-index:1000;">
  <div style="background:#fff; padding:20px; border-radius:10px; width:400px; max-height:90vh; overflow:auto;">
    <h3>Insertar Producto</h3>
    <form method="POST" enctype="multipart/form-data" action="../Php/crear.php">
      <input type="text" name="gorra_nombre" placeholder="Nombre" required><br>
      <input type="text" name="gorra_descp" placeholder="Descripción" required><br>
      <input type="text" name="gorra_color" placeholder="Color" required><br>
      <input type="number" name="gorra_stock" placeholder="Stock" required><br>
      <input type="number" step="0.01" name="gorra_precio" placeholder="Precio" required><br>

      <select name="id_talla" required>
        <?php
        $qTallas = $conexion->query("SELECT * FROM talla");
        while ($t = $qTallas->fetch_assoc()) {
          echo "<option value='{$t['id_talla']}'>{$t['talla_descp']}</option>";
        }
        ?>
      </select><br>

      <select name="id_silueta" required>
        <?php
        $qSil = $conexion->query("SELECT * FROM silueta");
        while ($s = $qSil->fetch_assoc()) {
          echo "<option value='{$s['id_silueta']}'>{$s['silueta_descp']}</option>";
        }
        ?>
      </select><br>

      <select name="id_marca" required>
        <?php
        $qMar = $conexion->query("SELECT * FROM marca");
        while ($m = $qMar->fetch_assoc()) {
          echo "<option value='{$m['id_marca']}'>{$m['marca_descp']}</option>";
        }
        ?>
      </select><br>

      <select name="id_destacada" required>
        <option value="1">Sí</option>
        <option value="0">No</option>
      </select><br>

      <input type="file" name="gorra_imagen" required><br><br>
      <button type="submit">Guardar</button>
      <button type="button" onclick="cerrarModal('modalInsertar')">Cancelar</button>
    </form>
  </div>
</div>

<!-- ================= MODAL EDITAR ================= -->
<div id="modalEditar" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
background-color:rgba(0,0,0,0.6); justify-content:center; align-items:center; z-index:1000;">
  <div style="background:#fff; padding:20px; border-radius:10px; width:400px; max-height:90vh; overflow:auto;">
    <h3>Editar Producto</h3>
    <form id="formEditar" method="POST" enctype="multipart/form-data" action="../Php/actualizar.php">
      <input type="hidden" name="id_gorra" id="edit_id_gorra">
      <input type="text" name="gorra_nombre" id="edit_nombre" placeholder="Nombre" required><br>
      <input type="text" name="gorra_descp" id="edit_descp" placeholder="Descripción" required><br>
      <input type="text" name="gorra_color" id="edit_color" placeholder="Color" required><br>
      <input type="number" name="gorra_stock" id="edit_stock" placeholder="Stock" required><br>
      <input type="number" step="0.01" name="gorra_precio" id="edit_precio" placeholder="Precio" required><br>

      <select name="id_talla" id="edit_talla"></select><br>
      <select name="id_silueta" id="edit_silueta"></select><br>
      <select name="id_marca" id="edit_marca"></select><br>
      <select name="id_destacada" id="edit_destacada"></select><br>

      <input type="file" name="gorra_imagen"><br><br>
      <button type="submit">Guardar</button>
      <button type="button" onclick="cerrarModal('modalEditar')">Cancelar</button>
    </form>
  </div>
</div>

<script>
function abrirModalInsertar() {
  document.getElementById("modalInsertar").style.display = "flex";
}

function abrirModalEditar(id) {
  fetch('../Php/actualizar.php?id=' + id)
    .then(res => res.json())
    .then(data => {
      if (data.error) {
        alert("No se pudo cargar la información del producto");
        return;
      }

      document.getElementById("edit_id_gorra").value = data.id_gorra;
      document.getElementById("edit_nombre").value = data.gorra_nombre;
      document.getElementById("edit_descp").value = data.gorra_descp;
      document.getElementById("edit_color").value = data.gorra_color;
      document.getElementById("edit_stock").value = data.gorra_stock;
      document.getElementById("edit_precio").value = data.gorra_precio;

      cargarSelect('edit_talla', data.tallas, data.id_talla);
      cargarSelect('edit_silueta', data.siluetas, data.id_silueta);
      cargarSelect('edit_marca', data.marcas, data.id_marca);
      cargarSelect('edit_destacada', data.destacadas, data.id_destacada);

      document.getElementById("modalEditar").style.display = "flex";
    })
    .catch(err => {
      console.error(err);
      alert("Error cargando datos.");
    });
}

function cargarSelect(id, opciones, seleccionado) {
  let sel = document.getElementById(id);
  sel.innerHTML = '';
  opciones.forEach(op => {
    let opt = document.createElement('option');
    opt.value = op.id;
    opt.text = op.texto;
    if (op.id == seleccionado) opt.selected = true;
    sel.appendChild(opt);
  });
}

function cerrarModal(idModal) {
  document.getElementById(idModal).style.display = "none";
}
</script>
    

</div>
<?php
function mostrarTipoUsuario($tipo) {
    switch (strtolower($tipo)) {
        case 'admin':
        case 'administrador':
            return '<span style="color:white; background:green; padding:2px 6px; border-radius:4px;">Administrador</span>';
        case 'cliente':
            return '<span style="color:white; background:blue; padding:2px 6px; border-radius:4px;">Cliente</span>';
        case 'bloqueado':
            return '<span style="color:white; background:red; padding:2px 6px; border-radius:4px;">Bloqueado</span>';
        default:
            return '<span style="color:black; background:gray; padding:2px 6px; border-radius:4px;">Desconocido</span>';
    }
}
?>


<div id="usuario" class="seccion">
        <?php
include "../Php/Conexion.php";

//JOIN para obtener el nombre del rol en lugar del ID
$query = "SELECT u.id_usuario, u.nombre, u.apellido, u.contrasenia, u.correo, u.telefono, t.tipo_descp 
          FROM usuario u
          INNER JOIN tipo_usuario t ON u.id_tipo_usu = t.id_tipo_usu";

$resultado = $conexion->query($query);
?>

<h1>Usuarios</h1>
<br><br>
<table>
    <thead>
        <tr>
            <th>Nro.</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Contraseña</th>
            <th>Correo Electrónico</th>
            <th>Teléfono</th>
            <th>Rol</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($fila = $resultado->fetch_assoc()) { ?>
            <tr>
                <td><?= $fila["id_usuario"]; ?></td>
                <td><?= $fila["nombre"]; ?></td>
                <td><?= $fila["apellido"]; ?></td>
                <td><?= $fila["contrasenia"]; ?></td>
                <td><?= $fila["correo"]; ?></td>
                <td><?= $fila["telefono"]; ?></td>
                <td><?php echo mostrarTipoUsuario($fila['tipo_descp']); ?></td>             
                <td>
                    <a href="../php/EliminarU.php?id_usuario=<?php echo $fila['id_usuario']; ?>">
    <button style="background-color:red; color:white;">Bloquear</button>
</a>

                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>
</div>
   <div id="ventas" class="seccion" style="display: block;">
    <h1>Ventas</h1><br><br>
    <table border="0">
        <thead>
            <tr>
                <th>Nro. Venta</th>
                <th>Producto</th>
                <th>Precio Unitario</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Total</th>
                <th>Correo</th>
                <th>Fecha</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include '../Php/Conexion.php';

            $query = "SELECT 
                v.id_venta,
                g.gorra_nombre,
                dv.costo,
                dv.cantidad,
                v.subtotal,
                v.total,
                v.correo,
                v.fecha,
                v.estado
            FROM ventas v
            INNER JOIN detalle_venta dv ON v.id_venta = dv.id_venta
            INNER JOIN gorra g ON dv.id_gorra = g.id_gorra
            ORDER BY v.id_venta DESC";

            $resultado = $conexion->query($query);

            if (!$resultado) {
                die("Error en la consulta: " . $conexion->error);
            }

            if ($resultado->num_rows > 0) {
                while ($fila = $resultado->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $fila["id_venta"] . "</td>";
                    echo "<td>" . $fila["gorra_nombre"] . "</td>";
                    echo "<td>$" . number_format($fila["costo"], 2) . "</td>";
                    echo "<td>" . $fila["cantidad"] . "</td>";
                    echo "<td>$" . number_format($fila["subtotal"], 2) . "</td>";
                    echo "<td>$" . number_format($fila["total"], 2) . "</td>";
                    echo "<td>" . $fila["correo"] . "</td>";
                    echo "<td>" . $fila["fecha"] . "</td>";

                    // Mostrar estado
                    if ($fila["estado"] === "Completado") {
                        echo "<td><span class='etiqueta-completado'>✔ Completado</span></td>";
                    } elseif ($fila["estado"] === "Incumplido") {
                        echo "<td><span class='etiqueta-incumplido'>✘ Incumplido</span></td>";
                    } else {
                        echo "<td>
                                <button class='btn-estado' data-id='" . $fila["id_venta"] . "' data-estado='Completado'>Completado</button>
                                <button class='btn-estado' data-id='" . $fila["id_venta"] . "' data-estado='Incumplido'>Incumplido</button>
                              </td>";
                    }

                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='9'>No hay ventas registradas.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>


<div id="mensaje" class="seccion">
        <h1>Mensajes</h1>
<br><br>
<table>
    <thead>
        <tr>
            <th>Nro.</th>
            <th>Nombre</th>
            <th>Correo Electronico</th>
            <th>Mensaje</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include "../Php/Conexion.php";
        $query = "SELECT * FROM mensajes";
        $resultado = $conexion->query($query);
        while ($fila = $resultado->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $fila["id"] . "</td>";
            echo "<td>" . $fila["nombre"] . "</td>";
            echo "<td>" . $fila["correo"] . "</td>";
            echo "<td>" . $fila["mensaje"] . "</td>";
            echo "<td>" . $fila["fecha"] . "</td>";
            $estado = $fila["respondido"] ? "Respondido" : "Sin Responder";
            echo "<td>" . $estado . "</td>";
            if (!$fila["respondido"]) {
                echo "<td><form method='POST' action='../php/marcar_respondido.php'>
                        <input type='hidden' name='id' value='" . $fila["id"] . "'>
                        <button type='submit'>Marcar como Respondido</button>
                      </form></td>";
            } else {
                echo "<td><button disabled>✔</button></td>";
            }

            echo "</tr>";
        }
        ?>
    </tbody>
</table>
</div><div id="promo" class="seccion">
    <h1>Promociones</h1>
    <br><br>
    <table>
        <thead>
            <tr>
                <th>Nro.</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Fecha de inicio</th>
                <th>Usuario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include "../Php/Conexion.php";

            // Consulta con JOIN para traer también el nombre del usuario
            $query = "SELECT p.id_promo, p.nombre_promo, p.promo_desc, p.fecha_inicio,
                             u.nombre AS nombre_usuario
                      FROM promocion p
                      INNER JOIN usuario u ON p.id_usuario = u.id_usuario";

            $resultado = $conexion->query($query);

            while ($fila = $resultado->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $fila["id_promo"] . "</td>";
                echo "<td>" . $fila["nombre_promo"] . "</td>";
                echo "<td>" . $fila["promo_desc"] . "</td>";
                echo "<td>" . $fila["fecha_inicio"] . "</td>";
                echo "<td>" . $fila["nombre_usuario"] . "</td>";
                echo "<td>
                        <a href='../Php/EliminarU.php?id=" . $fila['id_promo'] . "' class='btn btn-eliminar'>Eliminar</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
<?php
$sql = "SELECT contador FROM visitas WHERE id=1";
$result_visitas = $conexion->query($sql);

if ($result_visitas && $row_visitas = $result_visitas->fetch_assoc()) {
    $visitas = $row_visitas['contador'];
    $nueva_visita = $visitas + 1;
    $sql = "UPDATE visitas SET contador=$nueva_visita WHERE id=1";
    $conexion->query($sql);
} else {
    $nueva_visita = 1;
    $sql = "INSERT INTO visitas (id, contador) VALUES (1, $nueva_visita)";
    $conexion->query($sql);
}


                ?> </div>
            </tbody>
        </table></div>
                <br><br><hr><br><br>

        <h2>Número de visitas: <?= $nueva_visita ?></h2><div id="exportar"><br>
        <a href="../php/exportarP.php" class="btn">Exportar Productos PDF</a>
        <a href="../php/exportarU.php" class="btn">Exportar Usuarios PDF</a>
        <a href="../php/exportarPR.php" class="btn">Exportar Ventas PDF</a><br><br><hr><br><br>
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
            <a href="./cuidado.php">Cuidado de tu gorra</a>
            <h3>Aprender a usar todas las funciones</h3>
            <a href="../Documentos/Manual de usuario.pdf" target="_blank">
            Manual del Usuario
            </a>

        </div>

    </div>
</div>
            
<script>
function mostrarSeccion(seccionId) {
    const secciones = document.querySelectorAll('.seccion');
    secciones.forEach(seccion => {
        seccion.style.display = 'none';
    });
    document.getElementById(seccionId).style.display = 'block';
}

// Mostrar "productos" por defecto al cargar
window.onload = function() {
    mostrarSeccion('productos');
};

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('.btn-estado').forEach(button => {
        button.addEventListener('click', function () {
            const idVenta = this.dataset.id;
            const nuevoEstado = this.dataset.estado;
            const celda = this.parentElement;

            fetch('../Php/marcar_completo.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'id_venta=' + idVenta + '&estado=' + nuevoEstado
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim() === "ok") {
                    if (nuevoEstado === "Completado") {
                        celda.innerHTML = '<span class="etiqueta-completado">✔ Completado</span>';
                    } else if (nuevoEstado === "Incumplido") {
                        celda.innerHTML = '<span class="etiqueta-incumplido">✘ Incumplido</span>';
                    }
                } else {
                    alert("Error al actualizar la venta.");
                }
            });
        });
    });
});
</script>
<script src="../js/menu.js"></script>

<script src="../Js/hambusqueda.js"></script>
    </body>
</html>





