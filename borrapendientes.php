<?php

include('conecta.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

// Ejecutar el procedimiento GHDELPEND
$proc = $conexion->query("CALL GHDELPEND()");

if ($proc) {
    // Continuar solo si la ejecución fue exitosa

    // Consulta solicitudes borradas (estado 'P' y más de 30 días)
    $sql = "SELECT s.ids, s.codigo, c.nombres, b.beneficio AS grupo, b1.beneficio, s.fechasolicitud 
            FROM solicitud s
            INNER JOIN beneficios b ON s.grupo = b.idb
            INNER JOIN beneficios b1 ON s.beneficio = b1.idb
            INNER JOIN colaboradores c ON s.codigo = c.codigo
            WHERE s.estado = 'P' AND s.fechasolicitud < DATE_SUB(NOW(), INTERVAL 30 DAY)";

    $result = $conexion->query($sql);

    $tabla = '';
    while ($row = $result->fetch_assoc()) {

        $ids        = htmlspecialchars($row['ids']);
        $codigo     = htmlspecialchars($row['codigo']);
        $nombres    = htmlspecialchars($row['nombres']);
        $grupo      = htmlspecialchars($row['grupo']);
        $beneficio  = htmlspecialchars($row['beneficio']);
        $fechasol   = htmlspecialchars($row['fechasolicitud']);

        $tabla .= "<tr>
                     <td>$ids</td>
                     <td>$codigo</td>
                     <td align='left'>$nombres</td>
                     <td align='left'>$grupo</td>
                     <td align='left'>$beneficio</td>
                     <td align='right'>$fechasol</td>
                   </tr>";
    }

    if ($tabla == '') {
        echo "No hay solicitudes pendientes con más de 30 días.";
        exit;
    }

    // Preparar y enviar el correo
    $mail = new PHPMailer(true);

    try {
        $mail->SMTPDebug = 0;
        $mail->CharSet = 'UTF-8';
        $mail->isSMTP();
        $mail->Host = '10.5.100.18';
        $mail->SMTPAuth = false;

        $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
        $mail->addAddress('gladysnarvaez@comfandi.com.co');
        $mail->addAddress('giovannycastillo@comfandi.com.co'); 

        $mail->isHTML(true);
        $mail->Subject = 'Reporte beneficios efr eliminados';
        $mail->addEmbeddedImage('assets/img/firma.jpg', 'firma');

        $mensaje = '
            <p>Atento saludo,</p>
            <p>A continuación se relacionan las solicitudes efr que han sido eliminadas por estar pendientes de aprobación del líder por más de un mes:</p>
            <br>
            <table border="1" cellpadding="5" cellspacing="0">
                <thead>
                    <tr>
                        <th>Ids</th>
                        <th>Código</th>
                        <th>Nombres</th>
                        <th>Grupo</th>
                        <th>Beneficio</th>
                        <th>Fecha solicitud</th>
                    </tr>
                </thead>
                <tbody>
                    ' . $tabla . '
                </tbody>
            </table>
            <br>
            <img src="cid:firma" alt="Firma">
        ';

        $mail->Body = $mensaje;

        $mail->send();
        echo "Correo enviado exitosamente.";
    } catch (Exception $e) {
        echo "Error al enviar el correo: {$mail->ErrorInfo}";
    }
} else {
    echo "Error al ejecutar el procedimiento GHDELPEND.";
}
?>
