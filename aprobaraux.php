<?php
require 'conecta.php';
require 'csrf.php';
require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$cliente = $_SESSION['cli'];
$cod = $_SESSION['cod'];

// Sanitizar entradas
$ids     = mysqli_real_escape_string($conexion, filter_input(INPUT_POST, 'ids', FILTER_SANITIZE_NUMBER_INT));
$estado  = mysqli_real_escape_string($conexion, filter_input(INPUT_POST, 'estado', FILTER_SANITIZE_NUMBER_INT));
$motivo  = mysqli_real_escape_string($conexion, strip_tags($_POST['motivo']));
$nombre  = mysqli_real_escape_string($conexion, strip_tags($_POST['nombre']));
$cedula  = mysqli_real_escape_string($conexion, strip_tags($_POST['cedula']));
$origen  = mysqli_real_escape_string($conexion, strip_tags($_POST['origen']));
$destino = mysqli_real_escape_string($conexion, strip_tags($_POST['destino']));

// Actualizar estado en la BD
$sql = "UPDATE desplazamiento SET estado = $estado WHERE ids = $ids";
$updateExitoso = $conexion->query($sql);


// Validar que el update fue exitoso
if ($updateExitoso) {

    // Actualizar observacion en la BD
    echo $sql1 = "UPDATE solicitud SET observacion2 = '$motivo' WHERE ids = $ids";
    $updateExitoso1 = $conexion->query($sql1);


    // Generar el mensaje de correo
    function generarMensajeCorreo($nombre, $origen, $destino, $estado, $motivo = '')
    {
        $inicio = "<p>Estimado(a) {$nombre},</p>
                   <p>Su solicitud del beneficio efr - Auxilio desplazamiento entre 
                   <span style='text-transform:capitalize;'><strong>{$origen}</strong></span> y 
                   <span style='text-transform:capitalize;'><strong>{$destino}</strong></span>";

        $final = "</p>
                  <p><strong><em>Gracias por gestionar las medidas efr que contribuyen a la armonía de todos.</em></strong></p>
                  <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                  <br><br><img src='cid:firma'><br><br>";

        if ($estado == 1) {
            return $inicio . " ha sido <strong>aprobado</strong>." . $final;
        } else {
            return $inicio . " ha sido <strong>rechazado</strong> con la siguiente novedad: {$motivo}." . $final;
        }
    }

    // Enviar correo
    try {
        $mail = new PHPMailer(true);
        $mail->SMTPDebug = 0;
        $mail->CharSet = 'UTF-8';
        $mail->isSMTP();
        $mail->Host = '10.5.100.18';
        $mail->SMTPAuth = false;
        $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
        $mail->addAddress($cedula . '@comfandi.com.co');
        $mail->isHTML(true);
        $mail->Subject = 'Solicitud efr - auxilio desplazamiento';
        $mail->addEmbeddedImage('assets/img/firma.jpg', 'firma');
        $mail->Body = generarMensajeCorreo($nombre, $origen, $destino, $estado, $motivo);

        $mail->send();

        // Redirigir solo si el correo fue enviado
        header("Location: auxdespla.php");
        exit();
    } catch (Exception $e) {
        echo "Error enviando el correo de notificación: {$mail->ErrorInfo}";
    }

} else {
    echo "Error actualizando el estado en la base de datos.";
}
