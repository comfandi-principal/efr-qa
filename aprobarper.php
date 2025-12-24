<?php
include ('conecta.php');
include('csrf.php');

$cliente = $_SESSION['cli'] ?? '';
$cod     = $_SESSION['cod'] ?? '';
$p       = $_SESSION['p']   ?? '';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

function limpiar($var, $conexion) {
    return mysqli_real_escape_string($conexion, strip_tags($var, ENT_QUOTES));
}

$ids     = limpiar($_POST["ids"], $conexion);
$tipo    = limpiar($_POST["tipo"], $conexion);
$motivo  = limpiar($_POST["motivo"], $conexion);


// =====================
// CONSULTA PRINCIPAL
// =====================
$sql = "SELECT b.beneficio grupo, s.beneficio codb, b1.beneficio, 
               c.nombres, c.cedula, s.estado, c.correo,s.parentesco,SUBSTRING(s.observacion,1,2) AS codadd
        FROM solicitud s
        INNER JOIN colaboradores c ON s.codigo = c.codigo
        INNER JOIN beneficios b ON s.grupo = b.idb
        INNER JOIN beneficios b1 ON s.beneficio = b1.idb
        WHERE s.ids = '$ids'";

$result3 = $conexion->query($sql);
$row3 = $result3->fetch_assoc();

$grupo     = $row3['grupo'];
$beneficio = $row3['beneficio'];
$codb      = $row3['codb'];
$ncliente  = $row3['nombres'];
$cedula    = $row3['cedula'];
$estado    = $row3['estado'];
$codadd    = $row3['codadd'];
$cli       = $cliente;
$cliente_mail = $cedula."@comfandi.com.co";

$sqlper = "UPDATE solicitud SET estado='$tipo', autoriza='$cod',
                                       observacion1='$motivo', fechaaprob=NOW()
                         WHERE ids='$ids'";

if (!$conexion->query($sqlper)) {
    echo "Error en la consulta: " . $conexion->error;
} 



if ($tipo == 'A') {

    $mensaje = "
            <p>Cordial saludo <strong>$ncliente</strong></p>
            <p>Su solicitud del beneficio efr $grupo - $beneficio ha sido aprobada:</p>
            <p>Observaciones: $motivo</p>
            <p>Ingrese a <a href='https://gestionefr.comfandi.com.co/'>Somos efr</a> para evaluarlo.</p>
            <img src='cid:firma'>";
    $asunto = "Aprobación solicitud beneficio efr";
 }else if ($tipo == 'R') {

    $mensaje = "
        <p>Cordial saludo <strong>$ncliente</strong></p>
        <p>Su solicitud del beneficio efr $grupo - $beneficio ha sido rechazada:</p>
        <p>Observaciones: $motivo</p>
        <img src='cid:firma'>";

    $asunto = "Rechazo solicitud beneficio efr";
}


    // ENVÍO DE CORREO
    $mail = new PHPMailer(true);

    try {
        $mail->CharSet = 'UTF-8';
        $mail->isSMTP();
        $mail->Host     = '10.5.100.18';
        $mail->SMTPAuth = false;

        $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
        $mail->addAddress($cliente_mail);

        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->addEmbeddedImage('assets/img/firma.jpg','firma');

        $mail->Body = $mensaje;

        $mail->send();
    } catch (Exception $e) {
        echo "Error enviando correo: {$mail->ErrorInfo}";
    }

    // REDIRECCIÓN ÚNICA
    header("Location: seguimientoper.php");
    exit();


?>
