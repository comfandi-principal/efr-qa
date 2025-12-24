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
$motivo  = limpiar($_POST["motivo"], $conexion);
$tipo    = limpiar($_POST["tipo"], $conexion);
$montura = limpiar($_POST["montura"], $conexion);
$lentes  = limpiar($_POST["lentes"], $conexion);

$ban = 0;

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
$ncliente  = ucwords(strtolower($row3['nombres']));
$cedula    = $row3['cedula'];
$estado    = $row3['estado'];
$codadd    = $row3['codadd'];
$cli       = $cliente;
$cliente_mail = $cliente."@comfandi.com.co";

if ($estado === 'P' && $codb == 33) {

    if ($tipo === 'A') { $tipo = 'T'; }

    $conexion->query("
        UPDATE solicitud SET estado='$tipo',
                            autoriza='$cod',
                            observacion1='$motivo',
                            fechaaprob=NOW()
        WHERE ids='$ids'
    ");

    // AUXILIAR QUE DEBE RECIBIR LA APROBACIÓN
    $sqlaux = $conexion->query("
        SELECT CONCAT(cedula,'@comfandi.com.co') AS correoaux, nombres
        FROM colaboradores 
        WHERE menu = 6
    ");

    $rowaux = $sqlaux->fetch_assoc();
    $correaux = $rowaux['correoaux'];
    $nomaux   = $rowaux['nombres'];

    // ENVÍO DE CORREO
    $mail = new PHPMailer(true);

    try {
        $mail->CharSet = 'UTF-8';
        $mail->isSMTP();
        $mail->Host     = '10.5.100.18';
        $mail->SMTPAuth = false;

        $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
        $mail->addAddress($correaux);

        $mail->isHTML(true);
        $mail->Subject = 'Inscripcion convocatoria';
        $mail->addEmbeddedImage('assets/img/firma.jpg','firma');

        $mensaje = "
            <p>Estimado(a) $nomaux,</p>
            <p>Ha recibido una solicitud para aprobación del beneficio efr del colaborador 
            <strong>$ncliente</strong>.</p>
            <p>Ingrese a <a href='https://gestionefr.comfandi.com.co/'>Somos efr</a>.</p>
            <img src='cid:firma'>
        ";

        $mail->Body = $mensaje;

        //$mail->send();
    } catch (Exception $e) {
        echo "Error enviando correo: {$mail->ErrorInfo}";
    }

    // REDIRECCIÓN ÚNICA
    //header("Location: seguimiento.php");
    exit();
}

// ========================================
// Resto del flujo normal de aprobaciones
// ========================================
if ($p == 1) {
    $cliente_mail = $cliente . "@comfandi.edu.co";
}

$correoColaborador = $cedula ? $cedula . "@comfandi.com.co" : "";

// ----------- CORREO SEGÚN TIPO ----------
if ($tipo == 'A' && $codb != 34) {
    $correoTexto = "
        <p>Cordial saludo <strong>$ncliente</strong></p>
        <p>Su solicitud del beneficio efr $grupo - $beneficio ha sido aprobada:</p>
        <p>Observaciones: $motivo</p>
        <p>Ingrese a <a href='https://gestionefr.comfandi.com.co/'>Somos efr</a> para evaluarlo.</p>
        <img src='cid:firma'>
    ";
    $asunto = "Aprobación solicitud beneficio efr";
    $ban = 1;
}
elseif ($tipo == 'R') {

    $correoTexto = "
        <p>Cordial saludo <strong>$ncliente</strong></p>
        <p>Su solicitud del beneficio efr $grupo - $beneficio ha sido rechazada:</p>
        <p>Observaciones: $motivo</p>
        <img src='cid:firma'>
    ";

    $asunto = "Rechazo solicitud beneficio efr";
}

// ==========================
// OBTENER APROBADORES
// ==========================
$result2 = $conexion->query("
    SELECT COUNT(*) a, idc doc
    FROM aprobador 
    WHERE idb='$codb'
    GROUP BY idc
");

$val = 0;
$aprobadores = [];

while ($row2 = $result2->fetch_assoc()) {
    $val += $row2['a'];
    $aprobadores[] = $row2['doc'] . "@comfandi.com.co";
}

// ===============================
// SI EL LÍDER ES EL ÚNICO APROBADOR
// ===============================
if ($val == 0) {

    if ($codb == 7 || $codb = 19 || $codb == 20 || $codb == 22 )
    { $tipo = 'T'; }
    else if ($codb == 16 && ($codadd == 96 || $codadd == 97) )
         { $tipo = 'T';}
     
    $conexion->query("
        UPDATE solicitud SET estado='$tipo', autoriza='$cod',
                            observacion1='$motivo', fechaaprob=NOW()
        WHERE ids='$ids'
    ");

    enviarCorreo($correoColaborador, $asunto, $correoTexto, $ban, $beneficio);
    redirigir();
}

// ===============================
// SEGUNDA APROBACIÓN (estado P)
// ===============================
if ($estado == 'P') {

    $conexion->query("
        UPDATE solicitud SET estado='T', autoriza='$cod',
                            observacion1='$motivo', fechaaprob=NOW()
        WHERE ids='$ids'
    ");

    foreach ($aprobadores as $crr) {
        enviarCorreoLider($crr, $ncliente);
    }

    redirigir();
}

// ===============================
// TERCERA APROBACIÓN (estado T)
// ===============================
if ($estado == 'T') {

    $conexion->query("
        UPDATE solicitud SET estado='$tipo', autoriza='$cod',
                            observacion2='$motivo', fechaaprob=NOW(),
                            aprobador='$cli', montura='$montura', lentes='$lentes'
        WHERE ids='$ids'
    ");

    enviarCorreo($correoColaborador, $asunto, $correoTexto, $ban, $beneficio);
    redirigir();
}

// ==================================
// FUNCIÓN PARA ENVIAR CORREO GENERAL
// ==================================
function enviarCorreo($destino, $asunto, $body, $ban=0, $beneficio=0) {
    $mail = new PHPMailer(true);

    try {
        $mail->CharSet = 'UTF-8';
        $mail->isSMTP();
        $mail->Host     = '10.5.100.18';
        $mail->SMTPAuth = false;

        $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
        $mail->addAddress($destino);

        if ($ban == 1 && $beneficio == 19) {
            $mail->addCC("5348949@comfandi.com.co");
        }

        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->addEmbeddedImage('assets/img/firma.jpg','firma');
        $mail->addEmbeddedImage('assets/img/calif.png','calif');

        $mail->Body = $body;

        $mail->send();

    } catch (Exception $e) {
        echo "Error correo: {$mail->ErrorInfo}";
    }
}

// ==================================================
// FUNCIÓN CORREO PARA APROBADORES (segundo nivel)
// ==================================================
function enviarCorreoLider($destino, $ncliente) {

    $mail = new PHPMailer(true);

    try {
        $mail->CharSet = 'UTF-8';
        $mail->isSMTP();
        $mail->Host     = '10.5.100.18';
        $mail->SMTPAuth = false;

        $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
        $mail->addAddress($destino);

        $mail->isHTML(true);
        $mail->Subject = "Nueva solicitud para aprobación";

        $mail->addEmbeddedImage('assets/img/firma.jpg','firma');

        $mail->Body = ' <p>Estimado líder,</p> 
                        <p>Ha recibido una solicitud de segunda aprobación del beneficio efr del colaborador (a) <span style="text-transform:capitalize;"><strong>'.$ncliente.'.</strong></span>
                           Por favor ingrese dando clic a la url <a href=https://gestionefr.comfandi.com.co/>Somos efr</a>, para aprobar o rechazar la solicitud.</p>
                        <p><strong><em>Gracias por gestionar las medidas efr que contribuyen a la armonía de todos.</em></strong></p>
                        <p>No responda a este correo, esta cuenta es una notificación automática.</p>
                        <br><br>
                        <img src=cid:firma><br><br>';

        //$mail->send();

    } catch (Exception $e) {
        echo "Error correo líder: {$mail->ErrorInfo}";
    }
}

// ================================
// REDIRECCIÓN ÚNICA
// ================================
function redirigir() {
    header("Location: seguimiento.php");
    exit();
}

header("Location: seguimiento.php");

?>
