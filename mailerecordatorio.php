
<?php
 session_start();
 error_reporting(0);
 include("conecta.php");

 $result = $conexion -> query ("SELECT s.aprobador,c.nombres,c.cedula,c.correo,c.tipo
                                  FROM solicitud s
                                 INNER JOIN colaboradores c ON s.codigo = c.codigo
                                 WHERE s.estado IN ('P')
                                   AND s.aprobador NOT IN ('')");


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* Clase Exception */
require 'phpmailer/Exception.php';

/* Clase principal de PHPMailer */
require 'phpmailer/PHPMailer.php';

/* Clase SMTP, necesaria si quieres usar SMTP */
require 'phpmailer/SMTP.php';

while($row = $result->fetch_assoc()){


    $aprob =$row['aprobador']."@comfandi.com.co";
    $nombre = $row['nombres'];
    
    if($row['tipo'] == 0)
    {
        $colab = $row['correo'];
    }
    else {
        $colab = $row['cedula']."@comfandi.com.co";
    }


    $mail = new PHPMailer(true);

  
        //Server settings
        $mail->SMTPDebug = 0;                      //Enable verbose debug output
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
        $mail->addCC($colab);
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
        $mail->Subject = 'Recordatorio aprobacion solicitud de beneficio efr';
        $mail->addEmbeddedImage('assets/img/firma.jpg','firma');
    // $mail->isHTML(true);

        $mail->Body    = '
                        <p>Estimado líder,</p> 
                        <p>Le recordamos que continua pendiente la aprobación de la solicitud de beneficios efr del colaborador (a) <span style="text-transform:capitalize;"><strong>'.$nombre.'.</strong></span>, el 
                        tiempo máximo para aprobar solicitudes es de 3 días, al exceder el ans se eliminará la solicitud del colaborador y no podrá realizar el proceso de aprobación.</p> 
                        <p>Por favor ingrese dando clic a la url  <a href=https://gestionefr.comfandi.com.co/>Somos efr</a>, visualizará la opción <strong>Solicitudes pendientes</strong>, para aprobar o rechazar el beneficio efr.</p>
                        <p><strong><em>Gracias por gestionar las medidas efr que contribuyen a la armonía de todos.</em></strong></p>
                        <p></p>
                        <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                        <br><br>
                        <img src=cid:firma><br><br>';

        //$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
        /*'<p>Cordial Saludo</p><br>
                        <p>Usted a recibido una solictud de aprobación del colaborador'.$nombre>.'</p>
                        <p>Por ingrese a la url, para aprobar o rechazar</p><br>
                        <p>Muchas gracias</p>';*/


        $mail->send();

    

}
  




?>
