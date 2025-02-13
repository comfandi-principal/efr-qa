<?php


    include ('conecta.php');
    //error_reporting(0);

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    
    require 'phpmailer/Exception.php';
    require 'phpmailer/PHPMailer.php';
    require 'phpmailer/SMTP.php';

      $sql = "DELETE 
                FROM solicitud 
               WHERE fechasolicitud < DATE_SUB(NOW(), INTERVAL 1 MONTH) 
                 AND estado = 'P';";
      
      if ($conexion->query($sql) === TRUE) {
        $registros_borrados = $conexion->affected_rows;
        $msg = "Se han eliminado .'$registros_borrados'. registros mayores aun mes de creación que no estaban gestionados";
      }
      else {
        echo "Error al eliminar: " . $conexion->error;
    }
 

    $result = $conexion -> query("SELECT concat(cedula,'@comfandi.com.co') email 
                                    FROM colaboradores
                                   WHERE cargo = 434");

    $row = $result->fetch_assoc();
    $cedula = $row['email'];


      $asunto = 'Solicitudes eliminadas por falta de gestión';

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
            $mail->Body  = $msg;
            
            
            $mail->send();
            header("Location: seguimiento.php");
        } catch (Exception $e) {
            echo "Paila con el correo Error: {$mail->ErrorInfo}";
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
