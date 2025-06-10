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

    $ids = mysqli_real_escape_string($conexion,(strip_tags($_POST["ids"],ENT_QUOTES)));
    $motivo = mysqli_real_escape_string($conexion,(strip_tags($_POST["motivo"],ENT_QUOTES)));
    $tipo =  mysqli_real_escape_string($conexion,(strip_tags($_POST["tipo"],ENT_QUOTES)));
    $montura =  mysqli_real_escape_string($conexion,(strip_tags($_POST["montura"],ENT_QUOTES)));
    $lentes =  mysqli_real_escape_string($conexion,(strip_tags($_POST["lentes"],ENT_QUOTES)));
    $ban = 0;

    $result3 = $conexion -> query ("SELECT b.beneficio grupo,s.beneficio codb,b1.beneficio,c.nombres,c.cedula,s.estado,c.correo                                      
                                      FROM solicitud s
                                     INNER JOIN colaboradores c ON s.codigo = c.codigo
                                     INNER JOIN beneficios b ON s.grupo = b.idb
                                     INNER JOIN beneficios b1 ON s.beneficio = b1.idb
                                     WHERE s.ids = '$ids'");

    $row3 = $result3->fetch_assoc();

    echo "grupo: ".$grupo =  $row3['grupo'];
    echo "<br>";
    $beneficio = $row3['beneficio'];
    $codb = $row3['codb'];
    $ncliente = $row3['nombres'];
    $cedula = $row3['cedula'];
    $estado = $row3['estado'];
    $cli = $cliente;
    $cliente = $cliente."@comfandi.com.co";

    if($estado == 'P' && $codb == 33)
    {
      if($tipo == 'A')
      {
        $tipo = 'T';
      }
  

      $result = $conexion->query("UPDATE solicitud SET estado = '$tipo', 
                                        autoriza = '$cod',
                                        observacion1 = '$motivo',
                                        fechaaprob = now()                                                          
                                  WHERE ids = '$ids'");

      $sqlaux = $conexion -> query ("SELECT CONCAT(cedula,'@comfandi.com.co') AS correoaux, nombres
                                           FROM colaboradores 
                                          WHERE menu = 6");

       
        $rowaux = $sqlaux -> fetch_assoc();
        $correaux = $rowaux['correoaux'];
        $nomaux = $rowaux['nombres'];

          //// Envio de notificacion a Auxiliar de convocatorias

          $mail = new PHPMailer(true);

          try {
              //Server settings
              $mail->SMTPDebug = 0;                      //Enable verbose debug output
              $mail->CharSet = 'UTF-8';
              $mail->isSMTP();                                            //Send using SMTP
              $mail->Host       = '10.5.100.18';                     //Set the SMTP server to send through
              $mail->SMTPAuth   = false;                                   //Enable SMTP authentication
              $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
              $mail->addAddress($correaux);
              //Content
              $mail->isHTML(true);                                  //Set email format to HTML
              $mail->Subject = 'Inscripcion convocatoria';
              $mail->addEmbeddedImage('assets/img/firma.jpg','firma');
              $mail->Body = ' <p>Estimado(a) '.$nomaux.',</p> 
                              <p>Ha recibido una solicitud para aprobación del beneficio efr del colaborador (a) <span style="text-transform:capitalize;"><strong>'.$ncliente.'.</strong></span>
                                Por favor ingrese dando clic a la url <a href=https://gestionefr.comfandi.com.co/>Somos efr</a>, para aprobar o rechazar la solicitud.</p>
                              <p><strong><em>Gracias por gestionar las medidas efr que contribuyen a la armonía de todos.</em></strong></p>
                              <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                              <br><br>
                              <img src=cid:firma><br><br>';
              
              $mail->send();
              header("Location: seguimiento.php");
              } catch (Exception $e) {
                  echo "Error enviando el correo de notificación: {$mail->ErrorInfo}";
              }
             header("Location: seguimiento.php");


    }
          /// Fin envio de notificación a auxiliar de convocatorias

  
    else
    {


        if ($p == 1) {
          $cliente = $cliente."@comfandi.edu.co";
        }

        if (isset($cedula)) 
        {
            $cedula = $cedula."@comfandi.com.co";
        }
        else {
            $cedula = "";
        }

        if ($tipo == 'A') {

          $correo = '<p>Cordial saludo, <span style="text-transform:capitalize;"><strong>'.$ncliente.'</strong></span>.</p><p></p><p>Su solicitud del beneficio efr '.$grupo.' - '.$beneficio.' ha sido aprobada con estas observaciones:
                      '.$motivo.'</p>
                      <p>Puedes ingresar  dando clic a la url  <a href=https://gestionefr.comfandi.com.co/>Somos efr</a>, ve a la opción de <strong>Tramitadas</strong> casilla <strong>Gestión</strong> y en el icono  <img src=cid:calif width=14 height=18>  evalúa el acceso al beneficio.</p>
                      <p><strong><em>Las medidas efr contribuyen a la armonía de todos.</em></strong></p>
                      <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                      <br><br>
                      <img src=cid:firma><br><br>';
          $asunto = 'Aprobación solicitud beneficio efr';
          $ban = 1;  //para copiar a Juan Carlos Toledo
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


      

        $result2 = $conexion -> query ("SELECT count(*) a, idc doc
                                          FROM aprobador a 
                                        WHERE a.idb = '$codb'
                                        GROUP BY idc");
        
        $val = 0;
        $doc = array();

        while($row2 = $result2->fetch_assoc())
        {

          $val = $val+$row2['a']; 
          $doc[] = $row2['doc'].'@comfandi.com.co';

        }
      

        if ($val == 0) //valida que el lider sea el unico aprobador
        {

          if (!$result = $conexion->query("UPDATE solicitud set estado = '$tipo', 
                                                              autoriza = '$cod',
                                                          observacion1 = '$motivo',
                                                            fechaaprob = now()                                                          
                                                            WHERE ids = '$ids'"))
          {
                    echo ('error: (' . $conexion->errno . ') ' . $conexion->error);

          }
          else {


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
                header("Location: seguimiento.php");
            } catch (Exception $e) {
                echo "Paila con el correo Error: {$mail->ErrorInfo}";
            }


            header("Location: seguimiento.php");
          }   

          
        } 
      
        //fin si el aprobador es el lider
        elseif ($estado == 'P')
        {
          
            if (!$result = $conexion->query("UPDATE solicitud set estado = 'T', autoriza = '$cod',observacion1 = '$motivo',fechaaprob = now() WHERE ids = '$ids'"))
            {
                    echo ('error: (' . $conexion->errno . ') ' . $conexion->error);

            }   
            
            else {

                    foreach ($doc as $crr) {
                      echo "crr: ".$crr;
                      
                      $mail = new PHPMailer(true);

                      try {
                          //Server settings
                          $mail->SMTPDebug = 0;                      //Enable verbose debug output
                          $mail->CharSet = 'UTF-8';
                          $mail->isSMTP();                                            //Send using SMTP
                          $mail->Host       = '10.5.100.18';                     //Set the SMTP server to send through
                          $mail->SMTPAuth   = false;                                   //Enable SMTP authentication
                          $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
                          $mail->addAddress($crr);
                          //Content
                          $mail->isHTML(true);                                  //Set email format to HTML
                          $mail->Subject = $asunto;
                          $mail->addEmbeddedImage('assets/img/firma.jpg','firma');
                          $mail->Body = ' <p>Estimado líder,</p> 
                                          <p>Ha recibido una solicitud de segunda aprobación del beneficio efr del colaborador (a) <span style="text-transform:capitalize;"><strong>'.$ncliente.'.</strong></span>
                                            Por favor ingrese dando clic a la url <a href=https://gestionefr.comfandi.com.co/>Somos efr</a>, para aprobar o rechazar la solicitud.</p>
                                          <p><strong><em>Gracias por gestionar las medidas efr que contribuyen a la armonía de todos.</em></strong></p>
                                          <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                                          <br><br>
                                          <img src=cid:firma><br><br>';
                          
                          $mail->send();
                          header("Location: seguimiento.php");
                          } catch (Exception $e) {
                              echo "Paila con el correo Error: {$mail->ErrorInfo}";
                          }

                    }

                   header("Location: seguimiento.php");
                  }
               header("Location: seguimiento.php");
        }

        elseif ($estado == 'T')
        {
            if (!$result = $conexion->query("UPDATE solicitud set estado = '$tipo', 
                                                                autoriza = '$cod',
                                                            observacion2 = '$motivo',
                                                              fechaaprob = now(), 
                                                              aprobador = '$cli',
                                                                montura = '$montura',
                                                                  lentes = '$lentes'
                                                              WHERE ids = '$ids'"))
              {
                        echo ('error: (' . $conexion->errno . ') ' . $conexion->error);

              }
              else {


                $mail = new PHPMailer(true);

                try {
                    //Server settings
                    $mail->SMTPDebug = 0;                      //Enable verbose debug output
                    $mail->CharSet = 'UTF-8';
                    $mail->isSMTP();                                            //Send using SMTP
                    $mail->Host       = '10.5.100.18';                     //Set the SMTP server to send through
                    $mail->SMTPAuth   = false;                                   //Enable SMTP authentication
                    //Recipients
                    $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
                    $mail->addAddress($cedula);
                    if ($ban == 1 && $beneficio == 19) {
                      $mail->addCC('5348949@comfandi.com.co');
                    }
                    //Content
                    $mail->isHTML(true);                                  //Set email format to HTML
                    $mail->Subject = $asunto;
                    $mail->addEmbeddedImage('assets/img/firma.jpg','firma');
                    $mail->addEmbeddedImage('assets/img/calif.png','calif');

                    $mail->Body = $correo;
        
                    $mail->send();
                    header("Location: seguimiento.php");

                } catch (Exception $e) {
                    echo "Paila con el correo Error: {$mail->ErrorInfo}";
                }

                header("Location: seguimiento.php");

              }
            
        } //fin si validacion de aprobador
    }
    header("Location: seguimiento.php");
        
 
    
       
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
