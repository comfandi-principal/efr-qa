<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

include("conecta.php");

$result = $conexion -> query("SELECT c.idcb,j.descripcion as cargo
                                FROM combos c 
                               INNER JOIN jeranquia j ON c.detalle = j.idj 
                               WHERE idb = 33 AND notificar = 0");

while ($row = $result -> fetch_assoc())
{

    $cargo = $row['cargo'];
    $idcb = $row['idcb'];

    $mail = new PHPMailer(true);

    try {
        // Configuración del servidor SMTP
        $mail->SMTPDebug = 0;    
        $mail->CharSet = 'UTF-8';
        $mail->isSMTP();
        $mail->Host       = '10.5.100.18'; 
        $mail->SMTPAuth   = false; 
        $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
        $mail->addAddress('ncomfandi.gestionhumana@comfandi.com.co');     //Add a recipient
        // Incrustar imagen de encabezado 
        $mail->addEmbeddedImage('assets/img/encabezamail.png', 'encabezado');
        // Incrustar imagen de encabezado
        $mail->addEmbeddedImage('assets/img/firma.jpg','firma');

        $mail->Port = 25;


        // Asunto y cuerpo
        $mail->Subject = 'Convocatoria '.$cargo;
        $mail->isHTML(true);               
        $mail->Body    = '<img src=cid:encabezado><br><br>
                        <p>Estimado(a) colaborador(a)</p>
                        <p>Tenemos disponible para ti la vacante de <span style="text-transform:capitalize;"><strong>'.$cargo.'.</strong></span>.</p>
                        <p>Te invitamos a conocer el perfil, los requisitos e inscribirte en la convocatoria a través de nuestra intranet.</p><br>
                        <p>Ingresa dando clic en el siguiente link  <a href=https://comfandisa.sharepoint.com/sites/Intranet/SitePages/convocatoriaslaboralesinternas.aspx>Intranet</a><br>
                        <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                        <br><br>                                     
                        <img src=cid:firma><br><br>';

        // Enviar correo
        $mail->send();
        echo 'Correo enviado correctamente';
        
        $resultcon = $conexion -> query ("UPDATE combos SET notificar = 1 WHERE idcb = $idcb");

    } catch (Exception $e) {
        echo "Error al enviar el correo: {$mail->ErrorInfo}";
    }

}

