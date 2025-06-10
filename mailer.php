<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
      body {
        font-family: 'Outfit', sans-serif;
      }
    </style>
    <style>
        .contenedor {
            display: flex;
            flex-direction: column;
            align-items: center; /* Centra horizontalmente */
            justify-content: center; /* Centra verticalmente */
            height: 100vh; /* Ocupa toda la pantalla */
            text-align: center;
        }
    </style>

</head>
  <body>

  <div class="contenedor">

  <div class="image-container set-full-height" style="background-image: url('assets/img/fondoint.jpg')" width="100%" height="100%">

  <br>
  <h2">Solicitud creada correctamente</h2>
  <p>Su solicitud se creo correctamente, si esta viendo este mensaje es porque se 
    presento un fallo en el envio de correo de notificación</p>
  <br>
  <p><a href="seguimiento.php">Clic aqui para ver solicitud</a></p>
  <br>

<?php

include("conecta.php");

 session_start();
 error_reporting(0);

 $ms = mysqli_real_escape_string($conexion,(strip_tags($_GET["r"],ENT_QUOTES)));
 $aprob = $_SESSION['jefe']."@comfandi.com.co";
 $nombre = $_SESSION['nombres'];

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

$mail = new PHPMailer(true);

try {

    $mail->SMTPDebug = 0;    
    $mail->CharSet = 'UTF-8';
    $mail->isSMTP();
    $mail->Host       = '10.5.100.18'; 
    $mail->SMTPAuth   = false; 
    $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
    $mail->addAddress($aprob);     //Add a recipient
    $mail->Port       = 25;
 
   //Content
    $firma = "assets/img/firma.jpg";
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Solicitud de beneficio efr';
    $mail->addEmbeddedImage('assets/img/firma.jpg','firma');
   // $mail->isHTML(true);

    $mail->Body    = '  <p>Estimado líder,</p> 
                        <p>Ha recibido una solicitud de aprobación de beneficios efr del colaborador (a) <span style="text-transform:capitalize;"><strong>'.$nombre.'.</strong></span>, el 
                        tiempo máximo para aprobar solicitudes es de 3 días, al exceder el ans se eliminará la solicitud del colaborador y no podrá realizar el proceso de aprobación.</p> 
                        Por favor ingrese dando clic a la url  <a href=https://gestionefr.comfandi.com.co/>Somos efr</a>, visualizará la opción <strong>Solicitudes pendientes</strong>, para aprobar o rechazar el beneficio efr.</p>
                        <p><strong><em>Gracias por gestionar las medidas efr que contribuyen a la armonía de todos.</em></strong></p>
                        <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                        <br><br>
                        <img src=cid:firma><br><br>';

    //$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
    /*'<p>Cordial Saludo</p><br>
                      <p>Usted a recibido una solictud de aprobación del colaborador'.$nombre>.'</p>
                      <p>Por ingrese a la url, para aprobar o rechazar</p><br>
                      <p>Muchas gracias</p>';*/


    $mail->send();
    header("Location: seguimiento.php?r=".$ms);
}
catch (Exception $e) {
      echo "<p>Error enviado el correo: {$mail->ErrorInfo}</p>";
      //header("Location: seguimiento.php");
} 


?>

</div>
</div>
</body>
