<?php
include('Conexion.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Capturar datos del formulario
$nombre      = $_POST["nombre"];
$apellido    = $_POST["apellido"];
$documento   = $_POST["documento"];
$contrasenia = $_POST["contrasenia"]; 
$correo      = $_POST["correo"]; 
$telefono    = $_POST["telefono"];
$id_tipo_usu = 2; // Usuario normal

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Verificar si el correo ya existe
$sql_check_correo = "SELECT id_usuario FROM usuario WHERE correo = ?";
$stmt_check_correo = $conexion->prepare($sql_check_correo);
$stmt_check_correo->bind_param("s", $correo);
$stmt_check_correo->execute();
$stmt_check_correo->store_result();

if ($stmt_check_correo->num_rows > 0) {
    echo "<script>
        alert('Este correo ya está registrado. Por favor, intenta con otro.');
        window.location.href = '../Paginas/registro.html';
    </script>";
    exit();
}

// Verificar si el documento ya existe
$sql_check_doc = "SELECT id_usuario FROM usuario WHERE documento = ?";
$stmt_check_doc = $conexion->prepare($sql_check_doc);
$stmt_check_doc->bind_param("s", $documento);
$stmt_check_doc->execute();
$stmt_check_doc->store_result();

if ($stmt_check_doc->num_rows > 0) {
    echo "<script>
        alert('Este número de documento ya está registrado. Por favor, intenta con otro.');
        window.location.href = '../Paginas/registro.html';
    </script>";
    exit();
}

// Insertar usuario
$sql = "INSERT INTO usuario (nombre, apellido, documento, contrasenia, correo, telefono, id_tipo_usu) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$query = $conexion->prepare($sql);
$query->bind_param("ssssssi", $nombre, $apellido, $documento, $contrasenia, $correo, $telefono, $id_tipo_usu);

if (!$query) {
    die("Error en prepare(): " . $conexion->error);
}

if ($query->execute()) {
    // Obtener ID del nuevo usuario
    $id_usuario = $conexion->insert_id;

    // Crear cupón de bienvenida
    $nombre_promo = 'Cupón exclusivo del 10% para tu primera compra por registrarte.';
    $promo_desc = '10%';
    $fecha_inicio = date('Y-m-d');

    $sql_promo = "INSERT INTO promocion (nombre_promo, promo_desc, fecha_inicio, id_usuario) VALUES (?, ?, ?, ?)";
    $stmt_promo = $conexion->prepare($sql_promo);
    $stmt_promo->bind_param("sssi", $nombre_promo, $promo_desc, $fecha_inicio, $id_usuario);
    $stmt_promo->execute();

    // Enviar correo de bienvenida
    $mail = new PHPMailer(true);

    try {
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'diamond.capoficial@gmail.com';
        $mail->Password = 'mcpqxjhsezxgrskm'; // ⚠️ mejor usa variables de entorno
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('diamond.capoficial@gmail.com', 'Diamond Cap');
        $mail->addAddress($correo, $nombre . ' ' . $apellido);

        $mail->isHTML(true);
        $mail->Subject = '¡Gracias por registrarte!';
        $mail->Body = "
            <div style='font-family: Arial; padding: 20px; border: 2px solid #004080; border-radius: 10px;'>
                <h2 style='color: #004080;'>¡Bienvenido/a, $nombre!</h2>
                <p>Gracias por registrarte en nuestra plataforma.</p>
                <p><strong>Tu cupón de bienvenida:</strong></p>
                <div style='background-color: #f4f4f4; padding: 15px; font-size: 22px; font-weight: bold; color: red; text-align: center;'>
                    BIENVENIDO10
                </div>
                <p>Con este código recibes un 10% de descuento en tu primera compra.</p>
                <p style='margin-top: 15px;'>¡Gracias por confiar en nosotros y disfruta tu experiencia!</p>
            </div>
        ";

        $mail->send();

        echo "<script>
            alert('Tu usuario se ha registrado correctamente, ahora puedes iniciar sesión');
            window.location.href = '../Paginas/INICIO DE SESION.html';
        </script>";

    } catch (Exception $e) {
        echo "Registro exitoso, pero error al enviar el correo: {$mail->ErrorInfo}";
    }
} else {
    echo "Error en execute(): " . $query->error;
}

$query->close();
$conexion->close();
?>
