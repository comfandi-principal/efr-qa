<?php


    include ('conecta.php');
    include('csrf.php');
    //error_reporting(0);
    //session_start();

    $cliente = $_SESSION['cli'];
    $cod = $_SESSION['cod'];
    $p = $_SESSION['p'];

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    
    require 'phpmailer/Exception.php';
    require 'phpmailer/PHPMailer.php';
    require 'phpmailer/SMTP.php';

    $ids = mysqli_real_escape_string($conexion,(strip_tags($_POST["codigo"],ENT_QUOTES)));
    $motivo = mysqli_real_escape_string($conexion,(strip_tags($_POST["motivo"],ENT_QUOTES)));
    $tipo =  mysqli_real_escape_string($conexion,(strip_tags($_POST["tipo"],ENT_QUOTES)));
    $analista =  mysqli_real_escape_string($conexion,(strip_tags($_POST["analista"],ENT_QUOTES)));
    $analistac =  mysqli_real_escape_string($conexion,(strip_tags($_POST["analistac"],ENT_QUOTES)));
    

    $result3 = $conexion -> query ("SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,c.nombres,c.cedula,s.estado,c.correo                                         
                                      FROM solicitud s
                                     INNER JOIN colaboradores c ON s.codigo = c.codigo
                                     INNER JOIN beneficios b ON s.grupo = b.idb
                                     INNER JOIN beneficios b1 ON s.beneficio = b1.idb
                                     WHERE s.ids = '$ids'");

    $row3 = $result3->fetch_assoc();

    $grupo =  $row3['grupo'];
    $beneficio = $row3['beneficio'];
    $codb = $row3['codb'];
    $ncliente = $row3['nombres'];
    $cedula = $row3['cedula'];
    $estado = $row3['estado'];
    $cli = $cliente;
    $cliente = $cliente."@comfandi.com.co";

    if ($p == 1) {
      $cliente = $cliente."@comfandi.edu.co";
      if ($cliente == '') {
        $cliente = $row3['correo'];
      }
    }

    if (isset($cedula)) 
    {
        $cedula = $cedula."@comfandi.com.co";
    }
    else {
        $cedula = "";
    }

    if ($tipo == 'A') {

      $resultana = $conexion -> query ("SELECT cedula,nombres FROM colaboradores WHERE codigo = $analista");
      $rowana = $resultana->fetch_assoc();

      $cedana = $rowana['cedula'];
      $nomana = $rowana['nombres'];


      $correo = '<p>Atento saludo, <span style="text-transform:capitalize;"><strong>'.$nomana.'</strong></span>.</p><p></p>
                 <p>Ha sido aprobado el beneficio '.$grupo.' - '.$beneficio.' del colaborador <span style="text-transform:capitalize;"><strong>'.$ncliente.'</strong></span> con estas observaciones:
                  '.$motivo.'</p>
                  <p>Puedes ingresar  dando clic a la url  <a href=https://gestionefr.comfandi.com.co/>Somos efr</a>, ve a la opción de <strong>Convocatorias</strong> para continuar con el proceso</p>
                  <p><strong><em>Las medidas efr contribuyen a la armonía de todos.</em></strong></p>
                  <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                  <br><br>
                  <img src=cid:firma><br><br>';
      $asunto = 'Aprobación solicitud beneficio efr';
    }
    elseif ($tipo == 'R'){

      
            $correo = '<p>Cordial Saludo, <span style="text-transform:capitalize;"><strong>'.$ncliente.'</strong></span></p><p></p><p>Su solicitud del beneficio efr '.$grupo.' - '.$beneficio.' ha sido rechazada con estas observaciones:
                        '.$motivo.'<br>
                        <p>Puedes ingresar  dando clic a la url  <a href=https://gestionefr.comfandi.com.co/>Somos efr</a>, ve a la opción de <strong>Tramitadas</strong> casilla <strong>Gestión</strong> y en el icono  <img src=cid:calif width=14 height=18>  evalúa el acceso al beneficio.</p>
                        <p><strong><em>Las medidas efr contribuyen a la armonía de todos.</em></strong></p>
                        <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                        <br><br>
                        <img src=cid:firma><br><br>';

            $asunto = 'Rechazo solicitud de beneficio efr';
    }


      $sql = "UPDATE solicitud SET estado = '$tipo', 
                                 autoriza = '$cod',
                             observacion1 = '$motivo',
                                 analista = '$analista',
                                 analistac = '$analistac',
                               fechaaprob = now() WHERE ids = '$ids'";


      if (!$result = $conexion->query($sql))
      {
                echo ('error: (' . $conexion->errno . ') ' . $conexion->error);

      }
      else
      {
        
        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->SMTPDebug = 0;                      //Enable verbose debug output
            $mail->CharSet = 'UTF-8';
            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host       = '10.5.100.18';                     //Set the SMTP server to send through
            $mail->SMTPAuth   = false;                                   //Enable SMTP authentication
            $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
            $mail->addAddress($cedula);
            $mail->addCC($analistac.'@comfandi.com.co');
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
      }   

      
     
    header("Location: seguimientoconv.php");
        
 
    
       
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
