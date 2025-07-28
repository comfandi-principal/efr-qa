<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Outfit', sans-serif;
      margin: 0;
      padding: 0;
    }
    .contenedor {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100vh;
      text-align: center;
      background-image: url('assets/img/fondoint.jpg');
      background-size: cover;
      background-position: center;
    }
  </style>
</head>
<body>

<div class="contenedor">
  <h2>Solicitud creada correctamente</h2>
  <p>Su solicitud se creó correctamente. Si está viendo este mensaje, es porque se presentó un fallo en el envío de correo de notificación.</p>
  <br>
  <p><a href="seguimiento.php">Clic aquí para ver la solicitud</a></p>
  <br>

<?php
session_start();
error_reporting(0);

include("conecta.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

// Validación segura
$ms = isset($_GET["r"]) ? mysqli_real_escape_string($conexion, strip_tags($_GET["r"])) : '';
$nombre = isset($_SESSION['nombres']) ? $_SESSION['nombres'] : '';
$doc = isset($_SESSION['cli']) ? $_SESSION['cli'] : '';
$aprob = isset($_SESSION['jefe']) ? $_SESSION['jefe'].'@comfandi.com.co' : '';

if ($ms == 30 ) {
  $sql = "SELECT a.idc AS cc
          FROM aprobador a
          INNER JOIN colaboradores c ON c.ciudad = a.ciudad
          WHERE idb = $ms AND cedula = $doc";
  
  $result = $conexion->query($sql);
  if ($row = $result->fetch_assoc()) {
    $aprob = $row['cc'].'@comfandi.com.co';
    $ms = 1;
  }
}

$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug = 0;
    $mail->CharSet = 'UTF-8';
    $mail->isSMTP();
    $mail->Host = '10.5.100.18';
    $mail->SMTPAuth = false;
    $mail->Port = 25;
    $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
    $mail->addAddress($aprob);
    $mail->isHTML(true);
    $mail->Subject = 'Solicitud de beneficio efr';
    $mail->addEmbeddedImage('assets/img/firma.jpg', 'firma');

    $mensaje = '
      <img src="assets/img/encabezamail.png" alt="Encabezado" style="width: 100%; max-width: 600px; margin-bottom: 20px;">
      <br>
      <p>Estimado líder,</p> 
      <p>Ha recibido una solicitud de aprobación de beneficios efr del colaborador(a) 
      <span style="text-transform:capitalize;"><strong>'.htmlspecialchars($nombre).'</strong></span>. 
      El tiempo máximo para aprobar solicitudes es de 3 días. Al exceder el plazo, la solicitud será eliminada 
      automáticamente y el colaborador deberá reiniciar el proceso.</p> 
      <p>Por favor, ingrese al sistema en <a href="https://gestionefr.comfandi.com.co/">Somos efr</a> y diríjase a 
      <strong>Solicitudes pendientes</strong> para aprobar o rechazar el beneficio.</p>
      <p><strong><em>Gracias por contribuir al bienestar de todos.</em></strong></p>
      <p><small>No responda a este mensaje, es una notificación automática.</small></p>
      <br><br>
      <img src="cid:firma">
    ';

    $mail->Body = $mensaje;

    $mail->send();
    header("Location: seguimiento.php?r=$ms");
    exit;
} catch (Exception $e) {
    echo "<p>Error al enviar el correo: {$mail->ErrorInfo}</p>";
}
?>
</div>

</body>
</html>
