
<?php


$correo = $_GET["v1"];
$tipo = $_GET["tipo"];
$caso = $_GET["cs"];


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* Clase Exception */
require 'phpmailer/Exception.php';

/* Clase principal de PHPMailer */
require 'phpmailer/PHPMailer.php';

/* Clase SMTP, necesaria si quieres usar SMTP */
require 'phpmailer/SMTP.php';

$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = 2;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = '10.5.100.18';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = false;                                   //Enable SMTP authentication
    //$mail->Username   = '';                     //SMTP username
    //$mail->Password   = '';                               //SMTP password
    //$mail->SMTPSecure = '';         //Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
    //$mail->Port       = 25;                                    //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

    //Recipients
    $mail->setFrom('oficialdecumplimiento@comfandi.com.co', 'Eventos riesgo');
    $mail->addAddress($correo);     //Add a recipient
    $mail->addCC('notiaranda@comfandi.com.co');
    $mail->addCC('monicayusti@comfandi.com.co');
    $mail->addCC('cristinapatino@comfandi.com.co');
    $mail->addCC('erikaleiton@comfandi.com.co');

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Siniestro activos tecnologicos';
    $mail->Body    = '<p>Cordial Saludo</p><p></p><p>Usted a registrado una solicitud de tipo '.$tipo.'.</p>
                      <p>Le informamos que hemos recibido su reporte exitosamente con numero de caso  '.$caso.', y lo hemos enviado a la Gerencia de Gestion Integral de Riesgos para su revision.</p>
                      <p>Prontamente sera contactado.</p><br>
                      <p>Muchas gracias</p>';

    

    //$mail->send();


        if(!$mail->send()) {
          echo "Mailer Error: " . $mail->ErrorInfo;
          } else
                {
                   $msg = "Se ha registrado el evento correctamente con el numero de caso ".$caso;
                   header("Location: incidente.php?msg=$msg");
                }

    //header("Location: seguimiento.php");
    } catch (Exception $e) {
        echo "Error enviado el correo: {$mail->ErrorInfo}";
    }

?>
<!DOCTYPE html>
<html lang="es" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title></title>
  </head>
  <body>

  </body>
</html>
