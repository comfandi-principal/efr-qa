<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';


include("conecta.php");
include ("csrf.php");
session_start();

$codigo = mysqli_real_escape_string($conexion,(strip_tags($_POST["codigo"],ENT_QUOTES)));

if (!$result = $conexion->query("CALL GHACTCL('$codigo')"))
{
    echo "Error: (" . $conexion->errno . ") " . $conexion->error;
    header("Location: login.php");
}
else
{
   $row = $result->fetch_assoc();
   $aux = $row['R'];
   $mail = $row['mail'];
   $correo = $row['correo'];
   $_SESSION['cr'] = $mail;
   

   // Envio de correo infromando clave temporal
  
            
            $mail = new PHPMailer(true);
            
            try {
            
                $mail->SMTPDebug = 0;    
                $mail->CharSet = 'UTF-8';
                $mail->isSMTP();
                $mail->Host       = '10.5.100.18'; 
                $mail->SMTPAuth   = false; 
                $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
                $mail->addAddress($correo);     //Add a recipient
                $mail->Port       = 25;
                
                //Content
                $firma = "assets/img/firma.jpg";
                $mail->isHTML(true);                                  //Set email format to HTML
                $mail->Subject = 'Solicitud de cambio de contraseña';
                $mail->addEmbeddedImage('assets/img/firma.jpg','firma');
                // $mail->isHTML(true);
            
                $mail->Body    = '  <p>Estimado colaborador,</p><br>                                  
                                    <p>Hemos recibido su solicitud para recuperar la contraseña de su cuenta.</p>
                                    <p>A continuación, encontrará su nueva clave de acceso: '.$aux.'</p></br> 
                                    <p>Por razones de seguridad, le recomendamos cambiar esta contraseña después de iniciar sesión.</p>
                                    <p>Si usted no realizó esta solicitud, por favor ignore este mensaje.</p><br>
                                    <p><strong><em>Gracias por gestionar las medidas efr que contribuyen a la armonía de todos.</em></strong></p>
                                    <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                                    <br><br>
                                    <img src=cid:firma><br><br>';
            
            
            
                $mail->send();
                header("Location: login.php?r=6");
            
            }
            catch (Exception $e) {
                    echo "Error enviado el correo: {$mail->ErrorInfo}";
                   header("Location: login.php");
            } 


   // Fin envio de correo
}



?>