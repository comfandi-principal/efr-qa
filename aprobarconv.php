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

    $ids = mysqli_real_escape_string($conexion,(strip_tags($_POST["codigo"],ENT_QUOTES)));
    $motivo = mysqli_real_escape_string($conexion,(strip_tags($_POST["motivo"],ENT_QUOTES)));
    $tipo =  mysqli_real_escape_string($conexion,(strip_tags($_POST["tipo"],ENT_QUOTES)));
    

    $result3 = $conexion -> query ("SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,c.nombres,c.cedula,s.estado,c.correo,
                                           cb.analistac, c1.nombres as nanalistac                                    
                                      FROM solicitud s
                                     INNER JOIN colaboradores c ON s.codigo = c.codigo
                                     INNER JOIN beneficios b ON s.grupo = b.idb
                                     INNER JOIN beneficios b1 ON s.beneficio = b1.idb
                                     INNER JOIN combos cb ON s.escolaridad = cb.detalle
                                     INNER JOIN colaboradores c1 ON c1.cedula = cb.analistac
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
    $analistac = $row3['analistac'];
    $nanalista = $row3['nanalistac'];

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


      $sql = "UPDATE solicitud SET estado = '$tipo', 
                                 autoriza = '$cod',
                             observacion1 = '$motivo',
                               fechaaprob = now() 
                                WHERE ids = '$ids'";


      if (!$result = $conexion->query($sql))
      {
                echo ('error: (' . $conexion->errno . ') ' . $conexion->error);

      }
      else {
       
        $result1 = $conexion -> query("CALL GHINSAU($ids,'$tipo',$cod,'$fechact')");

      }
      if ($tipo == 'R')
      {

         $correo = '<p>Cordial Saludo, <span style="text-transform:capitalize;"><strong>'.$ncliente.'</strong></span></p><p></p><p>Su solicitud del beneficio efr '.$grupo.' - '.$beneficio.' no ha sido aprobada con estas observaciones:
          '.$motivo.'<br>
          <p><strong><em>Las medidas efr contribuyen a la armonía de todos.</em></strong></p>
          <p>No responda a este correo, esta cuenta es una notificación automática.</p>
          <br><br>
          <img src=cid:firma><br><br>';

         $asunto = 'Rechazo solicitud de beneficio efr';
      
      } else if ($tipo == 'C'){

         $correo = '<p>Apreciado(a) analista , <span style="text-transform:capitalize;"><strong>'.$nanalista.'</strong></span></p><p></p><p>Se le informa que el siguiente colaborador (a) '.$ncliente.'  ha sido aprobadas por Auxiliar de Contratación para su continuidad en el proceso de postulación interna, tras la revisión de la convocatoria y la validación del cumplimiento de requisitos del perfil  y criterios establecidos.
          Por lo anterior, por favor complete los datos de la plaza vacante fija y/o transitoria para dar continuidad con el proceso. <br> Observación: '.$motivo.'<br>
          <p><strong><em>Las medidas efr contribuyen a la armonía de todos.</em></strong></p>
          <p>No responda a este correo, esta cuenta es una notificación automática.</p>
          <br><br>
          <img src=cid:firma><br><br>';


          $cedula = $analistac."@comfandi.com.co";
          $asunto = 'Aprobación de solicitud de beneficio efr';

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
            $mail->addAddress($cedula);
            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = $asunto;
            $mail->addEmbeddedImage('assets/img/firma.jpg','firma');
            $mail->addEmbeddedImage('assets/img/calif.png','calif');
            $mail->Body  = $correo;
            
            
            $mail->send();
            header("Location: seguimientoconva.php");
        } catch (Exception $e) {
            echo "Paila con el correo Error: {$mail->ErrorInfo}";
        }


     

      
     
   header("Location: seguimientoconva.php");
        
 
    
       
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
