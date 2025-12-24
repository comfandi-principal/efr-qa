<?php
include("conecta.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

header('Content-Type: application/json');

// 🔹 Recibir variables
$codigo = $_POST['codigo'] ?? null;
$accion = $_POST['accion'] ?? '';
$observacion = trim($_POST['observacion'] ?? '');

if (!$codigo) {
    echo json_encode(["status" => "error", "message" => "Código no recibido."]);
    exit;
}

/*
    Acciones esperadas:
    0 = No continuidad
    1 = Prorrogar
    2 = Terminación
    3 = Terminación Aprobada
    4 = No terminación (rechazo)
    Borrar = limpiar estado y observación
*/

try {

    // 🗑 BORRAR
    if ($accion === 'Borrar') {
        $sql = "UPDATE contratos SET estado = NULL, observacion = '' WHERE codigo = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $codigo);
        $stmt->execute();

        echo json_encode([
            "status" => "ok",
            "estado" => "",
            "observacion" => ""
        ]);
        exit;
    }

    // Convertir a número SIEMPRE
    $estadoNum = intval($accion);

    // Guardar en DB
    $sqlUpdate = "UPDATE contratos SET estado = ?, observacion = ? WHERE codigo = ?";
    $stmt = $conexion->prepare($sqlUpdate);
    $stmt->bind_param("isi", $estadoNum, $observacion, $codigo);
    $stmt->execute();

    // Estado en texto para el frontend
    $estadoTexto = "";
    switch ($estadoNum) {
        case 0: $estadoTexto = "No continuidad"; break;
        case 1: $estadoTexto = "Prorrogar"; break;
        case 2: $estadoTexto = "Terminación"; break;
        case 3: $estadoTexto = "Terminación Aprobada"; break;
        case 4: $estadoTexto = "No terminación"; break;
    }

    // -------------------------------------------------------------------------
    // 📧 Enviar correo SOLO si estado = 2 o estado = 4
    // -------------------------------------------------------------------------
    $correoEnviado = false;

    if ($estadoNum === 2 || $estadoNum === 3 || $estadoNum === 4) {

        // Consulta de gerente según el estado
        if ($estadoNum === 2) {
            // Estado 2 → Terminación → Gerente de Gerencia
            $sqlGerente = "
                SELECT CONCAT(c2.cedula,'@comfandi.com.co') AS correo,
                       c2.nombres AS nombre_gerente,
                       c1.nombres AS nombre_colaborador
                FROM colaboradores c1
                JOIN colaboradores c2 
                  ON c2.gerencia = c1.gerencia
                 AND c2.jefatura = ''
                 AND c2.estado = 'A'
                WHERE c1.codigo = ?
                LIMIT 1";
        } else if ($estadoNum === 4 $estadoNum === 3 ){
            // Estado 4 → Rechazo → Jefe directo
            $sqlGerente = "
                SELECT CONCAT(c2.cedula,'@comfandi.com.co') AS correo,
                       c2.nombres AS nombre_gerente,
                       c1.nombres AS nombre_colaborador
                FROM colaboradores c1
                JOIN colaboradores c2 
                  ON c2.codigo = c1.jefe
                 AND c2.estado = 'A'
                WHERE c1.codigo = ?
                LIMIT 1";
        }

        $stmt2 = $conexion->prepare($sqlGerente);
        $stmt2->bind_param("i", $codigo);
        $stmt2->execute();
        $resultado = $stmt2->get_result();

        if ($fila = $resultado->fetch_assoc()) {

            $correoGerente = $fila['correo'];
            $nombreGerente = $fila['nombre_gerente'];
            $nombreColaborador = $fila['nombre_colaborador'];

            // Mensaje según estado
            if ($estadoNum === 2) {
                $titulo = "Notificación de Terminación de Contrato";
                $mensaje = "
                    <p>Estimado(a) <b>{$nombreGerente}</b>,</p>
                    <p>Se ha solicitado la <b>Terminación de contrato</b> del colaborador 
                       <b>{$nombreColaborador}</b>.</p>
                    <p><b>Observación:</b> {$observacion}</p>";
            } else if ($estadoNum === 3){
                $titulo = "Terminacion de Contrato";
                $mensaje = "
                    <p>Estimado(a) <b>{$nombreGerente}</b>,</p>
                    <p>La <b>Terminación de contrato</b> del colaborador 
                       <b>{$nombreColaborador}</b> ha sido <b>aprobada</b>.</p>
                    <p><b>Observación:</b> {$observacion}</p>";
            } else if ($estadoNum === 4){
                $titulo = "Rechazo de Terminación de Contrato";
                $mensaje = "
                    <p>Estimado(a) <b>{$nombreGerente}</b>,</p>
                    <p>La <b>Terminación de contrato</b> del colaborador 
                       <b>{$nombreColaborador}</b> ha sido <b>rechazada</b>.</p>
                    <p><b>Observación:</b> {$observacion}</p>";
            }

            $mensaje .= "
                <hr>
                <p><a href='https://gestionefr.comfandi.com.co/'>Ingrese al sistema</a> → Solicitudes pendientes</p>
                <p><small>No responda a este mensaje.</small></p>
                <br><img src='cid:firma'>";

            // Envío correo
            $mail = new PHPMailer(true);

            try {
                $mail->CharSet = 'UTF-8';
                $mail->isSMTP();
                $mail->Host = '10.5.100.18';
                $mail->SMTPAuth = false;
                $mail->Port = 25;
                $mail->isHTML(true);

                $mail->setFrom('gestionefr@comfandi.com.co', 'Somos efr');
                $mail->addAddress($correoGerente, $nombreGerente);
                $mail->addEmbeddedImage('assets/img/firma.jpg', 'firma');

                $mail->Subject = $titulo;
                $mail->Body = $mensaje;

                $mail->send();
                $correoEnviado = true;

            } catch (Exception $e) {
                $correoEnviado = false;
            }
        }
    }

    // Respuesta final
    echo json_encode([
        "status" => "ok",
        "estado" => $estadoTexto,
        "observacion" => $observacion,
        "correo_enviado" => $correoEnviado
    ]);

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
