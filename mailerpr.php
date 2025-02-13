<?php
 session_start();
 //error_reporting(0);

 $ms = mysqli_real_escape_string($conexion,(strip_tags($_GET["r"],ENT_QUOTES)));

 $aprob = $_SESSION['jefe']."@comfandi.com.co";
 $nombre = $_SESSION['nombres'];


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* Clase Exception */
require 'phpmailer/Exception.php';

/* Clase principal de PHPMailer */
require 'phpmailer/PHPMailer.php';

/* Clase SMTP, necesaria si quieres usar SMTP */
require 'phpmailer/SMTP.php';

$mail = new PHPMailer(true);


    //Server settings
    $mail->SMTPDebug = 2;                      //Enable verbose debug output
    $mail->CharSet = 'UTF-8';
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = '10.5.100.18';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = false;                                   //Enable SMTP authentication
    //$mail->Username   = '';                     //SMTP username
    //$mail->Password   = '';                               //SMTP password
    //$mail->SMTPSecure = '';         //Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
    //$mail->Port       = 25;                                    //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

    //Recipients
    $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
    $mail->addAddress($aprob);     //Add a recipient
    //$mail->addAddress('ellen@example.com');               //Name is optional
    //$mail->addReplyTo('info@example.com', 'Information');
    //$mail->addCC('cc@example.com');
    //$mail->addBCC('bcc@example.com');

    //Attachments
    //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $firma = "assets/img/firma.jpg";
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Solicitud de beneficio efr';
    $mail->addEmbeddedImage('assets/img/firma.jpg','firma');
   // $mail->isHTML(true);

    $mail->Body    = '
                      <p>Estimado líder,</p> 
                      <p>Ha recibido una solicitud de aprobación de beneficios efr del colaborador (a) <span style="text-transform:capitalize;"><strong>'.$nombre.'.</strong></span>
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

    

  
    //header("Location: seguimiento.php?r=".$ms);
  




?>
