<?php


date_default_timezone_set('America/Bogota'); 
include ('conecta.php');
include('csrf.php');
//error_reporting(0);
//session_start();

$cliente = $_SESSION['cli'];
$cod = $_SESSION['cod'];
$p = $_SESSION['p'];

$fechact = date('Y-m-d H:i:s'); 


    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    
    require 'phpmailer/Exception.php';
    require 'phpmailer/PHPMailer.php';
    require 'phpmailer/SMTP.php';
 
    $p = $_SESSION['p'];
    $ids = mysqli_real_escape_string($conexion,(strip_tags($_POST["ids"],ENT_QUOTES)));
    $codigocol = mysqli_real_escape_string($conexion,(strip_tags($_POST["codigocol"],ENT_QUOTES)));
    $nombrecol =  mysqli_real_escape_string($conexion,(strip_tags($_POST["nombrecol"],ENT_QUOTES)));
    $resultado =  mysqli_real_escape_string($conexion,(strip_tags($_POST["resultado"],ENT_QUOTES)));
    $resfinal =  mysqli_real_escape_string($conexion,(strip_tags($_POST["resfinal"],ENT_QUOTES)));
    $cedula =  mysqli_real_escape_string($conexion,(strip_tags($_POST["cedula"],ENT_QUOTES)));
    $correo =  mysqli_real_escape_string($conexion,(strip_tags($_POST["correo"],ENT_QUOTES)));
    $ncargon =  mysqli_real_escape_string($conexion,(strip_tags($_POST["ncargon"],ENT_QUOTES)));
    $link =  mysqli_real_escape_string($conexion,(strip_tags($_POST["link"],ENT_QUOTES)));
    $ac =  mysqli_real_escape_string($conexion,(strip_tags($_POST["ac"],ENT_QUOTES)));
    $calificar =  mysqli_real_escape_string($conexion,(strip_tags($_POST["calificar"],ENT_QUOTES)));
    

    $sql = "UPDATE convocatorias SET resfinal = '$resfinal',link = '$link' WHERE ids = '$ids'";
    $sql1 = "UPDATE solicitud SET estado = '$resultado' WHERE ids = '$ids'";
    $result1 = $conexion -> query("CALL GHINSAU($ids,'$resultado',$cod,'$fechact')"); 

    
    if (!$result3 = $conexion -> query ($sql))
    {
    echo ('error: actualizando convocatoria (' . $conexion->errno . ') ' . $conexion->error);
    }
    if (!$result4 = $conexion -> query ($sql1))
    {
    echo ('error: actualizando solicitud (' . $conexion->errno . ') ' . $conexion->error);
    }


    if ($resultado == 'A') {

      $correo = '<img src="assets/img/encabezamail.png" alt="Encabezado" style="width: 100%; max-width: 600px; margin-bottom: 20px;">
                 <br>
                 <p>Cordial saludo, <span style="text-transform:capitalize;">
                 <p>Se envia los resultados de las validaciones de competencias del candidato seleccionado <span style="text-transform:capitalize;"><strong>'.$nombrecol.'</strong></span>, codigo '.$codigocol.' al cargo de <strong>'.$ncargon.'</strong>.</p>
                 <p><strong>Observaciones:</strong></p> 
                 <p>'.$resfinal.'</p>
                  <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                  <br><br>
                  <img src=cid:firma><br><br>';
      $asunto = 'Candidato seleccionado a la convovatoria del cargo '.$ncargon;

      $cliente = ['31446539@comfandi.com.co','1151961243@comfandi.com.co','1130635056@comfandi.com.co',
                  '66969706@comfandi.com.co','1116266540@comfandi.com.co'];

    }
    elseif ($resultado == 'R'){
        
      if ($calificar == 1) {
        $correo = '<img src="assets/img/encabezamail.png" alt="Encabezado" style="width: 100%; max-width: 600px; margin-bottom: 20px;">
                        <br>
                        <p>¡Hola, <span style="text-transform:capitalize;"><strong>'.$nombrecol.'</strong></span>!</p>
                        <br>
                        <p>Reconocemos el valor de contar contigo en esta convocatoria,  te informamos que el proceso interno para el cargo de <strong>'.$ncargon.'</strong> ha culminado, por lo que agradecemos tu participación.</p>
                        <p>Como parte del proceso de desarrollo en el que te encuentras, recuerda que puedes solicitar un espacio al Psicólogo(a) correspondiente para recibir retroalimentación sobre tu evaluación y sea el camino para seguir creciendo y desarrollando competencias.</p>
                        <br><p>¡Tu opinión cuenta! Califica tu experiencia y ayúdanos a hacerlo aún mejor, Puedes ingresar  a la plataforma efr dando clic a la url  <a href=https://gestionefr.comfandi.com.co/>Somos efr</a>, ve a la opción de <strong>Tramitadas</strong> 
                        casilla <strong>Gestión</strong> y en el icono  <img src=cid:calif width=14 height=18>  evalúa tu experiencia en el proceso de convocatoria.</p>
                        
                        <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                        <br><br>
                        <img src=cid:firma><br><br>';
      }
      else {
        $correo = '<img src="assets/img/encabezamail.png" alt="Encabezado" style="width: 100%; max-width: 600px; margin-bottom: 20px;">
                        <br>
                        <p>¡Hola, <span style="text-transform:capitalize;"><strong>'.$nombrecol.'</strong></span>!</p>
                        <br>
                        <p>Reconocemos el valor de contar contigo en esta convocatoria,  te informamos que el proceso interno para el cargo de <strong>'.$ncargon.'</strong> ha culminado, por lo que agradecemos tu participación.</p>
                        <p>Como parte del proceso de desarrollo en el que te encuentras, recuerda que puedes solicitar un espacio al Psicólogo(a) correspondiente para recibir retroalimentación sobre tu evaluación y sea el camino para seguir creciendo y desarrollando competencias.</p>
                        <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                        <br><br>
                        <img src=cid:firma><br><br>';
      }
      
           

           $asunto = 'Resultado convocatoria al cargo ';

           if ($p == 1) {
            $cliente = $correo;
          }
          else {
              $cliente = $cedula."@comfandi.com.co";
          }
    }


          $mail = new PHPMailer(true);

            try {
                //Server settings
                $mail->SMTPDebug = 0;                      //Enable verbose debug output
                $mail->CharSet = 'UTF-8';
                $mail->isSMTP();                                            //Send using SMTP
                $mail->Host       = '10.5.100.18';                     //Set the SMTP server to send through
                $mail->SMTPAuth   = false;                                   //Enable SMTP authentication
                $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
                $mail->addAddress($cliente);
                $mail->addCC($ac);
                //Content
                $mail->isHTML(true);                                  //Set email format to HTML
                $mail->Subject = $asunto;
                $mail->addEmbeddedImage('assets/img/firma.jpg','firma');
                $mail->addEmbeddedImage('assets/img/calif.png','calif');
                $mail->Body  = $correo;
                
                
                $mail->send();
            header("Location: seguimientoconv.php");
        } catch (Exception $e) {
            echo "Paila con el correo Error: {$mail->ErrorInfo}";
           
        }

        header("Location: seguimientoconv.php");
    
      

      
     
   // header("Location: seguimientoconv.php");
        
 
    
       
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
