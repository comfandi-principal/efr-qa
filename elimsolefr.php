<?php


    include ('conecta.php');
    //error_reporting(0);
    $b = 0;

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    
    require 'phpmailer/Exception.php';
    require 'phpmailer/PHPMailer.php';
    require 'phpmailer/SMTP.php';


    if(isset($_POST['ids'])) {  //depura solicitudes administrador efr

      $idse = mysqli_real_escape_string($conexion,(strip_tags($_POST["ids"],ENT_QUOTES)));
      $con = "DELETE FROM solicitud WHERE ids = '$idse'";
      $b = 1;

      
    }else {  // Elimina solicitudes del colaborador si aun no tiene aprobación

      $ids = mysqli_real_escape_string($conexion,(strip_tags($_POST["sol"],ENT_QUOTES)));
      $aprob = mysqli_real_escape_string($conexion,(strip_tags($_POST["aprob"],ENT_QUOTES)));

      $resultc = $conexion -> query ("SELECT nombres FROM colaboradores c 
                                       INNER JOIN solicitud s ON c.codigo = s.codigo
                                       WHERE s.ids = $ids");
      
      $rowc = $resultc->fetch_assoc();
      $nombre = $rowc['nombres'];

      $con = "DELETE FROM solicitud WHERE ids = '$ids' AND estado = 'P'";
      $b = 2;

      $cedula = $aprob."@comfandi.com.co";

      //$mail->Body  = 'prueba';

      $asunto = 'Solicitud beneficio efr anulada';

      echo "Borrando solicitud";

      $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->SMTPDebug = 0;                      //Enable verbose debug output
            $mail->CharSet = 'UTF-8';
            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host       = '10.210.100.157';                     //Set the SMTP server to send through
            $mail->SMTPAuth   = false;                                   //Enable SMTP authentication
            $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
            $mail->addAddress($cedula);
            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = $asunto;
            $mail->addEmbeddedImage('assets/img/firma.jpg','firma');
            $mail->addEmbeddedImage('assets/img/calif.png','calif');
            $mail->Body  = $correo;
            
            
            $mail->send();
            header("Location: seguimiento.php");
        } catch (Exception $e) {
            echo "Paila con el correo Error: {$mail->ErrorInfo}";
        } 


    }

    if (!$result = $conexion -> query ($con))
    {

      echo "Error: (" . $conexion->errno . ") " . $conexion->error;
                                    
    }
    
    if ($b == 1) {
      header("Location: depurarsol.php");
    }
    else  {
      header("Location: seguimiento.php");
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
