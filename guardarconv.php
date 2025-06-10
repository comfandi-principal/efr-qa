<?php

 use PHPMailer\PHPMailer\PHPMailer;
 use PHPMailer\PHPMailer\Exception;

 include("conecta.php");
 
 require 'phpmailer/Exception.php';
 require 'phpmailer/PHPMailer.php';
 require 'phpmailer/SMTP.php';
 
 $mail = new PHPMailer(true);



 $cargo = mysqli_real_escape_string($conexion,(strip_tags($_POST["cargo"],ENT_QUOTES)));
 $fechafin = mysqli_real_escape_string($conexion,(strip_tags($_POST["fechafin"],ENT_QUOTES)));
 $analista =  mysqli_real_escape_string($conexion,(strip_tags($_POST["analista"],ENT_QUOTES)));
 $analistac =  mysqli_real_escape_string($conexion,(strip_tags($_POST["analistac"],ENT_QUOTES)));



       $fileTmpPath = $_FILES['adjunto1']['tmp_name'];
       $fileName = $_FILES['adjunto1']['name'];
       $fileSize = $_FILES['adjunto1']['size'];
       $fileType = $_FILES['adjunto1']['type'];
       $fileNameCmps = explode(".", $fileName);
       $fileExtension = strtolower(end($fileNameCmps));
       $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
       $allowedfileExtensions = array('pdf');
        if (in_array($fileExtension, $allowedfileExtensions)) {
          
            $uploadFileDir = './convocatoria/';
            $dest_path = $uploadFileDir . $newFileName;
            move_uploaded_file($fileTmpPath, $dest_path);
        }   


    $cons = "CALL GHINSCONV(33,'$cargo','$dest_path',1,'$fechafin','$analista','$analistac',0)";


    if (!$result = $conexion->query($cons))
    {
        echo "Error: (" . $conexion->errno . ") " . $conexion->error;
    }
    else {

        $row = $result->fetch_assoc();
        $aux = $row['valor'];

        $result->free();
        while ($conexion->more_results() && $conexion->next_result()) {
          $conexion->use_result();
        }

        if ($aux > 0) {

        /// Envio de correo notificando a intranet para crear la convocatoria ///

        $sql = "SELECT c.descripcion as archivo,j.descripcion as cargo 
                  FROM combos c 
                 INNER JOIN jeranquia j ON c.detalle = j.idj 
                 WHERE idb = 33 
                   AND estado = 1 
                   AND notificar = 0 
                   AND idcb = $aux";

        if (!$result1 = $conexion->query($sql))
        {
            echo "Error: (" . $conexion->errno . ") " . $conexion->error;
        }
        else 
        {
    
            $row1 = $result1->fetch_assoc();
            $archivoOriginal = $row1['archivo'];
            $cargo = $row1['cargo'];
            
           
            
            try {
                // Configuración del servidor SMTP
                $mail->SMTPDebug = 0;    
                $mail->CharSet = 'UTF-8';
                $mail->isSMTP();
                $mail->Host       = '10.5.100.18'; 
                $mail->SMTPAuth   = false; 
                $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
                $mail->addAddress('1144047651@comfandi.com.co');     //Add a recipient
                $mail->addEmbeddedImage('assets/img/firma.jpg', 'firma');
                $mail->Port       = 25;
            
            
                // Asunto y cuerpo
               
                $mail->Subject = 'Nueva Convocatoria - '.$cargo;
                $mail->isHTML(true);
                $mail->Body    = '<p>Estimado/a Analista Comunicaciones - Asuntos Corporativos,</p> 
                        <p>Ha recibido una solicitud de creacion de convocatoria para el cargo de <span style="text-transform:capitalize;"><strong>'.$cargo.'.</strong></span>.</p> 
                        <p><strong><em>Gracias por gestionar las medidas efr que contribuyen a la armonía de todos.</em></strong></p>
                        <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                        <br><br>
                        <img src=cid:firma><br><br>';
            
                // Ruta del archivo original
                //$archivoOriginal = 'ruta/del/archivo/original.pdf';
            
                // Nombre que tendrá el archivo al enviarse
                $nombreNuevo = $cargo.'.pdf';
            
                // Adjuntar con nombre nuevo
                $mail->addAttachment($archivoOriginal, $nombreNuevo);
            
                // Enviar correo
                $mail->send();
                echo 'Correo enviado correctamente';
                } catch (Exception $e) {
                    echo "Error al enviar el correo: {$mail->ErrorInfo}";
                }
        }
        ///                       Fin de notificacion                         ///
        }
    }
 
    header('location: convoca.php');


?>